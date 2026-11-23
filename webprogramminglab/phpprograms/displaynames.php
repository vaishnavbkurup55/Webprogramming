<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Array Sorting in PHP</title>
</head>
<body>

<?php
// 1. Store student names in an array
$students = array("Rahul", "Anjali", "Kiran", "Meera", "Arjun");

// 2. Display the original array using print_r
echo "<h3>Original Student Array:</h3>";
echo "<pre>";
print_r($students);
echo "</pre>";

// 3. Sort in ascending order while maintaining index association (asort)
asort($students);
echo "<h3>Sorted in Ascending Order (asort):</h3>";
echo "<pre>";
print_r($students);
echo "</pre>";

// 4. Sort in descending order while maintaining index association (arsort)
arsort($students);
echo "<h3>Sorted in Descending Order (arsort):</h3>";
echo "<pre>";
print_r($students);
echo "</pre>";
?>

</body>
</html>
