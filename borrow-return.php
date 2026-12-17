<?php
require "database.php";
$errors = array();
$details = array();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $transaction = field($_POST, "transaction");
    $memberId = field($_POST, "member_id");
    $bookId = field($_POST, "book_id");
    $date = field($_POST, "transaction_date");
    $due = field($_POST, "due_date");
    $notes = field($_POST, "notes");

    if (!in_array($transaction, array("borrow", "return"))) {
        $errors["transaction"] = "Choose Borrow or Return.";
    }
    if (!preg_match('/^MB[0-9]{3}$/', $memberId)) {
        $errors["member_id"] = "Choose a valid member.";
    }
    if (!preg_match('/^BK[0-9]{3}$/', $bookId)) {
        $errors["book_id"] = "Choose a valid book.";
    }
    $validDate = preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $date)
        ? DateTime::createFromFormat("!Y-m-d", $date) : false;
    if (!$validDate || $validDate->format("Y-m-d") != $date) {
        $errors["transaction_date"] = "Enter a valid transaction date.";
    }
    if ($transaction == "borrow") {
        $validDue = preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $due)
            ? DateTime::createFromFormat("!Y-m-d", $due) : false;
        if (!$validDue || $validDue->format("Y-m-d") != $due || $due <= $date) {
            $errors["due_date"] = "Choose a due date after the borrowing date.";
        }
    }
    if (strlen($notes) > 500) {
        $errors["notes"] = "Keep notes within 500 characters.";
    }

    if (count($errors) == 0) {
        // Keep the loan, book status and member count together in one transaction.
        mysqli_begin_transaction($conn);
        $stmt = mysqli_prepare($conn, "SELECT * FROM members WHERE member_id = ? FOR UPDATE");
        mysqli_stmt_bind_param($stmt, "s", $memberId);
        mysqli_stmt_execute($stmt);
        $member = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        $stmt = mysqli_prepare($conn, "SELECT * FROM books WHERE book_id = ? FOR UPDATE");
        mysqli_stmt_bind_param($stmt, "s", $bookId);
        mysqli_stmt_execute($stmt);
        $book = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if (!$member) {
            $errors["member_id"] = "This member was not found.";
        }
        if (!$book) {
            $errors["book_id"] = "This book was not found.";
        }

        if (count($errors) == 0 && $transaction == "borrow") {
            if ($member["status"] != "Active" || $member["active_loans"] >= 20) {
                $errors["member_id"] = "Borrowing needs an active member with fewer than 20 loans.";
            }
            $stmt = mysqli_prepare($conn, "SELECT loan_id FROM loans WHERE book_id = ? AND returned IS NULL");
            mysqli_stmt_bind_param($stmt, "s", $bookId);
            mysqli_stmt_execute($stmt);
            $openLoans = mysqli_stmt_get_result($stmt);
            if ($book["status"] != "Available" || mysqli_num_rows($openLoans) > 0) {
                $errors["book_id"] = "This book is not available for borrowing.";
            }
            if (count($errors) == 0) {
                $sql = "INSERT INTO loans (book_id, member_id, borrowed, due, status, notes) ";
                $sql .= "VALUES (?, ?, ?, ?, 'Borrowed', ?)";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "sssss", $bookId, $memberId, $date, $due, $notes);
                $saved = mysqli_stmt_execute($stmt);
                $loanId = mysqli_insert_id($conn);
                $stmt = mysqli_prepare($conn, "UPDATE books SET status = 'Borrowed' WHERE book_id = ?");
                mysqli_stmt_bind_param($stmt, "s", $bookId);
                $saved = mysqli_stmt_execute($stmt) && $saved;
                $sql = "UPDATE members SET active_loans = active_loans + 1 WHERE member_id = ?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "s", $memberId);
                $saved = mysqli_stmt_execute($stmt) && $saved;
            }
        } elseif (count($errors) == 0 && $transaction == "return") {
            $sql = "SELECT * FROM loans WHERE member_id = ? AND book_id = ? AND returned IS NULL FOR UPDATE";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ss", $memberId, $bookId);
            mysqli_stmt_execute($stmt);
            $loan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
            if (!$loan) {
                $errors["book_id"] = "There is no open loan for this member and book.";
            } elseif ($date < $loan["borrowed"]) {
                $errors["transaction_date"] = "The return date cannot be before the borrowing date.";
            } else {
                $loanId = $loan["loan_id"];
                $sql = "UPDATE loans SET returned = ?, status = 'Returned', notes = ? WHERE loan_id = ?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "ssi", $date, $notes, $loanId);
                $saved = mysqli_stmt_execute($stmt);
                $stmt = mysqli_prepare($conn, "UPDATE books SET status = 'Available' WHERE book_id = ?");
                mysqli_stmt_bind_param($stmt, "s", $bookId);
                $saved = mysqli_stmt_execute($stmt) && $saved;
                $sql = "UPDATE members SET active_loans = GREATEST(0, active_loans - 1) WHERE member_id = ?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "s", $memberId);
                $saved = mysqli_stmt_execute($stmt) && $saved;
            }
        }
        if (count($errors) == 0 && $saved) {
            mysqli_commit($conn);
            $details = array("Result" => ucfirst($transaction) . " recorded.", "Loan ID" => $loanId,
                "Member" => $member["name"], "Member ID" => $memberId, "Book" => $book["title"],
                "Book ID" => $bookId, "Transaction date" => $date, "Notes" => $notes);
            if ($transaction == "borrow") {
                $details["Due date"] = $due;
            }
        } else {
            mysqli_rollback($conn);
            if (count($errors) == 0) {
                $errors["save"] = "The transaction could not be saved. Please try again.";
            }
        }
    }
}

