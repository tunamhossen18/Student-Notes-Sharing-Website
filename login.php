<?php
session_start();
require_once "db.php";
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $stmt = $conn->prepare(
        "SELECT id, name, password, role FROM users WHERE email = ?"
    );
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["user_role"] = $user["role"];
            header("Location: index.php");
            exit();
        } else {
            $message = "Incorrect email or password.";
        }
    } else {
        $message = "Incorrect email or password.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - StudyShare</title>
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
        .login-container {
            background: #f5eee3;
            width: 100%;
            max-width: 420px;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        .login-container h2 {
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
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-bottom: 18px;
            font-size: 14px;
        }
        input:focus {
            outline: none;
            border-color: #244c40;
        }
        .login-btn {
            width: 100%;
            padding: 12px;
            background: #244c40;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }
        .login-btn:hover {
            background: #18372e;
        }
        .message {
            text-align: center;
            margin-bottom: 15px;
            color: #b42318;
            font-weight: 600;
        }
        .register-link {
            text-align: center;
            margin-top: 20px;
            color: #444;
        }
        .register-link a,
        .back-home a {
            color: #244c40;
            font-weight: bold;
            text-decoration: none;
        }
        .back-home {
            text-align: center;
            margin-top: 15px;
        }
        @media (max-width: 480px) {
            .login-container {
                padding: 25px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Login to StudyShare</h2>
        <p class="subtitle">Welcome Back!</p>
        <?php if ($message != "") { ?>
            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php } ?>
        <form method="POST" action="">
            <label>Email Address</label>
            <input type="email" name="email" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <button type="submit" class="login-btn">
                Login
            </button>
        </form>
        <p class="register-link">
            Don't have an account?
            <a href="register.php">Register</a>
        </p>
        <p class="back-home">
            <a href="index.php">Back to Home</a>
        </p>
    </div>
</body>
</html>