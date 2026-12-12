<?php
require "database.php";
$errors = array();
$details = array();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = field($_POST, "member-id");
    $name = field($_POST, "member-name");
    $type = field($_POST, "member-type");
    $status = field($_POST, "member-status");
    $loans = field($_POST, "member-loans");

    if (!preg_match('/^MB[0-9]{3}$/', $id)) {
        $errors[] = "Member ID must be MB followed by three digits.";
    }
    if ($name == "" || strlen($name) > 80) {
        $errors[] = "Enter a member name of 1 to 80 characters.";
    }
    if (!in_array($type, array("Student", "Teacher", "Community"))) {
        $errors[] = "Choose a valid member type.";
    }
    if (!in_array($status, array("Active", "Inactive"))) {
        $errors[] = "Choose Active or Inactive.";
    }
    if (!preg_match('/^[0-9]+$/', $loans) || $loans > 20) {
        $errors[] = "Active loans must be a whole number from 0 to 20.";
    }

    if (count($errors) == 0) {
        $sql = "INSERT INTO members (member_id, name, member_type, status, active_loans) ";
        $sql .= "VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssi", $id, $name, $type, $status, $loans);
        if (mysqli_stmt_execute($stmt)) {
            $details = array("Result" => "Member added.", "Member ID" => $id,
                "Name" => $name, "Type" => $type, "Status" => $status, "Active loans" => $loans);
        } elseif (mysqli_errno($conn) == 1062) {
            $errors[] = "This member ID already exists. Use another ID.";
        } else {
            $errors[] = "The member could not be saved. Please check the values.";
        }
    }
}