$memberOptions = mysqli_query($conn, "SELECT member_id, name FROM members ORDER BY member_id");
$bookOptions = mysqli_query($conn, "SELECT book_id, title FROM books ORDER BY book_id");
$loanRows = mysqli_query($conn, "SELECT * FROM loans ORDER BY loan_id");
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8"/>
        <meta content="width=device-width, initial-scale=1" name="viewport"/>
        <title>
            Borrow and Return - Library Management System
        </title>
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
        />
    </head>
    <body class="bg-light">
        <a class="visually-hidden-focusable" href="#main-content">
            Skip to content
        </a>
        <header class="bg-white border-bottom py-3">
            <div class="container d-flex align-items-center gap-3">
                <a href="index.html">
                    <img
                        alt="Library home"
                        class="object-fit-contain"
                        height="50"
                        src="images/logo.png"
                        width="92"
                    />
                </a>
                <div>
                    <p class="fs-4 mb-0">
                        Library Management System
                    </p>
                    <p class="text-secondary mb-0">
                        Red Team · COMP3700
                    </p>
                </div>
            </div>
        </header>
        <nav aria-label="Main navigation" class="navbar navbar-expand-xl bg-dark" data-bs-theme="dark">
            <div class="container">
                <span class="navbar-brand d-xl-none">
                    Menu
                </span>
                <button
                    aria-controls="main-nav"
                    aria-expanded="false"
                    aria-label="Toggle navigation"
                    class="navbar-toggler"
                    data-bs-target="#main-nav"
                    data-bs-toggle="collapse"
                    type="button"
                >
                    <span class="navbar-toggler-icon">
                    </span>
                </button>
                <div class="collapse navbar-collapse" id="main-nav">
                    <ul class="navbar-nav gap-xl-2">
                        <li>
                            <a class="nav-link" href="index.html">
                                Home
                            </a>
                        </li>
                        <li>
                            <a class="nav-link" href="catalog.php">
                                Book Catalog
                            </a>
                        </li>
                        <li>
                            <a class="nav-link" href="members.php">
                                Members
                            </a>
                        </li>
                        <li>
                            <a class="nav-link" href="questionnaire.php">
                                Questionnaire
                            </a>
                        </li>
                        <li>
                            <a class="nav-link" href="calculate.php">
                                Calculator
                            </a>
                        </li>
                        <li>
                            <a class="nav-link" href="funpage.php">
                                Book Game
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <button
                                aria-expanded="false"
                                class="nav-link dropdown-toggle"
                                data-bs-toggle="dropdown"
                                type="button"
                            >
                                More
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="book-details.html">
                                        Book Details
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="manage-books.php">
                                        Manage Books
                                    </a>
                                </li>
                                <li>
                                    <a
                                        aria-current="page"
                                        class="dropdown-item active"
                                        href="borrow-return.php"
                                    >
                                        Borrow and Return
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="dashboard.html">
                                        Dashboard
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="login.php">
                                        Login
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="about.html">
                                        About Us
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="contact.php">
                                        Contact Us
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <main class="container py-4" id="main-content">
            <div class="row justify-content-center">
                <div class="col-12">
                    <h1 class="h2 mb-3">
                        Borrow and Return
                    </h1>
                    <p>
                        Use this form to borrow a book or record a return.
                    </p>
                    <?php showErrors($errors); ?>
                    <form
                        id="loan-form"
                        onreset="resetLoan()"
                        onsubmit="return checkLoan()"
                        action="borrow-return.php"
                        method="post"
                        novalidate="novalidate"
                        class="border rounded bg-white p-3 mb-3"
                    >
                        <fieldset class="row g-3 mb-3">
                            <legend class="h5">
                                Transaction details
                            </legend>
                            <div class="col-12">
                                <label class="form-check-label d-block mb-2">
                                    <input
                                        class="form-check-input me-1"
                                        id="borrow-choice"
                                        name="transaction"
                                        onclick="changeTransaction()"
                                        type="radio"
                                        value="borrow"
                                        <?php if ($_SERVER["REQUEST_METHOD"] == "POST"
                                            ? field($_POST, "transaction") == "borrow" : true)
                                            echo 'checked="checked"'; ?>
                                    />
                                    Borrow
                                </label>
                                <label class="form-check-label d-block mb-2">
                                    <input
                                        class="form-check-input me-1"
                                        id="return-choice"
                                        name="transaction"
                                        onclick="changeTransaction()"
                                        type="radio"
                                        value="return"
                                        <?php if ($_SERVER["REQUEST_METHOD"] == "POST"
                                            ? field($_POST, "transaction") == "return" : false)
                                            echo 'checked="checked"'; ?>
                                    />
                                    Return
                                </label>
                                <div class="text-danger small" id="transaction-error">
                                    <?php echo text($errors["transaction"] ?? ""); ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="member_id">
                                    Member
                                </label>
                                <select
                                    aria-describedby="member_id-error"
                                    class="form-select"
                                    id="member_id"
                                    name="member_id"
                                >
                                    <?php while ($option = mysqli_fetch_assoc($memberOptions)) { ?>
                                    <option value="<?php echo text($option["member_id"]); ?>"
                                        <?php if (field($_POST, "member_id") == $option["member_id"])
                                            echo 'selected="selected"'; ?>>
                                        <?php echo text($option["member_id"] . " - " . $option["name"]); ?>
                                    </option>
                                    <?php } ?>
                                </select>
                                <div class="text-danger small" id="member_id-error">
                                    <?php echo text($errors["member_id"] ?? ""); ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="book_id">
                                    Book
                                </label>
                                <select
                                    aria-describedby="book_id-error"
                                    class="form-select"
                                    id="book_id"
                                    name="book_id"
                                >
                                    <?php while ($option = mysqli_fetch_assoc($bookOptions)) { ?>
                                    <option value="<?php echo text($option["book_id"]); ?>"
                                        <?php if (field($_POST, "book_id") == $option["book_id"])
                                            echo 'selected="selected"'; ?>>
                                        <?php echo text($option["book_id"] . " - " . $option["title"]); ?>
                                    </option>
                                    <?php } ?>
                                </select>
                                <div class="text-danger small" id="book_id-error">
                                    <?php echo text($errors["book_id"] ?? ""); ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="transaction_date">
                                    Transaction date *
                                </label>
                                <input
                                    aria-describedby="transaction_date-error"
                                    class="form-control"
                                    id="transaction_date"
                                    name="transaction_date"
                                    required="required"
                                    type="date"
                                    value="<?php
                                        echo text($_SERVER['REQUEST_METHOD'] == 'POST'
                                            ? field($_POST, 'transaction_date') : '');
                                    ?>"
                                />
                                <div class="text-danger small" id="transaction_date-error">
                                    <?php echo text($errors["transaction_date"] ?? ""); ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="due_date">
                                    Due date for a new loan
                                </label>
                                <input
                                    aria-describedby="due_date-error"
                                    class="form-control"
                                    id="due_date"
                                    name="due_date"
                                    required=""
                                    type="date"
                                    value="<?php
                                        echo text($_SERVER['REQUEST_METHOD'] == 'POST'
                                            ? field($_POST, 'due_date') : '');
                                    ?>"
                                />
                                <div class="text-danger small" id="due_date-error">
                                    <?php echo text($errors["due_date"] ?? ""); ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="notes">
                                    Notes
                                </label>
                                <textarea
                                    aria-describedby="notes-error"
                                    class="form-control"
                                    id="notes"
                                    name="notes"
                                    rows="4"
                                    maxlength="500"
                                ><?php echo text(field($_POST, "notes")); ?></textarea>
                                <div class="text-danger small" id="notes-error">
                                    <?php echo text($errors["notes"] ?? ""); ?>
                                </div>
                            </div>
                        </fieldset>
                        <p>
                            <input class="btn btn-danger" type="submit" value="Submit Request"/>
                            <input class="btn btn-outline-secondary" type="reset" value="Reset"/>
                        </p>
                        <p class="small text-secondary">
                            Submit the form to process these details with PHP.
                        </p>
                        <p class="form-status mb-0" id="loan-message" role="status">
                        </p>
                    </form>
                    <?php showDetails($details); ?>
                    <p>
                        For a return request, leave the due date empty. For a new loan, choose a due date
                        after the borrowing date.
                    </p>
                    <h3 class="h5 mt-4">
                        Borrowing steps
                    </h3>
                    <ol>
                        <li>
                            Choose an available book.
                        </li>
                        <li>
                            Use an active member ID.
                        </li>
                        <li>
                            Request a 14-day loan and return the book on time.
                        </li>
                    </ol>
                    <p>
                        These are sample project rules, not official university library policies.
                    </p>
                    <h3 class="h5 mt-4">
                        Borrowing records
                    </h3>
                    <div aria-label="Borrowing records" class="table-responsive" role="region" tabindex="0">
                        <table class="table table-bordered align-middle">
                            <caption>
                                Saved borrowing and return records
                            </caption>
                            <thead>
                                <tr>
                                    <th rowspan="2" scope="col">
                                        Loan ID
                                    </th>
                                    <th rowspan="2" scope="col">
                                        Book ID
                                    </th>
                                    <th rowspan="2" scope="col">
                                        Member
                                    </th>
                                    <th colspan="2" scope="colgroup">
                                        Dates
                                    </th>
                                    <th rowspan="2" scope="col">
                                        Status
                                    </th>
                                </tr>
                                <tr>
                                    <th scope="col">
                                        Borrowed
                                    </th>
                                    <th scope="col">
                                        Due
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($loan = mysqli_fetch_assoc($loanRows)) { ?>
                                <tr>
                                    <th scope="row"><?php echo text($loan["loan_id"]); ?></th>
                                    <td><?php echo text($loan["book_id"]); ?></td>
                                    <td><?php echo text($loan["member_id"]); ?></td>
                                    <td><?php echo text($loan["borrowed"]); ?></td>
                                    <td><?php echo text($loan["due"]); ?></td>
                                    <td><?php echo text($loan["status"]); ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="5" scope="row">
                                        Total saved records
                                    </th>
                                    <td><?php echo mysqli_num_rows($loanRows); ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </main>
        <footer class="border-top bg-white py-3 mt-4">
            <div class="container">
                <p class="mb-1">
                    Red Team | Sultan Qaboos University | COMP3700 | Fall 2026
                </p>
                <p class="small text-secondary mb-0">
                    Library Management System · Student Project
                </p>
            </div>
        </footer>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
        </script>
        <script src="js/loans.js">
        </script>
        <script>
            changeTransaction();
        </script>
    </body>
</html>
