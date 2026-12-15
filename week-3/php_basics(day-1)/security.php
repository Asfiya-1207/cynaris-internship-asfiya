
<?php

$userInput = $_GET["name"] ?? "Guest";

// Escape user input before displaying it in HTML
$safeInput = htmlspecialchars(
    $userInput,
    ENT_QUOTES,
    "UTF-8"
);

echo "<h1>Input Security Demo</h1>";
echo "<p>Hello, " . $safeInput . "!</p>";
