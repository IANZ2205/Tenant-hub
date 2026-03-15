<?php 
require '../config.php';
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Delete user
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM users WHERE id = $id");
    header('Location: users.php');
}

// Update user
if ($_POST) {
    $id = intval($_POST['id']);
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $role = $_POST['role'];
    
    $stmt = $conn->prepare("UPDATE users SET name=?, email=?, phone=?, role=? WHERE id=?");
    $stmt->bind_param("ssssi", $name, $email, $phone, $role, $id);
    $stmt->execute();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users - Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #d8c3a5; }
        th { background: #6d4c41; color: white; }
        tr:hover { background: #f5e6d3; }
        .btn { padding: 8px 15px; margin: 5px; border-radius: 50px; text-decoration: none; }
        .edit { background: #8d6e63; color: white; }
        .delete { background: #c0392b; color: white; }
    </style>
</head>
<body>
<div class="header">
    <h1>Manage Users</h1>
    <a href="index.php" class="logout-btn">Admin Home</a>
    <a href="../logout.php" class="logout-btn">Logout</a>
</div>

<div class="container">
    <h2>All Users (<?= $conn->query("SELECT COUNT(*) FROM users")->fetch_array()[0] ?>)</h2>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM users ORDER BY id");
        while ($u = $result->fetch_assoc()) {
            echo "<tr>
                <td>{$u['id']}</td>
                <td>" . htmlspecialchars($u['name']) . "</td>
                <td>" . htmlspecialchars($u['email']) . "</td>
                <td>" . htmlspecialchars($u['phone'] ?? 'N/A') . "</td>
                <td>
                    <form method='POST' style='display:inline;'>
                        <input type='hidden' name='id' value='{$u['id']}'>
                        <select name='role' onchange='this.form.submit()'>
                            <option " . ($u['role']=='tenant'?'selected':'') . ">tenant</option>
                            <option " . ($u['role']=='landlord'?'selected':'') . ">landlord</option>
                            <option " . ($u['role']=='admin'?'selected':'') . ">admin</option>
                        </select>
                        <input type='hidden' name='name' value='{$u['name']}'>
                        <input type='hidden' name='email' value='{$u['email']}'>
                        <input type='hidden' name='phone' value='{$u['phone']}'>
                    </form>
                </td>
                <td>
                    <a href='?delete={$u['id']}' class='btn delete' onclick='return confirm(\"Delete {$u['name']}?\")'>Delete</a>
                </td>
            </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>