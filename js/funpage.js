// The gameBooks array is loaded from the database by funpage.php.
var currentBook = 0;
var score = 0;
var answered = false;

// Show the current book and allow the player to choose a shelf.
function showBook() {
    var book = gameBooks[currentBook];
    document.getElementById("game-title").innerText = book.title;
    document.getElementById("game-clue").innerText = book.clue;
    document.getElementById("game-cover").src = "images/" + book.cover;
    document.getElementById("game-cover").alt = book.title;
    document.getElementById("game-progress").innerText =
        "Book " + (currentBook + 1) + " of " + gameBooks.length;
    document.getElementById("game-score").innerText = score + " / " + gameBooks.length;
    document.getElementById("game-feedback").innerText = "";

    answered = false;
    document.getElementById("shelf-computing").disabled = false;
    document.getElementById("shelf-math").disabled = false;
    document.getElementById("shelf-study").disabled = false;
    document.getElementById("next-book").disabled = true;
    document.getElementById("next-book").innerText = "Next book";
    if (currentBook == gameBooks.length - 1) {
        document.getElementById("next-book").innerText = "See result";
    }
}

// Only the first answer for each book counts towards the score.
function checkAnswer(category) {
    if (answered) {
        return;
    }
    answered = true;
    var correct = gameBooks[currentBook].category;
    var message = document.getElementById("game-feedback");
    if (category == correct) {
        score++;
        message.innerText = "Correct! This book belongs in " + correct + ".";
    } else {
        message.innerText = "This book belongs in " + correct + ". Try the next one!";
    }

    document.getElementById("game-score").innerText = score + " / " + gameBooks.length;
    document.getElementById("shelf-computing").disabled = true;
    document.getElementById("shelf-math").disabled = true;
    document.getElementById("shelf-study").disabled = true;
    document.getElementById("next-book").disabled = false;
}

// Move to the next book, or show the final score after the last answer.
function nextBook() {
    if (currentBook < gameBooks.length - 1) {
        currentBook++;
        showBook();
    } else {
        document.getElementById("game-feedback").innerText =
            "Round finished! You scored " + score + " out of " + gameBooks.length + ".";
        document.getElementById("next-book").disabled = true;
    }
}

// Start from the first book with no points.
function startGame() {
    currentBook = 0;
    score = 0;
    showBook();
}

startGame();
