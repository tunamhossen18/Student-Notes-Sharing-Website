<?php
session_start();
require_once "db.php";
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $subject_id = (int) $_POST["subject_id"];
    $uploaded_by = $_SESSION["user_id"];
    if (isset($_FILES["note_file"]) &&
        $_FILES["note_file"]["error"] == 0) {
        $file = $_FILES["note_file"];
        $fileSize = $file["size"];
        $fileType = mime_content_type($file["tmp_name"]);
        if ($fileType != "application/pdf") {
            $message = "Only PDF files are allowed.";
        } elseif ($fileSize > 5 * 1024 * 1024) {
            $message = "File size must be less than 5 MB.";
        } else {
            $fileName = "note_" . time() . "_" .
                        bin2hex(random_bytes(4)) . ".pdf";
            $filePath = "pdfs/" . $fileName;
            if (move_uploaded_file(
                $file["tmp_name"],
                $filePath
            )) {
                $stmt = $conn->prepare(
                    "INSERT INTO notes
                    (title, description, file_name, file_path, subject_id, uploaded_by)
                    VALUES (?, ?, ?, ?, ?, ?)"
                );
                $stmt->bind_param(
                    "ssssii",
                    $title,
                    $description,
                    $fileName,
                    $filePath,
                    $subject_id,
                    $uploaded_by
                );
                if ($stmt->execute()) {
                    $message = "Notes uploaded successfully!";
                } else {
                    unlink($filePath);
                    $message = "Database error. Please try again.";
                }
                $stmt->close();
            } else {
                $message = "File upload failed.";
            }
        }
    } else {
        $message = "Please select a PDF file.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Notes - StudyShare</title>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    body {
        font-family: Arial, sans-serif;
        background: #244c40;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }
    .upload-container {
        background: #f5eee3;
        width: 100%;
        max-width: 500px;
        padding: 35px;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    }
    .upload-container h2 {
        text-align: center;
        color: #244c40;
        margin-bottom: 10px;
    }
    .subtitle {
        text-align: center;
        color: #666;
        margin-bottom: 25px;
    }
    label {
        display: block;
        margin-bottom: 7px;
        color: #333;
        font-weight: 600;
    }
    input, textarea, select {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        margin-bottom: 18px;
        font-size: 14px;
    }
    textarea {
        resize: vertical;
    }
    .upload-btn {
        width: 100%;
        padding: 12px;
        background: #244c40;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
    }
    .upload-btn:hover {
        background: #18372e;
    }
    .back-home {
        text-align: center;
        margin-top: 20px;
    }
    .back-home a {
        color: #244c40;
        font-weight: bold;
        text-decoration: none;
    }
</style>
</head>
<body>
    <div class="upload-container">
        <h2>Upload Your Notes</h2>
        <p class="subtitle">Share Your Study Materials</p>
        <?php if ($message != "") { ?>
    <p style="text-align:center; color:#244c40; margin-bottom:15px;">
        <?php echo htmlspecialchars($message); ?>
    </p>
<?php } ?>
        <form method="POST" action="" enctype="multipart/form-data">
            <label>Note Title</label>
            <input type="text" name="title" placeholder="Enter note title" required>
            <label>Description</label>
            <textarea name="description" rows="3" placeholder="Enter note description" required></textarea>
            <label>Select Subject</label>
            <select name="subject_id" required>
                <option value="">Choose Subject</option>
                <option value="1">Java</option>
                <option value="2">Data Communication</option>
                <option value="3">Web Development</option>
                <option value="4">Database Management</option>
                <option value="5">Computer Networking</option>
            </select>
            <label>Select PDF File</label>
            <input type="file" name="note_file" accept=".pdf" required>
            <button type="submit" class="upload-btn">
                Upload Notes
            </button>
        </form>
        <p class="back-home">
            <a href="index.php">Back to Home</a>
        </p>
    </div>
</body>
</html>