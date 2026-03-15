<?php
require 'config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'tenant') header('Location: login.php');

if ($_POST) {
    $property_id = $_POST['property_id'];
    $tenant_id = $_SESSION['user']['id'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $amount = $conn->query("SELECT price FROM properties WHERE id=$property_id")->fetch_assoc()['price'];

    // Get landlord
    $landlord_id = $conn->query("SELECT landlord_id FROM properties WHERE id=$property_id")->fetch_assoc()['landlord_id'];

    // Create booking
    $stmt = $conn->prepare("INSERT INTO bookings (property_id, tenant_id, landlord_id, check_in, check_out, total_amount) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiissd", $property_id, $tenant_id, $landlord_id, $check_in, $check_out, $amount);
    
    if ($stmt->execute()) {
        $booking_id = $conn->insert_id;
        
        // Create payment
        $trans_id = "TXN" . time();
        $pay_stmt = $conn->prepare("INSERT INTO payments (booking_id, amount, transaction_id, payment_method) VALUES (?, ?, ?, ?)");
        $pay_stmt->bind_param("idss", $booking_id, $amount, $trans_id, $_POST['payment_method']);
        $pay_stmt->execute();

        // Update property status
        $conn->query("UPDATE properties SET status='pending' WHERE id=$property_id");

        echo "<h2 style='text-align:center; color:green; margin:100px;'>BOOKING SUCCESSFUL!</h2>";
        echo "<p style='text-align:center;'>Payment Reference: <strong>$trans_id</strong></p>";
        echo "<p style='text-align:center;'><a href='my_bookings.php' style='color:#6d4c41; font-size:1.5rem;'>View My Bookings →</a></p>";
    }
}
?>