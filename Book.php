<?php
// This record has the same fields as the Book object in Part 3.
class Book {
    private $id;
    private $title;
    private $author;
    private $category;
    private $status;

    public function __construct($id, $title, $author, $category, $status) {
        $this->setId($id);
        $this->setTitle($title);
        $this->setAuthor($author);
        $this->setCategory($category);
        $this->setStatus($status);
    }

    public function matchesSearch($ids) {
        return $ids === null || in_array($this->id, $ids);
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getId() {
        return $this->id;
    }

    public function setTitle($title) {
        $this->title = $title;
    }

    public function getTitle() {
        return $this->title;
    }

    public function setAuthor($author) {
        $this->author = $author;
    }

    public function getAuthor() {
        return $this->author;
    }

    public function setCategory($category) {
        $this->category = $category;
    }

    public function getCategory() {
        return $this->category;
    }

    public function setStatus($status) {
        $this->status = $status;
    }

    public function getStatus() {
        return $this->status;
    }
}

// Read every row and create an array of Book objects.
function readBooks($conn) {
    $result = mysqli_query($conn, "SELECT * FROM books ORDER BY book_id");
    $books = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $books[] = new Book($row["book_id"], $row["title"], $row["author"],
            $row["category"], $row["status"]);
    }
    return $books;
}

// The optional ID list comes from the SQL search on the catalog page.
function displayBooks($books, $matchingIds = null) {
    echo '<thead><tr><th>Category</th><th>ID</th><th>Title</th>';
    echo '<th>Author</th><th>Status</th></tr></thead><tbody>';
    $shown = 0;
    foreach ($books as $book) {
        if ($book->matchesSearch($matchingIds)) {
            echo '<tr><td>' . text($book->getCategory()) . '</td>';
            echo '<td>' . text($book->getId()) . '</td>';
            echo '<td>' . text($book->getTitle()) . '</td>';
            echo '<td>' . text($book->getAuthor()) . '</td>';
            echo '<td>' . text($book->getStatus()) . '</td></tr>';
            $shown++;
        }
    }
    if ($shown == 0) {
        echo '<tr><td colspan="5">No books match your search.</td></tr>';
    }
    echo '</tbody>';
}
?>
