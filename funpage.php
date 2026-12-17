<?php
require "database.php";
$sql = "SELECT books.title, books.category, game_books.cover, game_books.clue FROM game_books ";
$sql .= "JOIN books ON game_books.book_id = books.book_id ORDER BY game_books.book_id";
$result = mysqli_query($conn, $sql);
$gameBooks = array();
while ($row = mysqli_fetch_assoc($result)) {
    $gameBooks[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8"/>
        <meta content="width=device-width, initial-scale=1" name="viewport"/>
        <title>
            Book Sorting Game - Library Management System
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
                            <a aria-current="page" class="nav-link active" href="funpage.php">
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
                        Put the Book on the Right Shelf
                    </h1>
                    <p>
                        Choose the correct category for each of the six books. You get one point for each
                        correct first answer.
                    </p>
                    <div class="row g-4">
                        <div class="col-lg-8">
                            <section class="card">
                                <div class="card-body text-center">
                                    <p class="text-secondary" id="game-progress">
                                    </p>
                                    <div class="row align-items-center g-3">
                                        <div class="col-sm-4">
                                            <img
                                                alt=""
                                                class="img-fluid rounded"
                                                height="246"
                                                id="game-cover"
                                                width="180"
                                            />
                                        </div>
                                        <div class="col-sm-8">
                                            <h2 class="h4" id="game-title">
                                            </h2>
                                            <p id="game-clue">
                                            </p>
                                            <div class="d-grid gap-2" id="shelf-buttons">
                                                <button
                                                    class="btn btn-outline-danger"
                                                    id="shelf-computing"
                                                    onclick="checkAnswer('Computing')"
                                                    type="button"
                                                >
                                                    Computing
                                                </button>
                                                <button
                                                    class="btn btn-outline-danger"
                                                    id="shelf-math"
                                                    onclick="checkAnswer('Mathematics')"
                                                    type="button"
                                                >
                                                    Mathematics
                                                </button>
                                                <button
                                                    class="btn btn-outline-danger"
                                                    id="shelf-study"
                                                    onclick="checkAnswer('Study skills')"
                                                    type="button"
                                                >
                                                    Study skills
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="mt-3 mb-2" id="game-feedback" role="status">
                                    </p>
                                    <button
                                        class="btn btn-danger"
                                        disabled=""
                                        id="next-book"
                                        onclick="nextBook()"
                                        type="button"
                                    >
                                        Next book
                                    </button>
                                </div>
                            </section>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <h2 class="h5">
                                        Your score
                                    </h2>
                                    <p class="display-5" id="game-score" role="status">
                                        0 / 6
                                    </p>
                                    <p>
                                        Read the short clue before choosing a shelf. Try to get all six
                                        answers right.
                                    </p>
                                    <button
                                        class="btn btn-outline-secondary"
                                        id="restart-game"
                                        onclick="startGame()"
                                        type="button"
                                    >
                                        Start again
                                    </button>
                                    <button
                                        class="btn btn-link link-dark"
                                        data-bs-target="#game-help"
                                        data-bs-toggle="modal"
                                        type="button"
                                    >
                                        How to play
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        aria-hidden="true"
                        aria-labelledby="game-help-title"
                        class="modal fade"
                        id="game-help"
                        tabindex="-1"
                    >
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h2 class="modal-title fs-5" id="game-help-title">
                                        How to play
                                    </h2>
                                    <button
                                        aria-label="Close"
                                        class="btn-close"
                                        data-bs-dismiss="modal"
                                        type="button"
                                    >
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <p>
                                        Match each book to Computing, Mathematics or Study skills. Each
                                        correct first answer earns one point.
                                    </p>
                                    <p>
                                        After you answer, select Next book. Use Start again for a fresh round.
                                    </p>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-danger" data-bs-dismiss="modal" type="button">
                                        Let's play
                                    </button>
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
        <script>
            var gameBooks = <?php echo json_encode($gameBooks,
                JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        </script>
        <script src="js/funpage.js">
        </script>
    </body>
</html>
