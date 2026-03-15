<?php
require '../config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Mark as read
if (isset($_GET['read'])) {
    $id = (int)$_GET['read'];
    $stmt = $conn->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    echo "<script>window.location='messages.php';</script>";
}

// Delete message
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    echo "<script>alert('Message deleted!'); window.location='messages.php';</script>";
}

$messages = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact Messages - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #6d4c41; --secondary: #8d6e63; --bg: #f9f0e8; --card: #fff; --danger: #e74c3c; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: 'Poppins', sans-serif; background: var(--bg); color: #5d4037; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; }
        .header { background: var(--primary); color: white; padding: 20px; border-radius: 12px; margin-bottom: 30px; text-align: center; }
        table { width: 100%; border-collapse: collapse; background: var(--card); border-radius: 12px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: var(--primary); color: white; }
        .unread { background: #fff8e1; font-weight: 600; }
        .btn { padding: 8px 16px; border-radius: 50px; text-decoration: none; font-weight: 600; margin: 0 5px; }
        .btn-read { background: var(--secondary); color: white; }
        .btn-delete { background: var(--danger); color: white; }
        .back { display: inline-block; margin: 20px 0; padding: 12px 30px; background: var(--secondary); color: white; border-radius: 50px; text-decoration: none; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Contact Form Messages</h1>
        <p>View and manage all user inquiries</p>
    </div>

    <a href="index.php" class="back">Back to Admin</a>

    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>Date</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while ($m = $messages->fetch_assoc()): ?>
        <tr class="<?= !$m['is_read'] ? 'unread' : '' ?>">
            <td><?= htmlspecialchars($m['name']) ?></td>
            <td><?= htmlspecialchars($m['email']) ?></td>
            <td style="max-width:300px; word-wrap:break-word;"><?= htmlspecialchars($m['message']) ?></td>
            <td><?= date('M j, Y g:i A', strtotime($m['created_at'])) ?></td>
            <td><?= $m['is_read'] ? 'Read' : 'New' ?></td>
            <td>
                <?php if (!$m['is_read']): ?>
                    <a href="?read=<?= $m['id'] ?>" class="btn btn-read">Mark Read</a>
                <?php endif; ?>
                <a href="?delete=<?= $m['id'] ?>" class="btn btn-delete" onclick="return confirm('Delete?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>