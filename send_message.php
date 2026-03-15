<?php
require 'config.php';
session_start();
if (!isset($_SESSION['user'])) exit();

$data = json_decode(file_get_contents('php://input'), true);
$sender = $_SESSION['user']['id'];
$receiver = intval($data['receiver_id'] ?? 0);
$message = trim($data['message'] ?? '');

if ($message && $receiver) {
    $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $sender, $receiver, $message);
    $stmt->execute();
}
?>