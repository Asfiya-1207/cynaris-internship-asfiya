
<?php

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed. Please submit the registration form.");
}

// Get and validate the name
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");

$errors = [];

if ($name === "") {
    $errors[] = "Full name is required.";
}

if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

// Display validation errors
if (!empty($errors)) {
    echo "<h1>Registration Errors</h1>";
    echo "<ul>";

    foreach ($errors as $error) {
        echo "<li>" . htmlspecialchars($error, ENT_QUOTES, "UTF-8") . "</li>";
    }

    echo "</ul>";
    echo '<a href="index.php">Go back to the form</a>';
    exit;
}

// Safely display submitted data
$safeName = htmlspecialchars($name, ENT_QUOTES, "UTF-8");
$safeEmail = htmlspecialchars($email, ENT_QUOTES, "UTF-8");

echo "<h1>Registration Successful!</h1>";
echo "<p>Welcome, " . $safeName . ".</p>";
echo "<p>Your email: " . $safeEmail . "</p>";
echo '<a href="index.php">Register another student</a>';
