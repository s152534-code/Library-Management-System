// A return does not need a new due date.
function changeTransaction() {
    document.getElementById("due_date").required =
        document.getElementById("borrow-choice").checked;
}

function resetLoan() {
    setTimeout(changeTransaction, 0);
    document.getElementById("transaction-error").innerText = "";
    document.getElementById("member_id-error").innerText = "";
    document.getElementById("book_id-error").innerText = "";
    document.getElementById("transaction_date-error").innerText = "";
    document.getElementById("due_date-error").innerText = "";
    document.getElementById("notes-error").innerText = "";
}

// Dates from date inputs use year-month-day, so they can be compared.
function checkLoan() {
    var borrowing = document.getElementById("borrow-choice").checked;
    var returning = document.getElementById("return-choice").checked;
    var member = document.getElementById("member_id").value;
    var book = document.getElementById("book_id").value;
    var date = document.getElementById("transaction_date").value;
    var due = document.getElementById("due_date").value;
    var notes = document.getElementById("notes").value.trim();
    var valid = true;

    document.getElementById("transaction-error").innerText = "";
    document.getElementById("member_id-error").innerText = "";
    document.getElementById("book_id-error").innerText = "";
    document.getElementById("transaction_date-error").innerText = "";
    document.getElementById("due_date-error").innerText = "";
    document.getElementById("notes-error").innerText = "";

    if (!borrowing && !returning) {
        document.getElementById("transaction-error").innerText =
            "Choose Borrow or Return.";
        valid = false;
    }

    if (member.search(/^MB[0-9]{3}$/) == -1) {
        document.getElementById("member_id-error").innerText =
            "Choose a member.";
        valid = false;
    }

    if (book.search(/^BK[0-9]{3}$/) == -1) {
        document.getElementById("book_id-error").innerText =
            "Choose a book.";
        valid = false;
    }

    if (date == "") {
        document.getElementById("transaction_date-error").innerText =
            "Enter a valid transaction date.";
        valid = false;
    }

    if (borrowing && (due == "" || due <= date)) {
        document.getElementById("due_date-error").innerText =
            "Choose a due date after the borrowing date.";
        valid = false;
    }

    if (notes.length > 500) {
        document.getElementById("notes-error").innerText =
            "Keep notes within 500 characters.";
        valid = false;
    }

    return valid;
}
