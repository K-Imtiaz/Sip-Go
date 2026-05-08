<?php
require 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['register'])) {
        $name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $address = htmlspecialchars($_POST['address']);

        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, address) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $password, $address]);
            $success = "Registration successful! Please log in.";
        } catch (Exception $e) {
            $error = "Registration failed or email already exists.";
        }
    } elseif (isset($_POST['login'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid login credentials.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login / Register | Sip & Go</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function validateRegisterForm() {
            let pwd = document.forms["regForm"]["password"].value;
            if (pwd.length < 6) {
                alert("Password must be at least 6 characters long.");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container" style="max-width: 500px;">
        <?php if(isset($error)) echo "<p style='color:red; font-weight:bold;'>$error</p>"; ?>
        <?php if(isset($success)) echo "<p style='color:green; font-weight:bold;'>$success</p>"; ?>
        
        <h2>Login</h2>
        <form method="POST">
            <div class="form-group">
                <label>Email Address:</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" name="login" class="btn" style="width: 100%;">Login</button>
        </form>

        <hr style="margin: 30px 0;">

        <h2>Create Account</h2>
        <form name="regForm" method="POST" onsubmit="return validateRegisterForm()">
            <div class="form-group">
                <label>Full Name:</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Email Address:</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password (min 6 chars):</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Delivery Address:</label>
                <input type="text" name="address" required>
            </div>
            <button type="submit" name="register" class="btn" style="width: 100%; background-color:#2c3e50;">Register</button>
        </form>
    </div>
</body>
</html>