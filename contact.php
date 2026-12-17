<?php
require "database.php";
$errors = array();
$details = array();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = field($_POST, "sender_name");
    $email = field($_POST, "sender_email");
    $topic = field($_POST, "topic");
    $message = field($_POST, "message");

    if ($name == "" || strlen($name) > 75) {
        $errors[] = "Enter a name of 1 to 75 characters.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $errors[] = "Enter a valid email address of no more than 100 characters.";
    }
    if (!in_array($topic, array("books", "membership", "feedback"))) {
        $errors[] = "Choose Books, Membership or Feedback.";
    }
    if ($message == "" || strlen($message) > 2000) {
        $errors[] = "Write a message of 1 to 2000 characters.";
    }

    if (count($errors) == 0) {
        $stmt = mysqli_prepare($conn, "INSERT INTO messages (name, email, topic, message) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $topic, $message);
        if (mysqli_stmt_execute($stmt)) {
            // Read back the saved record for the confirmation table.
            $id = mysqli_insert_id($conn);
            $stmt = mysqli_prepare($conn, "SELECT * FROM messages WHERE message_id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $saved = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
            $details = array("Result" => "Message saved.", "Message ID" => $saved["message_id"],
                "Name" => $saved["name"], "Email" => $saved["email"],
                "Topic" => $saved["topic"], "Message" => $saved["message"]);
        } else {
            $errors[] = "Your message could not be saved. Please try again.";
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
            Contact Us - Library Management System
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
                                    <a aria-current="page" class="dropdown-item active" href="contact.php">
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
                        Contact Us
                    </h1>
                    <p>
                        Use the form below to prepare a message for the project team.
                    </p>
                    <?php showErrors($errors); ?>
                    <form
                        class="was-validated border rounded bg-white p-3 mb-3"
                        action="contact.php"
                        method="post"
                    >
                        <fieldset class="row g-3 mb-3">
                            <legend class="h5">
                                Your message
                            </legend>
                            <div class="col-md-6">
                                <label class="form-label" for="sender_name">
                                    Name *
                                </label>
                                <input
                                    aria-describedby="sender_name-error"
                                    class="form-control"
                                    id="sender_name"
                                    maxlength="75"
                                    name="sender_name"
                                    pattern=".*\S.*"
                                    required="required"
                                    type="text"
                                    value="<?php
                                        echo text($_SERVER['REQUEST_METHOD'] == 'POST'
                                            ? field($_POST, 'sender_name') : '');
                                    ?>"
                                />
                                <div class="invalid-feedback" id="sender_name-error">
                                    Please check this field.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="sender_email">
                                    Email *
                                </label>
                                <input
                                    aria-describedby="sender_email-error"
                                    class="form-control"
                                    id="sender_email"
                                    name="sender_email"
                                    required="required"
                                    type="email"
                                    value="<?php
                                        echo text($_SERVER['REQUEST_METHOD'] == 'POST'
                                            ? field($_POST, 'sender_email') : '');
                                    ?>"
                                />
                                <div class="invalid-feedback" id="sender_email-error">
                                    Please check this field.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="topic">
                                    Topic
                                </label>
                                <select
                                    aria-describedby="topic-error"
                                    class="form-select"
                                    id="topic"
                                    name="topic"
                                >
                                    <option value="books"
                                            <?php if (field($_POST, "topic") == "books")
                                                echo 'selected="selected"'; ?>>
                                        Books
                                    </option>
                                    <option value="membership"
                                            <?php if (field($_POST, "topic") == "membership")
                                                echo 'selected="selected"'; ?>>
                                        Membership
                                    </option>
                                    <option value="feedback"
                                            <?php if (field($_POST, "topic") == "feedback")
                                                echo 'selected="selected"'; ?>>
                                        Feedback
                                    </option>
                                </select>
                                <div class="invalid-feedback" id="topic-error">
                                    Please check this field.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="message">
                                    Message *
                                </label>
                                <textarea
                                    aria-describedby="message-error"
                                    class="form-control"
                                    id="message"
                                    maxlength="2000"
                                    name="message"
                                    required="required"
                                    rows="4"
                                ><?php echo text(field($_POST, "message")); ?></textarea>
                                <div class="invalid-feedback" id="message-error">
                                    Please check this field.
                                </div>
                            </div>
                        </fieldset>
                        <p>
                            <input class="btn btn-danger" type="submit" value="Send Message"/>
                            <input class="btn btn-outline-secondary" type="reset" value="Reset"/>
                        </p>
                    </form>
                    <?php showDetails($details); ?>
                    <p>
                        * Required field. Submitted messages are saved in the database.
                    </p>
                    <p>
                        Email link:
                        <a href="mailto:s152534@student.squ.edu.om">
                            s152534@student.squ.edu.om
                        </a>
                    </p>
                    <p>
                        Email link:
                        <a href="mailto:s152433@student.squ.edu.om">
                            s152433@student.squ.edu.om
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
