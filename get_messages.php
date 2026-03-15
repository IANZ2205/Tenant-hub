<?php
// get_messages.php — DO NOT CALL session_start()!
// Session already started in chat.php

require 'config.php';

if (!isset($_SESSION['user'])) exit();

$me = $_SESSION['user']['id'];
$with = intval($_GET['with']);

$stmt = $conn->prepare("SELECT m.*, u.name FROM messages m 
                        JOIN users u ON u.id = IF(m.sender_id = ?, m.receiver_id, m.sender_id)
                        WHERE (m.sender_id = ? AND m.receiver_id = ?) 
                           OR (m.sender_id = ? AND m.receiver_id = ?)
                        ORDER BY sent_at ASC");
$stmt->bind_param("iiiii", $me, $me, $with, $with, $me);
$stmt->execute();
$result = $stmt->get_result();

while ($m = $result->fetch_assoc()) {
    $class = $m['sender_id'] == $me ? 'sent' : 'received';
    $time = date('g:i A', strtotime($m['sent_at']));
    echo "<div class='message $class'>
            " . nl2br(htmlspecialchars($m['message'])) . "
            <br><small style='opacity:0.8; font-size:0.8rem;'>$time</small>
          </div>";
}
?>