$query = field($_GET, "member-query");
$typeFilter = field($_GET, "filter-type");
if ($typeFilter == "") {
    $typeFilter = "All types";
}
$sql = "SELECT * FROM members WHERE (member_id LIKE ? OR name LIKE ?) ";
$sql .= "AND (? = 'All types' OR member_type = ?) ORDER BY member_id";
$stmt = mysqli_prepare($conn, $sql);
$search = "%" . $query . "%";
mysqli_stmt_bind_param($stmt, "ssss", $search, $search, $typeFilter, $typeFilter);
mysqli_stmt_execute($stmt);
$memberRows = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8"/>
        <meta content="width=device-width, initial-scale=1" name="viewport"/>
        <title>
            Members - Library Management System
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
                            <a aria-current="page" class="nav-link active" href="members.php">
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
                        Members
                    </h1>
                    <p>
                        Find a member or add another record to the list.
                    </p>
                    <section class="card mb-4">
                        <div class="card-body">
                            <h2 class="h5">
                                Find a member
                            </h2>
                            <?php showErrors($errors); ?>
                            <form
                                class="row g-3 was-validated"
                                id="member-search"
                                action="members.php"
                                method="get"
                            >
                                <div class="col-md-6">
                                    <label class="form-label" for="member-query">
                                        ID or name
                                    </label>
                                    <input
                                        aria-describedby="member-query-error"
                                        class="form-control"
                                        id="member-query"
                                        maxlength="80"
                                        name="member-query"
                                        type="text"
                                        value="<?php echo text(field($_GET, 'member-query')); ?>"
                                    />
                                    <div class="invalid-feedback" id="member-query-error">
                                        Please enter id or name.
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="filter-type">
                                        Member type
                                    </label>
                                    <select class="form-select" id="filter-type" name="filter-type">
                                        <option value="All types"
                                            <?php if (field($_GET, "filter-type") == "All types")
                                                echo 'selected="selected"'; ?>>
                                            All types
                                        </option>
                                        <option value="Student"
                                            <?php if (field($_GET, "filter-type") == "Student")
                                                echo 'selected="selected"'; ?>>
                                            Student
                                        </option>
                                        <option value="Teacher"
                                            <?php if (field($_GET, "filter-type") == "Teacher")
                                                echo 'selected="selected"'; ?>>
                                            Teacher
                                        </option>
                                        <option value="Community"
                                            <?php if (field($_GET, "filter-type") == "Community")
                                                echo 'selected="selected"'; ?>>
                                            Community
                                        </option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Please select an option.
                                    </div>
                                </div>
                                <div class="col-12 d-flex gap-2">
                                    <button class="btn btn-danger" type="submit">
                                        Search
                                    </button>
                                    <a class="btn btn-outline-secondary" href="members.php">Reset</a>
                                </div>
                            </form>
                        </div>
                    </section>
                    <p id="member-count" role="status">
                        Showing <?php echo mysqli_num_rows($memberRows); ?> members.
                    </p>
                    <div aria-label="Library members" class="table-responsive" role="region" tabindex="0">
                        <table
                            aria-label="Library members"
                            class="table table-bordered align-middle mb-0"
                            id="member-table"
                        >
                            <thead>
                                <tr><th>ID</th><th>Name</th><th>Type</th><th>Status</th><th>Active loans</th></tr>
                            </thead>
                            <tbody>
                                <?php while ($member = mysqli_fetch_assoc($memberRows)) { ?>
                                <tr>
                                    <td><?php echo text($member["member_id"]); ?></td>
                                    <td><?php echo text($member["name"]); ?></td>
                                    <td><?php echo text($member["member_type"]); ?></td>
                                    <td><?php echo text($member["status"]); ?></td>
                                    <td><?php echo text($member["active_loans"]); ?></td>
                                </tr>
                                <?php } ?>
                                <?php if (mysqli_num_rows($memberRows) == 0) { ?>
                                <tr><td colspan="5">No members match your search.</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    <section class="card mt-4">
                        <div class="card-body">
                            <h2 class="h5">
                                Add a member
                            </h2>
                            <form
                                class="row g-3 was-validated"
                                id="member-add"
                                action="members.php"
                                method="post"
                            >
                                <div class="col-md-6">
                                    <label class="form-label" for="member-id">
                                        Member ID *
                                    </label>
                                    <input
                                        aria-describedby="member-id-help member-id-error"
                                        class="form-control"
                                        id="member-id"
                                        name="member-id"
                                        pattern="MB[0-9]{3}"
                                        placeholder="MB006"
                                        required=""
                                        type="text"
                                        value="<?php
                                            echo text($_SERVER['REQUEST_METHOD'] == 'POST'
                                                ? field($_POST, 'member-id') : '');
                                        ?>"
                                    />
                                    <div class="form-text" id="member-id-help">
                                        Use MB followed by three digits, for example MB005.
                                    </div>
                                    <div class="invalid-feedback" id="member-id-error">
                                        Use MB followed by three digits, for example MB005.
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="member-name">
                                        Member name *
                                    </label>
                                    <input
                                        aria-describedby="member-name-error"
                                        class="form-control"
                                        id="member-name"
                                        maxlength="80"
                                        name="member-name"
                                        pattern=".*\S.*"
                                        placeholder="Demo Member 05"
                                        required=""
                                        type="text"
                                        value="<?php
                                            echo text($_SERVER['REQUEST_METHOD'] == 'POST'
                                                ? field($_POST, 'member-name') : '');
                                        ?>"
                                    />
                                    <div class="invalid-feedback" id="member-name-error">
                                        Please enter member name.
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="member-type">
                                        Member type
                                    </label>
                                    <select class="form-select" id="member-type" name="member-type">
                                        <option value="Student"
                                            <?php if (field($_POST, "member-type") == "Student")
                                                echo 'selected="selected"'; ?>>
                                            Student
                                        </option>
                                        <option value="Teacher"
                                            <?php if (field($_POST, "member-type") == "Teacher")
                                                echo 'selected="selected"'; ?>>
                                            Teacher
                                        </option>
                                        <option value="Community"
                                            <?php if (field($_POST, "member-type") == "Community")
                                                echo 'selected="selected"'; ?>>
                                            Community
                                        </option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Please select an option.
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="member-status">
                                        Status
                                    </label>
                                    <select class="form-select" id="member-status" name="member-status">
                                        <option value="Active"
                                            <?php if (field($_POST, "member-status") == "Active")
                                                echo 'selected="selected"'; ?>>
                                            Active
                                        </option>
                                        <option value="Inactive"
                                            <?php if (field($_POST, "member-status") == "Inactive")
                                                echo 'selected="selected"'; ?>>
                                            Inactive
                                        </option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Please select an option.
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="member-loans">
                                        Active loans *
                                    </label>
                                    <input
                                        aria-describedby="member-loans-error"
                                        class="form-control"
                                        id="member-loans"
                                        max="20"
                                        min="0"
                                        name="member-loans"
                                        required=""
                                        step="1"
                                        type="number"
                                        value="<?php
                                            echo text($_SERVER['REQUEST_METHOD'] == 'POST'
                                                ? field($_POST, 'member-loans') : '0');
                                        ?>"
                                    />
                                    <div class="invalid-feedback" id="member-loans-error">
                                        Please enter active loans.
                                    </div>
                                </div>
                                <div class="col-12 d-flex gap-2">
                                    <button class="btn btn-danger" type="submit">
                                        Add member
                                    </button>
                                    <button class="btn btn-outline-secondary" type="reset">
                                        Reset
                                    </button>
                                </div>
                                <p class="form-status col-12 mb-0" id="member-message" role="status">
                                </p>
                            </form>
                            <?php showDetails($details); ?>
                            <p class="small text-secondary mt-3">
                                Records are saved in the database and remain after refreshing the page.
                            </p>
                        </div>
                    </section>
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
