<?php
$host = "localhost";
$user = "root";
$pass = ""; // Default is empty in XAMPP/WAMP
$dbname = "college_projects";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
