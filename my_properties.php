<?php require 'config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'landlord') header('Location: login.php');
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Properties</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="header">
    <h1>My Listed Properties</h1>
    <a href="add_property.php" class="btn" style="float:left; margin:20px;">+ Add New</a>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<div class="container">
    <?php
    $stmt = $conn->prepare("SELECT p.*, pi.image_path FROM properties p 
                            LEFT JOIN property_images pi ON p.id = pi.property_id AND pi.is_main = 1 
                            WHERE p.landlord_id = ?");
    $stmt->bind_param("i", $user['id']);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        echo "<p style='text-align:center; font-size:2rem; color:#8d6e63; margin:100px;'>You haven't listed any properties yet.</p>";
    }

    while ($prop = $result->fetch_assoc()) {
        $img = $prop['image_path'] ?? 'images/placeholder.jpg';
        $status_color = $prop['status'] == 'available' ? '#4CAF50' : '#f39c12';
        echo "
        <div style='background:white; border-radius:20px; overflow:hidden; box-shadow:0 15px 40px rgba(0,0,0,0.1); margin:20px; display:inline-block; width:45%;'>
            <img src='$img' style='width:100%; height:200px; object-fit:cover;'>
            <div style='padding:20px;'>
                <h3>{$prop['title']}</h3>
                <p><strong>Price:</strong> UGX " . number_format($prop['price']) . "/month</p>
                <p><strong>Status:</strong> <span style='color:$status_color; font-weight:bold;'>" . ucfirst($prop['status']) . "</span></p>
                <a href='property_details.php?id={$prop['id']}' class='btn-view'>View Details</a>
            </div>
        </div>";
    }
    ?>
</div>
</body>
</html>