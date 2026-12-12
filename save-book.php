<?php
// Both book forms use this code before displaying their page.
$errors = array();
$details = array();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = field($_POST, "book-id");
    $title = field($_POST, "book-title");
    $author = field($_POST, "book-author");
    $category = field($_POST, "book-category");
    $status = field($_POST, "book-status");
    $operation = field($_POST, "operation");
    if ($operation == "") {
        $operation = "add";
    }

    if (!preg_match('/^BK[0-9]{3}$/', $id)) {
        $errors[] = "Book ID must be BK followed by three digits.";
    }
    if ($title == "" || strlen($title) > 120) {
        $errors[] = "Enter a book title of 1 to 120 characters.";
    }
    if ($author == "" || strlen($author) > 80) {
        $errors[] = "Enter an author name of 1 to 80 characters.";
    }
    if (!in_array($category, array("Computing", "Mathematics", "Study skills"))) {
        $errors[] = "Choose a valid category.";
    }
    if (!in_array($status, array("Available", "Borrowed", "Overdue"))) {
        $errors[] = "Choose a valid book status.";
    }
    if (!in_array($operation, array("add", "update"))) {
        $errors[] = "Choose Add or Update.";
    }

    if (count($errors) == 0) {
        $stmt = mysqli_prepare($conn, "SELECT book_id FROM books WHERE book_id = ?");
        mysqli_stmt_bind_param($stmt, "s", $id);
        mysqli_stmt_execute($stmt);
        $exists = mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0;

        if ($operation == "add" && $exists) {
            $errors[] = "This book ID already exists. Use another ID or choose Update.";
        } elseif ($operation == "update" && !$exists) {
            $errors[] = "This book ID was not found. Choose Add to create it.";
        } else {
            // Parameters keep entered values separate from the SQL statement.
            if ($operation == "add") {
                $sql = "INSERT INTO books (title, author, category, status, book_id) VALUES (?, ?, ?, ?, ?)";
            } else {
                $sql = "UPDATE books SET title = ?, author = ?, category = ?, status = ? WHERE book_id = ?";
            }
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sssss", $title, $author, $category, $status, $id);
            if (mysqli_stmt_execute($stmt)) {
                $details = array("Result" => "Book " . $operation . " completed.", "Book ID" => $id,
                    "Title" => $title, "Author" => $author, "Category" => $category, "Status" => $status);
            } else {
                $errors[] = "The book could not be saved. Please check the values and try again.";
            }
        }
    }
}
?>
