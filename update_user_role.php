<?php
session_start();

require_once "db.php";

// Check Admin Access
if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["user_role"]) ||
    $_SESSION["user_role"] != "admin"
) {
    header("Location: index.php");
    exit();
}

// Allow POST Only
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: admin.php");
    exit();
}

// Check CSRF Token
if (
    !isset($_POST["csrf_token"]) ||
    !isset($_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
) {
    die("Invalid request.");
}

// Get User Information
$user_id = (int) $_POST["user_id"];
$new_role = $_POST["role"];

// Prevent Self Role Change
if ($user_id == $_SESSION["user_id"]) {
    header("Location: admin.php");
    exit();
}

// Validate Role
if ($new_role != "admin" && $new_role != "user") {
    die("Invalid role.");
}

// Update User Role
$stmt = $conn->prepare(
    "UPDATE users SET role = ? WHERE id = ?"
);

$stmt->bind_param("si", $new_role, $user_id);
$stmt->execute();

$stmt->close();

header("Location: admin.php");
exit();
?>