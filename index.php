<?php 
session_start();
include 'db.php'; 

// Auto-redirect if already logged in
if (isset($_SESSION['user_id'])) { header("Location: dashboard.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - MindCare</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-body"> <!-- This centers the box -->
    <div class="auth-container">
        <h1 style="color: #4e73df;">MindCare 🌿</h1>
        <h3 style="color: #858796;">Welcome Back!</h3>
        
        <?php
        if (isset($_POST['login'])) {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $sql = "SELECT * FROM users WHERE email='$email'";
            $result = mysqli_query($conn, $sql);
            $user = mysqli_fetch_assoc($result);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header("Location: dashboard.php");
            } else {
                echo "<p style='color:red; background:#ffebeb; padding:10px; border-radius:5px;'>Invalid Email or Password</p>";
            }
        }
        ?>

        <form method="POST">
            <input type="email" name="email" placeholder="Enter Email Address..." required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
        <br>
        <p style="font-size: 14px;">Don't have an account? <a href="register.php" style="color:#4e73df; font-weight:bold;">Create an Account!</a></p>
    </div>
</body>
</html>