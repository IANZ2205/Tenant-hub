<?php
require 'config.php';
if (!isset($_SESSION['user'])) header('Location: login.php');
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="header">
    <h1>TenantHub</h1>
    <div>Welcome, <?= htmlspecialchars($user['name']) ?> (<?= ucfirst($user['role']) ?>)</div>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<div class="container">
    <?php if ($user['role'] == 'tenant'): ?>
        <h2>Available Properties</h2>
        <!-- Show properties + Book button -->
         <a href="properties.php" class="btn" style="font-size:1.5rem; padding:20px 50px;">View Available Properties</a>
    <a href="chat.php" class="btn" style="background:#8d6e63;">Messages</a>
    <a href="my_bookings.php" class="btn" style="background:#8d6e63;">My Bookings</a>
        
    <?php elseif ($user['role'] == 'landlord'): ?>
    <h2 style="color:#6d4c41;">My Landlord Dashboard</h2>
    <div style="text-align:center; margin:40px;">
        <a href="add_property.php" class="btn" style="font-size:1.5rem; padding:20px 40px;">
            Add New Property
        </a>
        <a href="my_properties.php" class="btn" style="background:#8d6e63; margin-top:20px;">
            View My Properties
        </a>
        <a href="chat.php" class="btn" style="background:#8d6e63;">Messages</a>
        
    <?php elseif ($user['role'] == 'admin'): ?>
        <h2>Admin Panel</h2>
            <a href="admin/index.php" class="btn">Dashboard</a>
        <a href="admin/properties.php" class="btn">Manage Properties</a>
    <?php endif; ?>
</div>
</body>
</html>