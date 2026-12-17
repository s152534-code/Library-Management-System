<?php
require "database.php";
$errors = array();
$details = array();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $books = field($_POST, "late-books");
    $days = field($_POST, "late-days");
    $pages = field($_POST, "print-pages");
    $type = field($_POST, "fee-member");
    $active = field($_POST, "active-member") == "1" ? 1 : 0;

    if (!preg_match('/^[0-9]+$/', $books) || $books > 50) {
        $errors[] = "The number of books must be a whole number from 0 to 50.";
    }
    if (!preg_match('/^[0-9]+$/', $days) || $days > 365) {
        $errors[] = "Days overdue must be a whole number from 0 to 365.";
    }
    if (!preg_match('/^[0-9]+$/', $pages) || $pages > 1000) {
        $errors[] = "Printed pages must be a whole number from 0 to 1000.";
    }
    if (!in_array($type, array("Student", "Teacher", "Community"))) {
        $errors[] = "Choose a valid member type.";
    }

    if (count($errors) == 0) {
        $stmt = mysqli_prepare($conn, "SELECT * FROM fee_rates WHERE member_type = ? AND active_member = ?");
        mysqli_stmt_bind_param($stmt, "si", $type, $active);
        mysqli_stmt_execute($stmt);
        $rate = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if (!$rate) {
            $errors[] = "No fee rate was found for this membership.";
        } else {
            // Use the same formula as Part 3, with rates read from MySQL.
            $fine = $books * $days * $rate["daily_fine"];
            $maximum = $books * $rate["maximum_fine"];
            if ($fine > $maximum) {
                $fine = $maximum;
            }
            $discount = $fine * $rate["discount_percent"] / 100;
            $printing = $pages * $rate["printing_rate"];
            $total = $fine - $discount + $printing;
            $details = array("Overdue books" => $books, "Days overdue" => $days,
                "Pages to print" => $pages, "Member type" => $type,
                "Active membership" => $active ? "Yes" : "No",
                "Overdue fine (OMR)" => number_format($fine, 3),
                "Discount (OMR)" => number_format($discount, 3),
                "Printing (OMR)" => number_format($printing, 3),
                "Total (OMR)" => number_format($total, 3));
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8"/>
        <meta content="width=device-width, initial-scale=1" name="viewport"/>
        <title>
            Library Fee Calculator - Library Management System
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
                            <a aria-current="page" class="nav-link active" href="calculate.php">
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
                                    <a class="dropdown-item" href="borrow-return.php">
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
                    <h1 class="h2">
                        Library Fee Calculator
                    </h1>
                    <p>
                        Estimate overdue fines and printing costs in Omani rials (OMR).
                    </p>
                    <div class="row g-4">
                        <div class="col-lg-7">
                            <div class="card">
                                <div class="card-body">
                                    <?php showErrors($errors); ?>
                                    <form
                                        class="row g-3 was-validated"
                                        id="calculator-form"
                                        action="calculate.php"
                                        method="post"
                                    >
                                        <div class="col-md-6">
                                            <label class="form-label" for="late-books">
                                                Number of overdue books *
                                            </label>
                                            <input
                                                aria-describedby="late-books-error"
                                                class="form-control"
                                                id="late-books"
                                                max="50"
                                                min="0"
                                                name="late-books"
                                                required=""
                                                step="1"
                                                type="number"
                                                value="<?php
                                                    echo text($_SERVER['REQUEST_METHOD'] == 'POST'
                                                        ? field($_POST, 'late-books') : '2');
                                                ?>"
                                            />
                                            <div class="invalid-feedback" id="late-books-error">
                                                Please enter number of overdue books.
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="late-days">
                                                Days overdue *
                                            </label>
                                            <input
                                                aria-describedby="late-days-error"
                                                class="form-control"
                                                id="late-days"
                                                max="365"
                                                min="0"
                                                name="late-days"
                                                required=""
                                                step="1"
                                                type="number"
                                                value="<?php
                                                    echo text($_SERVER['REQUEST_METHOD'] == 'POST'
                                                        ? field($_POST, 'late-days') : '5');
                                                ?>"
                                            />
                                            <div class="invalid-feedback" id="late-days-error">
                                                Please enter days overdue.
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="print-pages">
                                                Pages to print *
                                            </label>
                                            <input
                                                aria-describedby="print-pages-error"
                                                class="form-control"
                                                id="print-pages"
                                                max="1000"
                                                min="0"
                                                name="print-pages"
                                                required=""
                                                step="1"
                                                type="number"
                                                value="<?php
                                                    echo text($_SERVER['REQUEST_METHOD'] == 'POST'
                                                        ? field($_POST, 'print-pages') : '10');
                                                ?>"
                                            />
                                            <div class="invalid-feedback" id="print-pages-error">
                                                Please enter pages to print.
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="fee-member">
                                                Member type
                                            </label>
                                            <select class="form-select" id="fee-member" name="fee-member">
                                                <option value="Student"
                                            <?php if (field($_POST, "fee-member") == "Student")
                                                echo 'selected="selected"'; ?>>
                                                    Student
                                                </option>
                                                <option value="Teacher"
                                            <?php if (field($_POST, "fee-member") == "Teacher")
                                                echo 'selected="selected"'; ?>>
                                                    Teacher
                                                </option>
                                                <option value="Community"
                                            <?php if (field($_POST, "fee-member") == "Community")
                                                echo 'selected="selected"'; ?>>
                                                    Community
                                                </option>
                                            </select>
                                            <div class="invalid-feedback">
                                                Please select an option.
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    id="active-member"
                                                    type="checkbox"
                                                    name="active-member"
                                                    value="1"
                                                    <?php if ($_SERVER["REQUEST_METHOD"] == "POST"
                                                        ? field($_POST, "active-member") == "1" : true)
                                                        echo 'checked="checked"'; ?>
                                                />
                                                <label class="form-check-label" for="active-member">
                                                    Active membership
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-12 d-flex gap-2">
                                            <button class="btn btn-danger" type="submit">
                                                Calculate total
                                            </button>
                                            <button class="btn btn-outline-secondary" type="reset">
                                                Reset
                                            </button>
                                        </div>
                                    </form>
                                    <?php showDetails($details); ?>
                                </div>
                            </div>
                            
                        </div>
                        <div class="col-lg-5">
                            <div class="card">
                                <div class="card-body">
                                    <h2 class="h5">
                                        How the total is calculated
                                    </h2>
                                    <p>
                                        Overdue fine = books × days overdue × OMR 0.200, up to OMR 5.000 per
                                        book.
                                    </p>
                                    <p>
                                        Active students receive a 25% discount on the overdue fine. Printing
                                        costs OMR 0.025 per page.
                                    </p>
                                    <p>
                                        Total = overdue fine − discount + printing cost.
                                    </p>
                                    <p class="small text-secondary mb-0">
                                        These are sample project rates, not official university library
                                        charges.
                                    </p>
                                </div>
                            </div>
                        </div>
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
    </body>
</html>
