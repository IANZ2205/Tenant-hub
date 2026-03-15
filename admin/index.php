<?php 
require '../config.php';
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="header">
    <h1>ADMIN PANEL</h1>
    <p>Welcome, <?= htmlspecialchars($user['name']) ?> (Super Admin)</p>
    <a href="../dashboard.php" class="logout-btn">Back to Site</a>
    <a href="../logout.php" class="logout-btn">Logout</a>
</div>

<div class="container">
    <div class="admin-grid">
        <a href="users.php" class="admin-card">
            <h2>Manage Users</h2>
            <p>View, edit, delete all tenants & landlords</p>
        </a>
       <a href="properties.php" class="admin-card">
    <h2>Manage Properties</h2>
    <p>Approve, reject, or delete listings</p>
</a>
<a href="bookings.php" class="admin-card">
    <h2>All Bookings & Payments</h2>
    <p>See revenue and transactions</p>
</a>
<a href="messages.php" class="admin-card">
    <h2>Contact Messages<br> (<?= $conn->query("SELECT COUNT(*) FROM contact_messages WHERE is_read=0")->fetch_row()[0] ?> New)</h2>
    <p>View and manage all user inquiries</p>
</a>
    </div>
</div>
</body>
</html>