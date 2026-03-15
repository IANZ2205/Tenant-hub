<?php 
require '../config.php';
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Bookings - Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 15px; text-align: left; border-bottom: 2px solid #d8c3a5; }
        th { background: #6d4c41; color: white; }
        tr:hover { background: #f9f0e8; }
        .paid { color: #27ae60; font-weight: bold; }
        .pending { color: #f39c12; font-weight: bold; }
    </style>
</head>
<body>
<div class="header">
    <h1>All Bookings & Payments</h1>
    <a href="index.php" class="logout-btn">Admin Home</a>
    <a href="../logout.php" class="logout-btn">Logout</a>
</div>

<div class="container">
    <h2>Total Revenue: UGX <?= number_format($conn->query("SELECT SUM(amount) FROM payments WHERE status='success'")->fetch_array()[0] ?? 0) ?></h2>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Tenant</th>
            <th>Property</th>
            <th>Amount</th>
            <th>Dates</th>
            <th>Payment Status</th>
            <th>Method</th>
            <th>Booked On</th>
        </tr>
        <?php
        $result = $conn->query("SELECT b.*, p.title, u.name as tenant, pay.amount, pay.status as pay_status, pay.payment_method, pay.transaction_id
                                FROM bookings b
                                JOIN properties p ON b.property_id = p.id
                                JOIN users u ON b.tenant_id = u.id
                                LEFT JOIN payments pay ON b.id = pay.booking_id
                                ORDER BY b.booked_at DESC");
        while ($b = $result->fetch_assoc()) {
            $pay_status = $b['pay_status'] ?? 'pending';
            echo "<tr>
                <td>#{$b['id']}</td>
                <td>" . htmlspecialchars($b['tenant']) . "</td>
                <td>" . htmlspecialchars($b['title']) . "</td>
                <td>UGX " . number_format($b['amount']) . "</td>
                <td>{$b['check_in']} to {$b['check_out']}</td>
                <td class='$pay_status'>" . ucfirst($pay_status) . "</td>
                <td>" . ucfirst($b['payment_method'] ?? 'N/A') . "</td>
                <td>" . date('d M Y', strtotime($b['booked_at'])) . "</td>
            </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>