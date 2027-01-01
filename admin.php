<?php
session_start();

require_once "db.php";
// Generate CSRF Token
if (!isset($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Check Admin Access
if (!isset($_SESSION["user_id"]) ||
    !isset($_SESSION["user_role"]) ||
    $_SESSION["user_role"] != "admin") {

    header("Location: index.php");
    exit();
}

// Get All Notes
$notesResult = $conn->query("
    SELECT notes.*, subjects.subject_name, users.name AS uploader_name
    FROM notes
    LEFT JOIN subjects
    ON notes.subject_id = subjects.id
    LEFT JOIN users
    ON notes.uploaded_by = users.id
    ORDER BY notes.id DESC
");

$totalNotes = $notesResult->num_rows;
// Get All Registered Users
$usersResult = $conn->query("
    SELECT id, name, email, role, created_at
    FROM users
    ORDER BY id DESC
");

$totalUsers = $usersResult->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - StudyShare</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #244c40;
            padding: 30px;
        }

        .dashboard {
            background: #f5eee3;
            max-width: 1100px;
            margin: auto;
            padding: 30px;
            border-radius: 12px;
        }

        h2 {
            color: #244c40;
            text-align: center;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 25px;
        }

        .total-box {
            background: #244c40;
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            text-align: center;
        }

        .total-box h3 {
            font-size: 28px;
            margin-top: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #244c40;
            color: white;
        }

        .view-btn {
            background: #244c40;
            color: white;
            padding: 7px 12px;
            text-decoration: none;
            border-radius: 5px;
        }

        .back-home {
            display: inline-block;
            margin-top: 20px;
            color: #244c40;
            font-weight: bold;
            text-decoration: none;
        }

        @media (max-width: 700px) {
            .dashboard {
                overflow-x: auto;
            }

            table {
                min-width: 700px;
            }
        }
    </style>

</head>

<body>

    <div class="dashboard">

        <h2>Admin Dashboard</h2>

        <p class="subtitle">
            Welcome, <?php echo htmlspecialchars($_SESSION["user_name"]); ?>
        </p>

        <div class="total-box">

            <p>Total Uploaded Notes</p>

            <h3><?php echo $totalNotes; ?></h3>

        </div>

        <h3 style="color:#244c40; margin-bottom:15px;">
            All Uploaded Notes
        </h3>

        <table>

            <tr>
                <th>ID</th>
                <th>Note Title</th>
                <th>Subject</th>
                <th>Uploaded By</th>
                <th>Action</th>
            </tr>

            <?php while ($note = $notesResult->fetch_assoc()) { ?>

                <tr>

                    <td><?php echo $note["id"]; ?></td>

                    <td>
                        <?php echo htmlspecialchars($note["title"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($note["subject_name"] ?? "Unknown"); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($note["uploader_name"] ?? "Unknown"); ?>
                    </td>

                    <td>
    <a class="view-btn"
       href="<?php echo htmlspecialchars($note["file_path"]); ?>"
       target="_blank">
        View PDF
    </a>

    <form method="POST"
          action="delete_note.php"
          style="display:inline;"
          onsubmit="return confirm('Are you sure you want to delete this note?');">

        <input type="hidden" name="id"
               value="<?php echo $note["id"]; ?>">

        <input type="hidden" name="csrf_token"
               value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

        <button type="submit"
                style="background:#c0392b; color:white; border:none; padding:7px 12px; border-radius:5px; cursor:pointer;">
            Delete
        </button>

    </form>
</td>

                </tr>

            <?php } ?>

        </table>
<h3 style="color:#244c40; margin-top:35px; margin-bottom:15px;">
    Registered Users
</h3>

<div class="total-box">
    <p>Total Registered Users</p>
    <h3><?php echo $totalUsers; ?></h3>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Registered Date</th>
    </tr>

    <?php while ($user = $usersResult->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $user["id"]; ?></td>

            <td>
                <?php echo htmlspecialchars($user["name"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($user["email"]); ?>
            </td>

            <td>
    <?php if ($user["id"] == $_SESSION["user_id"]) { ?>

        <strong>Admin (You)</strong>

    <?php } else { ?>

        <form method="POST" action="update_user_role.php">

            <input type="hidden" name="user_id"
                   value="<?php echo $user["id"]; ?>">

            <input type="hidden" name="csrf_token"
                   value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

            <select name="role">
                <option value="user"
                    <?php if ($user["role"] == "user") echo "selected"; ?>>
                    User
                </option>

                <option value="admin"
                    <?php if ($user["role"] == "admin") echo "selected"; ?>>
                    Admin
                </option>
            </select>

            <button type="submit"
                    style="background:#244c40; color:white; padding:6px 10px; border:none; border-radius:5px; cursor:pointer;">
                Update
            </button>

        </form>

    <?php } ?>
</td>

            <td>
                <?php echo htmlspecialchars($user["created_at"]); ?>
            </td>
        </tr>
    <?php } ?>
</table>
        <a href="index.php" class="back-home">
            Back to Home
        </a>

    </div>

</body>
</html>