
<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "student_notes_db";

$conn = new mysqli(
    $servername,
    $username,
    $password,
    $database
);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");



?>
