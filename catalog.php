<?php
require "database.php";
require "Book.php";
require "save-book.php";

$query = field($_GET, "book-query");
$category = field($_GET, "filter-category");
if ($category == "") {
    $category = "All categories";
}

// Search in MySQL. Keep all records in the Book object array below.
$sql = "SELECT book_id FROM books WHERE (book_id LIKE ? OR title LIKE ? OR author LIKE ?) ";
$sql .= "AND (? = 'All categories' OR category = ?) ORDER BY book_id";
$stmt = mysqli_prepare($conn, $sql);
$search = "%" . $query . "%";
mysqli_stmt_bind_param($stmt, "sssss", $search, $search, $search, $category, $category);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$matchingIds = array();
while ($row = mysqli_fetch_assoc($result)) {
    $matchingIds[] = $row["book_id"];
}
$books = readBooks($conn);
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8"/>
        <meta content="width=device-width, initial-scale=1" name="viewport"/>
        <title>
            Book Catalog - Library Management System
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
                            <a aria-current="page" class="nav-link active" href="catalog.php">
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
                        Book Catalog
                    </h1>
                    <p>
                        Search our collection by ID, title or author. You can also add a book to try the
                        catalog.
                    </p>
                    <section class="card mb-4">
                        <div class="card-body">
                            <h2 class="h5">
                                Find a book
                            </h2>
                            <?php showErrors($errors); ?>
                            <form
                                class="row g-3 was-validated"
                                id="book-search"
                                action="catalog.php"
                                method="get"
                            >
                                <div class="col-md-6">
                                    <label class="form-label" for="book-query">
                                        ID, title or author
                                    </label>
                                    <input
                                        aria-describedby="book-query-error"
                                        class="form-control"
                                        id="book-query"
                                        maxlength="120"
                                        name="book-query"
                                        type="text"
                                        value="<?php echo text(field($_GET, 'book-query')); ?>"
                                    />
                                    <div class="invalid-feedback" id="book-query-error">
                                        Please enter id, title or author.
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="filter-category">
                                        Category
                                    </label>
                                    <select class="form-select" id="filter-category" name="filter-category">
                                        <option value="All categories"
                                            <?php if (field($_GET, "filter-category") == "All categories")
                                                echo 'selected="selected"'; ?>>
                                            All categories
                                        </option>
                                        <option value="Computing"
                                            <?php if (field($_GET, "filter-category") == "Computing")
                                                echo 'selected="selected"'; ?>>
                                            Computing
                                        </option>
                                        <option value="Mathematics"
                                            <?php if (field($_GET, "filter-category") == "Mathematics")
                                                echo 'selected="selected"'; ?>>
                                            Mathematics
                                        </option>
                                        <option value="Study skills"
                                            <?php if (field($_GET, "filter-category") == "Study skills")
                                                echo 'selected="selected"'; ?>>
                                            Study skills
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
                                    <a class="btn btn-outline-secondary" href="catalog.php">Reset</a>
                                </div>
                            </form>
                        </div>
                    </section>
                    <p id="book-count" role="status">
                        Showing <?php echo count($matchingIds); ?> books.
                    </p>
                    <div aria-label="Book catalog" class="table-responsive" role="region" tabindex="0">
                        <table
                            aria-label="Book catalog"
                            class="table table-bordered align-middle mb-0"
                            id="book-table"
                        >
                            <?php displayBooks($books, $matchingIds); ?>
                        </table>
                    </div>
                    <section class="card mt-4" id="add-book">
                        <div class="card-body">
                            <h2 class="h5">
                                Add a book
                            </h2>
                            <form
                                class="row g-3 was-validated"
                                id="book-add"
                                action="catalog.php"
                                method="post"
                            >
                                <div class="col-md-6">
                                    <label class="form-label" for="book-id">
                                        Book ID *
                                    </label>
                                    <input
                                        aria-describedby="book-id-help book-id-error"
                                        class="form-control"
                                        id="book-id"
                                        name="book-id"
                                        pattern="BK[0-9]{3}"
                                        placeholder="BK007"
                                        required=""
                                        type="text"
                                        value="<?php
                                            echo text($_SERVER['REQUEST_METHOD'] == 'POST'
                                                ? field($_POST, 'book-id') : '');
                                        ?>"
                                    />
                                    <div class="form-text" id="book-id-help">
                                        Use BK followed by three digits, for example BK007.
                                    </div>
                                    <div class="invalid-feedback" id="book-id-error">
                                        Use BK followed by three digits, for example BK007.
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="book-title">
                                        Book title *
                                    </label>
                                    <input
                                        aria-describedby="book-title-error"
                                        class="form-control"
                                        id="book-title"
                                        maxlength="120"
                                        name="book-title"
                                        pattern=".*\S.*"
                                        required=""
                                        type="text"
                                        value="<?php
                                            echo text($_SERVER['REQUEST_METHOD'] == 'POST'
                                                ? field($_POST, 'book-title') : '');
                                        ?>"
                                    />
                                    <div class="invalid-feedback" id="book-title-error">
                                        Please enter book title.
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="book-author">
                                        Author *
                                    </label>
                                    <input
                                        aria-describedby="book-author-error"
                                        class="form-control"
                                        id="book-author"
                                        maxlength="80"
                                        name="book-author"
                                        pattern=".*\S.*"
                                        required=""
                                        type="text"
                                        value="<?php
                                            echo text($_SERVER['REQUEST_METHOD'] == 'POST'
                                                ? field($_POST, 'book-author') : '');
                                        ?>"
                                    />
                                    <div class="invalid-feedback" id="book-author-error">
                                        Please enter author.
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="book-category">
                                        Category
                                    </label>
                                    <select class="form-select" id="book-category" name="book-category">
                                        <option value="Computing"
                                            <?php if (field($_POST, "book-category") == "Computing")
                                                echo 'selected="selected"'; ?>>
                                            Computing
                                        </option>
                                        <option value="Mathematics"
                                            <?php if (field($_POST, "book-category") == "Mathematics")
                                                echo 'selected="selected"'; ?>>
                                            Mathematics
                                        </option>
                                        <option value="Study skills"
                                            <?php if (field($_POST, "book-category") == "Study skills")
                                                echo 'selected="selected"'; ?>>
                                            Study skills
                                        </option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Please select an option.
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="book-status">
                                        Status
                                    </label>
                                    <select class="form-select" id="book-status" name="book-status">
                                        <option value="Available"
                                            <?php if (field($_POST, "book-status") == "Available")
                                                echo 'selected="selected"'; ?>>
                                            Available
                                        </option>
                                        <option value="Borrowed"
                                            <?php if (field($_POST, "book-status") == "Borrowed")
                                                echo 'selected="selected"'; ?>>
                                            Borrowed
                                        </option>
                                        <option value="Overdue"
                                            <?php if (field($_POST, "book-status") == "Overdue")
                                                echo 'selected="selected"'; ?>>
                                            Overdue
                                        </option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Please select an option.
                                    </div>
                                </div>
                                <div class="col-12 d-flex gap-2">
                                    <button class="btn btn-danger" type="submit">
                                        Add book
                                    </button>
                                    <button class="btn btn-outline-secondary" type="reset">
                                        Reset
                                    </button>
                                </div>
                                <p class="form-status col-12 mb-0" id="book-message" role="status">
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
