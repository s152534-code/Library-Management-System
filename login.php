<?php
require "database.php";
$errors = array();
$details = array();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = field($_POST, "demo_username");
    $password = field($_POST, "demo_password");
    $role = field($_POST, "role");

    if ($username == "" || strlen($username) > 30 || $password == "" || strlen($password) > 72) {
        $errors[] = "Enter your username and password.";
    }
    if (!in_array($role, array("member", "librarian"))) {
        $errors[] = "Choose a valid role.";
    }

    if (count($errors) == 0) {
        $sql = "SELECT accounts.*, members.name FROM accounts ";
        $sql .= "JOIN members ON accounts.member_id = members.member_id ";
        $sql .= "WHERE username = ? AND role = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $username, $role);
        mysqli_stmt_execute($stmt);
        $account = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($account && password_verify($password, $account["password_hash"])) {
            $details = array("Result" => "Account details verified.",
                "Username" => $account["username"], "Role" => $account["role"],
                "Member ID" => $account["member_id"], "Name" => $account["name"]);
        } else {
            $errors[] = "The username, password or role is incorrect.";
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
            Login - Library Management System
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
                                    <a aria-current="page" class="dropdown-item active" href="login.php">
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
                        Login
                    </h1>
                    <p>
                        Enter a practice account to check its details against the database.
                    </p>
                    <?php showErrors($errors); ?>
                    <form
                        class="was-validated border rounded bg-white p-3 mb-3"
                        action="login.php"
                        method="post"
                    >
                        <fieldset class="row g-3 mb-3">
                            <legend class="h5">
                                login details
                            </legend>
                            <div class="col-md-6">
                                <label class="form-label" for="demo_username">
                                    username
                                </label>
                                <input
                                    aria-describedby="demo_username-error"
                                    class="form-control"
                                    id="demo_username"
                                    name="demo_username"
                                    pattern=".*\S.*"
                                    required="required"
                                    type="text"
                                    maxlength="30"
                                    value="<?php
                                        echo text($_SERVER['REQUEST_METHOD'] == 'POST'
                                            ? field($_POST, 'demo_username') : 'demo-user');
                                    ?>"
                                />
                                <div class="invalid-feedback" id="demo_username-error">
                                    Please check this field.
                                </div>
                            </div>
                            <p class="col-12">
                                Practice account: demo-user. Password: demo-only. Select Member.
                            </p>
                            <div class="col-md-6">
                                <label class="form-label" for="demo_password">
                                    Password
                                </label>
                                <input
                                    aria-describedby="demo_password-error"
                                    autocomplete="off"
                                    class="form-control"
                                    id="demo_password"
                                    name="demo_password"
                                    type="password"
                                    value="demo-only"
                                    maxlength="72"
                                />
                                <div class="invalid-feedback" id="demo_password-error">
                                    Please check this field.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="role">
                                    Role
                                </label>
                                <select
                                    aria-describedby="role-error"
                                    class="form-select"
                                    id="role"
                                    name="role"
                                >
                                    <option value="member"
                                            <?php if (field($_POST, "role") == "member")
                                                echo 'selected="selected"'; ?>>
                                        Member
                                    </option>
                                    <option value="librarian"
                                            <?php if (field($_POST, "role") == "librarian")
                                                echo 'selected="selected"'; ?>>
                                        Librarian
                                    </option>
                                </select>
                                <div class="invalid-feedback" id="role-error">
                                    Please check this field.
                                </div>
                            </div>
                        </fieldset>
                        <p>
                            <input class="btn btn-danger" type="submit" value="Submit Login"/>
                            <input class="btn btn-outline-secondary" type="reset" value="Reset"/>
                        </p>
                        <p class="small text-secondary">
                            Submit the form to process these details with PHP.
                        </p>
                        <p class="form-status mb-0" id="login-message" role="status">
                        </p>
                    </form>
                    <?php showDetails($details); ?>
                    <p>
                        <a href="members.php">
                            Open the member registration form
                        </a>
                    </p>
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
