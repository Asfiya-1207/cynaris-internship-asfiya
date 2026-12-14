
<?php
session_start();

// Store a value in the session
$_SESSION["student_name"] = "Student";

// Read the session value
echo "<h1>PHP Sessions</h1>";
echo "<p>Welcome, " .
    htmlspecialchars($_SESSION["student_name"], ENT_QUOTES, "UTF-8") .
    "!</p>";

// Demonstrate a GET superglobal
if (isset($_GET["course"])) {
    echo "<p>Selected course: " .
        htmlspecialchars($_GET["course"], ENT_QUOTES, "UTF-8") .
        "</p>";
} else {
    echo '<p><a href="?course=PHP">View PHP course</a></p>';
}
php_basics(day-1)