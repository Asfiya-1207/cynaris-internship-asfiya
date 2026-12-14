
<?php

// Variables
$studentName = "Student";
$marks = [85, 72, 90, 68, 95];

// Display student name
echo "Student Name: " . $studentName . PHP_EOL;

// Calculate total using a loop
$total = 0;

foreach ($marks as $mark) {
    $total += $mark;
}

echo "Total Marks: " . $total . PHP_EOL;

// Function to calculate average
function calculateAverage(array $marks): float
{
    return array_sum($marks) / count($marks);
}

$average = calculateAverage($marks);

echo "Average: " . number_format($average, 2) . PHP_EOL;

// Conditional statements
if ($average >= 90) {
    $grade = "Excellent";
} elseif ($average >= 75) {
    $grade = "Very Good";
} elseif ($average >= 50) {
    $grade = "Pass";
} else {
    $grade = "Needs Improvement";
}

echo "Result: " . $grade . PHP_EOL;
