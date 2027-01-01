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

// Allow POST Request Only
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

// Check Note ID
if (!isset($_POST["id"]) || !is_numeric($_POST["id"])) {
    header("Location: admin.php");
    exit();
}

$note_id = (int) $_POST["id"];

// Get PDF File Path
$stmt = $conn->prepare(
    "SELECT file_path FROM notes WHERE id = ?"
);

$stmt->bind_param("i", $note_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 1) {

    $note = $result->fetch_assoc();
    $file_path = $note["file_path"];

    $deleteStmt = $conn->prepare(
        "DELETE FROM notes WHERE id = ?"
    );

    $deleteStmt->bind_param("i", $note_id);

    if ($deleteStmt->execute()) {

        $fullPath = __DIR__ . DIRECTORY_SEPARATOR .
                    str_replace("/", DIRECTORY_SEPARATOR, $file_path);

        if (is_file($fullPath)) {
            unlink($fullPath);
        }
    }

    $deleteStmt->close();
}

$stmt->close();

header("Location: admin.php");
exit();
?>