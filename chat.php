<?php
// NO SPACE OR HTML BEFORE THIS LINE!
require 'config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages</title>
    <link rel="stylesheet" href="style.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f9f0e8; height: 100vh; display: flex; flex-direction: column; }
        .header { background: #6d4c41; color: white; padding: 20px; text-align: center; font-size: 1.5rem; position: fixed; top: 0; width: 100%; z-index: 1000; }
        .header a { color: white; text-decoration: none; margin: 0 15px; }
        .logout-btn { background: #8d6e63; padding: 10px 25px; border-radius: 50px; float: right; margin-top: -40px; }
        
        .chat-container { display: flex; flex: 1; margin-top: 70px; height: calc(100vh - 70px); }
        .sidebar { width: 350px; background: #d8c3a5; padding: 20px; overflow-y: auto; }
        .chat-box { flex: 1; display: flex; flex-direction: column; background: white; }
        .chat-header { background: #6d4c41; color: white; padding: 20px; font-size: 1.3rem; }
        .messages { flex: 1; padding: 20px; overflow-y: auto; background: #f9f5f0; }
        .message { max-width: 70%; padding: 12px 18px; border-radius: 20px; margin: 10px 0; clear: both; }
        .sent { background: #6d4c41; color: white; float: right; border-bottom-right-radius: 5px; }
        .received { background: #e0d4c3; float: left; border-bottom-left-radius: 5px; }
        .input-area { padding: 20px; background: #f5e6d3; display: flex; gap: 10px; }
        .input-area input { flex: 1; padding: 15px; border: 2px solid #d8c3a5; border-radius: 30px; font-size: 1rem; }
        .input-area button { background: #6d4c41; color: white; border: none; padding: 15px 35px; border-radius: 30px; cursor: pointer; font-weight: bold; }
        .user-item { padding: 18px; background: white; margin: 12px 0; border-radius: 15px; cursor: pointer; transition: 0.3s; font-weight: 500; }
        .user-item:hover { background: #f0e6d8; transform: translateX(8px); }
        .no-chat { text-align: center; color: #8d6e63; font-size: 1.4rem; margin-top: 100px; }
    </style>
</head>
<body>

<div class="header">
    <strong>Messages</strong>
    <a href="dashboard.php">Back</a>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<div class="chat-container">
    <div class="sidebar">
        <h3>Your Conversations</h3>
        <?php
        $sql = "SELECT DISTINCT u.id, u.name, u.role 
                FROM users u 
                WHERE u.id IN (
                    SELECT landlord_id FROM bookings WHERE tenant_id = ? 
                    UNION 
                    SELECT tenant_id FROM bookings WHERE landlord_id = ?
                )
                AND u.id != ?
                ORDER BY u.name";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iii", $user['id'], $user['id'], $user['id']);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 0) {
            echo "<p style='text-align:center; color:#8d6e63; margin-top:50px;'>
                    No conversations yet.<br><br>
                    <a href='properties.php' style='color:#6d4c41; font-weight:bold;'>Book a property to start chatting!</a>
                  </p>";
        } else {
            while ($u = $result->fetch_assoc()) {
                echo "<div class='user-item' onclick='startChat({$u['id']}, \"".htmlspecialchars($u['name'])."\")'>
                        {$u['name']} <small style='color:#8d6e63;'>(".ucfirst($u['role']).")</small>
                      </div>";
            }
        }
        ?>
    </div>

    <div class="chat-box">
        <div class="chat-header" id="chatWith">Select a person to message</div>
        <div class="messages" id="messages">
            <div class="no-chat">Click a user to start chatting</div>
        </div>
        <div class="input-area">
            <input type="text" id="msgText" placeholder="Type your message..." onkeypress="if(event.key==='Enter') sendMsg()">
            <button onclick="sendMsg()">Send</button>
        </div>
    </div>
</div>

<script>
let chatWith = null;
let chatName = '';

function startChat(id, name) {
    chatWith = id;
    chatName = name;
    document.getElementById('chatWith').innerHTML = 'Chat with ' + name;
    document.getElementById('messages').innerHTML = '<div class="no-chat">Loading...</div>';
    loadMessages();
    setInterval(loadMessages, 2000);
}

function loadMessages() {
    if (!chatWith) return;
    fetch('get_messages.php?with=' + chatWith + '&t=' + Date.now())
        .then(r => r.text())
        .then(data => {
            const msgDiv = document.getElementById('messages');
            msgDiv.innerHTML = data || '<div class="no-chat">No messages yet. Say hi!</div>';
            msgDiv.scrollTop = msgDiv.scrollHeight;
        });
}

function sendMsg() {
    const input = document.getElementById('msgText');
    const msg = input.value.trim();
    if (!msg || !chatWith) return;

    fetch('send_message.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ receiver_id: chatWith, message: msg })
    }).then(() => {
        input.value = '';
        loadMessages();
    });
}
</script>
</body>
</html>