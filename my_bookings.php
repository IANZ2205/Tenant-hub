<?php require 'config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'tenant') header('Location: login.php');
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head><title>My Bookings</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="header">
    <h1>My Bookings</h1>
    <a href="properties.php">Browse More</a>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<div class="container">
    <?php
    $stmt = $conn->prepare("SELECT b.*, p.title, p.price, pay.status as pay_status 
                            FROM bookings b 
                            JOIN properties p ON b.property_id = p.id 
                            LEFT JOIN payments pay ON b.id = pay.booking_id
                            WHERE b.tenant_id = ?");
    $stmt->bind_param("i", $user['id']);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        echo "<p style='text-align:center; font-size:2rem; color:#8d6e63; margin:100px;'>No bookings yet. <a href='properties.php'>Find a home →</a></p>";
    }

    while ($b = $result->fetch_assoc()) {
        $status_color = $b['status'] == 'confirmed' ? '#4CAF50' : ($b['status'] == 'pending' ? '#f39c12' : '#e74c3c');
        echo "
        <div style='background:white; padding:30px; margin:20px; border-radius:20px; box-shadow:0 10px 30px rgba(0,0,0,0.1);'>
            <h3>{$b['title']}</h3>
            <p><strong>Amount:</strong> UGX " . number_format($b['price']) . "</p>
            <p><strong>Dates:</strong> {$b['check_in']} to {$b['check_out']}</p>
            <p><strong>Status:</strong> <span style='color:$status_color; font-weight:bold;'>" . ucfirst($b['status']) . "</span></p>
            <p><strong>Payment:</strong> " . ucfirst($b['pay_status']) . "</p>
        </div>";
    }
    ?>
</div>
</body>
</html>