<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Apartment Rental App</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body class="auth-body">
<div class="auth-container">
    <div class="auth-card">
        <h2>Create Your Account</h2>
        <p style="color:#8d6e63; margin-bottom:20px;">Join Uganda's #1 Apartment Rental Platform</p>

        <?php
        if ($_POST) {
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $phone = trim($_POST['phone']);
            $password = $_POST['password'];
            $role = $_POST['role']; // tenant or landlord

            // Basic validation
            if (empty($name) || empty($email) || empty($password)) {
                echo "<p style='color:red'>All fields required!</p>";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo "<p style='color:red'>Invalid email!</p>";
            } elseif (strlen($password) < 6) {
                echo "<p style='color:red'>Password must be 6+ characters!</p>";
            } else {
                // Check if email exists
                $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
                $check->bind_param("s", $email);
                $check->execute();
                if ($check->get_result()->num_rows > 0) {
                    echo "<p style='color:red'>Email already registered!</p>";
                } else {
                    // Insert user
                    $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
                    $stmt->bind_param("sssss", $name, $email, $phone, $password, $role);
                    if ($stmt->execute()) {
                        // Auto login
                        $user_id = $conn->insert_id;
                        $user = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();
                        $_SESSION['user'] = $user;
                        echo "<p style='color:green; font-weight:bold;'>Success! Redirecting...</p>";
                        echo "<script>setTimeout(() => location.href='dashboard.php', 1500);</script>";
                    } else {
                        echo "<p style='color:red'>Registration failed. Try again.</p>";
                    }
                }
            }
        }
        ?>

        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="text" name="phone" placeholder="Phone (e.g. 0771234567)" required>
            <input type="password" name="password" placeholder="Password (6+ chars)" required>

            <div style="margin:20px 0;">
                <label style="color:#5d4037; font-weight:500;">I am a:</label><br>
                <select name="role" required style="width:100%; padding:15px; margin-top:10px; border:2px solid #d8c3a5; border-radius:12px; font-size:1rem;">
                    <option value="">-- Choose Role --</option>
                    <option value="tenant">Tenant (Looking for a place)</option>
                    <option value="landlord">Landlord (I own properties)</option>
                </select>
            </div>

            <button type="submit" style="background:#6d4c41;">Create Account</button>
        </form>

        <p style="margin-top:20px;">
            Already have an account? 
            <a href="login.php" style="color:#8d6e63; font-weight:bold;">Login Here</a>
        </p>
    </div>
</div>
</body>
</html>