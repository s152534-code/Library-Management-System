<?php
require "database.php";
$errors = array();
$details = array();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = field($_POST, "reader-name");
    $id = field($_POST, "reader-id");
    $phone = field($_POST, "reader-phone");
    $email = field($_POST, "reader-email");
    $frequency = field($_POST, "visit-frequency");
    $rating = field($_POST, "rating");
    $comments = field($_POST, "reader-comments");
    $consent = field($_POST, "reader-consent") == "1" ? 1 : 0;

    // Repeat the checks on the server because JavaScript can be turned off.
    $namePattern = "/^[A-Za-z]+(['-][A-Za-z]+)*( +[A-Za-z]+(['-][A-Za-z]+)*)+$/";
    if (!preg_match($namePattern, $name) || strlen($name) > 80) {
        $errors["reader-name"] = "Enter at least two names in English, up to 80 characters.";
    }
    if (!preg_match('/^MB[0-9]{3}$/', $id)) {
        $errors["reader-id"] = "Enter MB followed by three digits, such as MB001.";
    }
    if (!preg_match('/^(\+968[ -]?)?[279][0-9]{7}$/', $phone)) {
        $errors["reader-phone"] = "Enter eight digits starting with 2, 7 or 9, optionally after +968.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $errors["reader-email"] = "Enter a valid email address of no more than 100 characters.";
    }
    if (!in_array($frequency, array("Every week", "Every month", "Occasionally"))) {
        $errors["visit-frequency"] = "Choose how often you visit.";
    }
    if (!in_array($rating, array("Good", "Average", "Poor"))) {
        $errors["rating"] = "Choose a rating.";
    }
    if (strlen($comments) < 20 || strlen($comments) > 500) {
        $errors["reader-comments"] = "Write a comment of 20 to 500 characters.";
    }
    if (!$consent) {
        $errors["reader-consent"] = "Please tick the confirmation checkbox.";
    }

    if (count($errors) == 0) {
        $stmt = mysqli_prepare($conn, "SELECT member_id FROM members WHERE member_id = ?");
        mysqli_stmt_bind_param($stmt, "s", $id);
        mysqli_stmt_execute($stmt);
        if (mysqli_num_rows(mysqli_stmt_get_result($stmt)) == 0) {
            $errors["reader-id"] = "This member ID is not registered.";
        } else {
            $sql = "INSERT INTO feedback (member_id, name, phone, email, frequency, rating, comments, consent) ";
            $sql .= "VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sssssssi", $id, $name, $phone, $email,
                $frequency, $rating, $comments, $consent);
            if (mysqli_stmt_execute($stmt)) {
                $feedbackId = mysqli_insert_id($conn);
                $stmt = mysqli_prepare($conn, "SELECT * FROM feedback WHERE feedback_id = ?");
                mysqli_stmt_bind_param($stmt, "i", $feedbackId);
                mysqli_stmt_execute($stmt);
                $saved = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
                $details = array("Result" => "Thank you. Your feedback has been saved.",
                    "Feedback ID" => $saved["feedback_id"], "Member ID" => $saved["member_id"],
                    "Name" => $saved["name"], "Phone" => $saved["phone"], "Email" => $saved["email"],
                    "Visit frequency" => $saved["frequency"], "Rating" => $saved["rating"],
                    "Comments" => $saved["comments"], "Confirmation" => "Yes");
            } else {
                $errors["save"] = "Your feedback could not be saved. Please try again.";
            }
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
            Questionnaire - Library Management System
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
                            <a aria-current="page" class="nav-link active" href="questionnaire.php">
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
                        Library Questionnaire
                    </h1>
                    <p>
                        Tell us what you think about the website and library services. Fields marked * are
                        required.
                    </p>
                    <div class="card">
                        <div class="card-body">
                            <?php showErrors($errors); ?>
                            <form
                                class="row g-3"
                                id="questionnaire-form"
                                onreset="resetQuestionnaire()"
                                onsubmit="return checkQuestionnaire()"
                                action="questionnaire.php"
                                method="post"
                                novalidate="novalidate"
                            >
                                <div class="col-md-6">
                                    <label class="form-label" for="reader-name">
                                        Full name *
                                    </label>
                                    <input
                                        aria-describedby="reader-name-help reader-name-error"
                                        class="form-control"
                                        id="reader-name"
                                        maxlength="80"
                                        name="reader-name"
                                        pattern="[A-Za-z]+(['\-][A-Za-z]+)*( +[A-Za-z]+(['\-][A-Za-z]+)*)+"
                                        required=""
                                        type="text"
                                        value="<?php
                                            echo text($_SERVER['REQUEST_METHOD'] == 'POST'
                                                ? field($_POST, 'reader-name') : '');
                                        ?>"
                                    />
                                    <div class="text-danger small" id="reader-name-error">
                                        <?php echo text($errors["reader-name"] ?? ""); ?>
                                    </div>
                                    <div class="form-text" id="reader-name-help">
                                        Use at least two names in English. Hyphens and apostrophes are
                                        allowed.
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="reader-id">
                                        Member ID *
                                    </label>
                                    <input
                                        aria-describedby="reader-id-help reader-id-error"
                                        class="form-control"
                                        id="reader-id"
                                        maxlength="5"
                                        name="reader-id"
                                        pattern="MB[0-9]{3}"
                                        placeholder="MB001"
                                        required=""
                                        type="text"
                                        value="<?php
                                            echo text($_SERVER['REQUEST_METHOD'] == 'POST'
                                                ? field($_POST, 'reader-id') : '');
                                        ?>"
                                    />
                                    <div class="text-danger small" id="reader-id-error">
                                        <?php echo text($errors["reader-id"] ?? ""); ?>
                                    </div>
                                    <div class="form-text" id="reader-id-help">
                                        Use MB followed by three digits, for example MB001.
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="reader-phone">
                                        Mobile number *
                                    </label>
                                    <input
                                        aria-describedby="reader-phone-help reader-phone-error"
                                        class="form-control"
                                        id="reader-phone"
                                        maxlength="15"
                                        name="reader-phone"
                                        pattern="(\+968[ \-]?)?[279][0-9]{7}"
                                        placeholder="+968 91234567"
                                        required=""
                                        type="tel"
                                        value="<?php
                                            echo text($_SERVER['REQUEST_METHOD'] == 'POST'
                                                ? field($_POST, 'reader-phone') : '');
                                        ?>"
                                    />
                                    <div class="text-danger small" id="reader-phone-error">
                                        <?php echo text($errors["reader-phone"] ?? ""); ?>
                                    </div>
                                    <div class="form-text" id="reader-phone-help">
                                        Enter eight digits starting with 2 or 7 or 9. You may add +968.
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="reader-email">
                                        Email *
                                    </label>
                                    <input
                                        aria-describedby="reader-email-error"
                                        class="form-control"
                                        id="reader-email"
                                        maxlength="100"
                                        name="reader-email"
                                        pattern="[^@\s]+@[^@\s]+\.[^@\s]+"
                                        required=""
                                        type="email"
                                        value="<?php
                                            echo text($_SERVER['REQUEST_METHOD'] == 'POST'
                                                ? field($_POST, 'reader-email') : '');
                                        ?>"
                                    />
                                    <div class="text-danger small" id="reader-email-error">
                                        <?php echo text($errors["reader-email"] ?? ""); ?>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="visit-frequency">
                                        How often do you visit?
                                    </label>
                                    <select class="form-select" id="visit-frequency" name="visit-frequency">
                                        <option value="Every week"
                                            <?php if (field($_POST, "visit-frequency") == "Every week")
                                                echo 'selected="selected"'; ?>>
                                            Every week
                                        </option>
                                        <option value="Every month"
                                            <?php if (field($_POST, "visit-frequency") == "Every month")
                                                echo 'selected="selected"'; ?>>
                                            Every month
                                        </option>
                                        <option value="Occasionally"
                                            <?php if (field($_POST, "visit-frequency") == "Occasionally")
                                                echo 'selected="selected"'; ?>>
                                            Occasionally
                                        </option>
                                    </select>
                                    <div class="text-danger small" id="visit-frequency-error">
                                        <?php echo text($errors["visit-frequency"] ?? ""); ?>
                                    </div>
                                </div>
                                <fieldset class="col-md-6">
                                    <legend class="fs-6">
                                        How was your experience? *
                                    </legend>
                                    <div class="form-check form-check-inline">
                                        <input
                                            class="form-check-input"
                                            id="rating-good"
                                            name="rating"
                                            required=""
                                            type="radio"
                                            value="Good"
                                            <?php if ($_SERVER["REQUEST_METHOD"] == "POST"
                                                ? field($_POST, "rating") == "Good" : false)
                                                echo 'checked="checked"'; ?>
                                        />
                                        <label class="form-check-label" for="rating-good">
                                            Good
                                        </label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input
                                            class="form-check-input"
                                            id="rating-average"
                                            name="rating"
                                            required=""
                                            type="radio"
                                            value="Average"
                                            <?php if ($_SERVER["REQUEST_METHOD"] == "POST"
                                                ? field($_POST, "rating") == "Average" : false)
                                                echo 'checked="checked"'; ?>
                                        />
                                        <label class="form-check-label" for="rating-average">
                                            Average
                                        </label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input
                                            class="form-check-input"
                                            id="rating-poor"
                                            name="rating"
                                            required=""
                                            type="radio"
                                            value="Poor"
                                            <?php if ($_SERVER["REQUEST_METHOD"] == "POST"
                                                ? field($_POST, "rating") == "Poor" : false)
                                                echo 'checked="checked"'; ?>
                                        />
                                        <label class="form-check-label" for="rating-poor">
                                            Poor
                                        </label>
                                    </div>
                                    <div class="text-danger small" id="rating-error">
                                        <?php echo text($errors["rating"] ?? ""); ?>
                                    </div>
                                </fieldset>
                                <div class="col-12">
                                    <label class="form-label" for="reader-comments">
                                        What could we improve? *
                                    </label>
                                    <textarea
                                        aria-describedby="comments-help"
                                        class="form-control"
                                        id="reader-comments"
                                        maxlength="500"
                                        minlength="20"
                                        required=""
                                        rows="3"
                                        name="reader-comments"
                                    ><?php echo text(field($_POST, "reader-comments")); ?></textarea>
                                    <div class="text-danger small" id="reader-comments-error">
                                        <?php echo text($errors["reader-comments"] ?? ""); ?>
                                    </div>
                                    <div class="form-text" id="comments-help">
                                        Write 20 to 500 characters.
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input
                                            class="form-check-input"
                                            id="reader-consent"
                                            required=""
                                            type="checkbox"
                                            name="reader-consent"
                                            value="1"
                                            <?php if ($_SERVER["REQUEST_METHOD"] == "POST"
                                                ? field($_POST, "reader-consent") == "1" : false)
                                                echo 'checked="checked"'; ?>
                                        />
                                        <label class="form-check-label" for="reader-consent">
                                            I am using sample details for this course project. *
                                        </label>
                                        <div class="text-danger small" id="reader-consent-error">
                                            <?php echo text($errors["reader-consent"] ?? ""); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 d-flex gap-2">
                                    <button class="btn btn-danger" type="submit">
                                        Submit feedback
                                    </button>
                                    <button class="btn btn-outline-secondary" type="reset">
                                        Reset
                                    </button>
                                </div>
                                <p class="form-status col-12 mb-0" id="questionnaire-message" role="status">
                                </p>
                            </form>
                            <?php showDetails($details); ?>
                        </div>
                    </div>
                    <p class="small text-secondary mt-3">
                        Your feedback is saved after the form details have been checked.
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
        <script src="js/questionnaire.js">
        </script>
    </body>
</html>
