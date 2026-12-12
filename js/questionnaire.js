// Check each field before sending the answers to PHP.
function checkQuestionnaire() {
    var name = document.getElementById("reader-name").value.trim();
    var id = document.getElementById("reader-id").value.trim();
    var phone = document.getElementById("reader-phone").value.trim();
    var email = document.getElementById("reader-email").value.trim();
    var frequency = document.getElementById("visit-frequency").value;
    var comments = document.getElementById("reader-comments").value.trim();
    var namePattern = /^[A-Za-z]+(['-][A-Za-z]+)*( +[A-Za-z]+(['-][A-Za-z]+)*)+$/;
    var valid = true;

    document.getElementById("reader-name-error").innerText = "";
    document.getElementById("reader-id-error").innerText = "";
    document.getElementById("reader-phone-error").innerText = "";
    document.getElementById("reader-email-error").innerText = "";
    document.getElementById("visit-frequency-error").innerText = "";
    document.getElementById("rating-error").innerText = "";
    document.getElementById("reader-comments-error").innerText = "";
    document.getElementById("reader-consent-error").innerText = "";

    if (name.length > 80 || name.search(namePattern) == -1) {
        document.getElementById("reader-name-error").innerText =
            "Enter at least two names in English, using at most 80 characters.";
        valid = false;
    }

    if (id.search(/^MB[0-9]{3}$/) == -1) {
        document.getElementById("reader-id-error").innerText =
            "Enter MB followed by three digits, such as MB001.";
        valid = false;
    }

    if (phone.search(/^(\+968[ -]?)?[279][0-9]{7}$/) == -1) {
        document.getElementById("reader-phone-error").innerText =
            "Enter eight digits starting with 2, 7 or 9. You may add +968.";
        valid = false;
    }

    if (email.length > 100 || email.search(/^[^@\s]+@[^@\s]+\.[^@\s]+$/) == -1) {
        document.getElementById("reader-email-error").innerText =
            "Enter a valid email address, using at most 100 characters.";
        valid = false;
    }

    if (frequency != "Every week" && frequency != "Every month" &&
        frequency != "Occasionally") {
        document.getElementById("visit-frequency-error").innerText =
            "Choose how often you visit.";
        valid = false;
    }

    if (!document.getElementById("rating-good").checked &&
        !document.getElementById("rating-average").checked &&
        !document.getElementById("rating-poor").checked) {
        document.getElementById("rating-error").innerText =
            "Choose a rating.";
        valid = false;
    }

    if (comments.length < 20 || comments.length > 500) {
        document.getElementById("reader-comments-error").innerText =
            "Write a comment between 20 and 500 characters.";
        valid = false;
    }

    if (!document.getElementById("reader-consent").checked) {
        document.getElementById("reader-consent-error").innerText =
            "Please tick the checkbox before submitting.";
        valid = false;
    }

    return valid;
}

function resetQuestionnaire() {
    document.getElementById("reader-name-error").innerText = "";
    document.getElementById("reader-id-error").innerText = "";
    document.getElementById("reader-phone-error").innerText = "";
    document.getElementById("reader-email-error").innerText = "";
    document.getElementById("visit-frequency-error").innerText = "";
    document.getElementById("rating-error").innerText = "";
    document.getElementById("reader-comments-error").innerText = "";
    document.getElementById("reader-consent-error").innerText = "";
}
