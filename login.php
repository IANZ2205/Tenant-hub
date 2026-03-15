<?php require 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Apartment Rental</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">
<div class="header">
    <h1>TenantHub</h1>

    <nav class="top-nav" role="navigation" aria-label="Main navigation">
        <a href="index.php" class="nav-btn ghost">Home</a>
        <a href="about.html" class="nav-btn ghost">About Us</a>
        <a href="gallery.html" class="nav-btn ghost">Gallery</a>
        <a href="contact.php" class="nav-btn ghost">Contact Us</a>
    </nav>

    <div class="auth-links">
        <?php if (isset($_SESSION['user'])): ?>
        <?php else: ?>
            <a href="login.php" class="nav-btn ghost">Login</a>
            <a href="register.php" class="nav-btn primary">Sign Up</a>
        <?php endif; ?>
    </div>
</div>

<div class="auth-container">
    <div class="auth-card">
        <h2> Login to TenantHub</h2>
        <?php
        if ($_POST) {
            $email = $_POST['email'];
            $pass = $_POST['password'];
            $sql = "SELECT * FROM users WHERE email=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            if ($user && $pass === $user['password']) {
                $_SESSION['user'] = $user;
                header('Location: dashboard.php');
            } else {
                echo "<p style='color:red'>Invalid credentials</p>";
            }
        }
        ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p style="margin-top:20px;">
    New user? 
    <a href="register.php" style="color:#8d6e63; font-weight:bold; text-decoration:underline;">Create Account →</a>
</p>
        <p>Don't have account? <a href="register.php" style="color:#8d6e63; font-weight:bold; text-decoration:underline;">Register here</a></p>
        <P> <a href="index.php" style="color:#8d6e63; font-weight:bold;">Back</a></p>
    </div>
</div>
</body>
</html>