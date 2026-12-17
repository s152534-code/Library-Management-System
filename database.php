
<?php
// Change these four values if your MySQL settings are different.
$server = "localhost";
$username = "root";
$password = "";
$database = "comp3700_library";

mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect($server, $username, $password, $database);

if (!$conn) {
    http_response_code(500);
    exit("Cannot connect to the database. Check database.php and import the two SQL files first.");
}

mysqli_set_charset($conn, "utf8mb4");

// Read a normal text field and remove spaces from its ends.
function field($data, $name) {
    if (isset($data[$name]) && is_string($data[$name])) {
        return trim($data[$name]);
    }
    return "";
}

// Display submitted text without treating it as HTML code.
function text($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function showErrors($errors) {
    if (count($errors) > 0) {
        echo '<div class="border border-danger rounded bg-white p-3 mb-3" role="alert">';
        echo '<p>Please correct the following:</p><ul class="mb-0">';
        foreach ($errors as $error) {
            echo '<li>' . text($error) . '</li>';
        }
        echo '</ul></div>';
    }
}

// Use the same two-column table for the results of the smaller forms.
function showDetails($details) {
    if (count($details) > 0) {
        echo '<div class="table-responsive mt-3" id="form-result">';
        echo '<table class="table table-bordered bg-white">';
        echo '<caption>Submitted information and result</caption><tbody>';
        foreach ($details as $label => $value) {
            echo '<tr><th scope="row">' . text($label) . '</th>';
            echo '<td class="text-break">' . text($value) . '</td></tr>';
        }
        echo '</tbody></table></div>';
    }
}
?>
