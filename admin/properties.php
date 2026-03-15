<?php 
require '../config.php';
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Actions
if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    $conn->query("UPDATE properties SET status='available' WHERE id=$id");
    header("Location: properties.php");
}
if (isset($_GET['reject'])) {
    $id = intval($_GET['reject']);
    $conn->query("UPDATE properties SET status='rejected' WHERE id=$id");
    header("Location: properties.php");
}
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Delete images first
    $images = $conn->query("SELECT image_path FROM property_images WHERE property_id=$id");
    while ($img = $images->fetch_assoc()) {
        if (file_exists("../" . $img['image_path'])) {
            unlink("../" . $img['image_path']);
        }
    }
    $conn->query("DELETE FROM property_images WHERE property_id=$id");
    $conn->query("DELETE FROM properties WHERE id=$id");
    header("Location: properties.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Properties - Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .prop-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr)); 
            gap: 30px; 
            padding: 20px;
        }
        .prop-card { 
            background: white; 
            border-radius: 25px; 
            overflow: hidden; 
            box-shadow: 0 20px 50px rgba(93,64,55,0.25); 
            transition: 0.4s;
        }
        .prop-card:hover { 
            transform: translateY(-15px); 
            box-shadow: 0 30px 70px rgba(93,64,55,0.35); 
        }
        .prop-img { 
            width: 100%; 
            height: 280px; 
            object-fit: cover; 
            border-bottom: 5px solid #6d4c41;
        }
        .prop-info { padding: 25px; }
        .prop-title { font-size: 1.5rem; color: #6d4c41; margin-bottom: 10px; }
        .landlord { color: #8d6e63; font-weight: bold; }
        .price { font-size: 1.8rem; color: #27ae60; font-weight: bold; margin: 10px 0; }
        .location { color: #5d4037; }
        .status { 
            display: inline-block; 
            padding: 10px 20px; 
            border-radius: 50px; 
            font-weight: bold; 
            margin: 15px 0;
        }
        .pending { background: #f39c12; color: white; }
        .available { background: #27ae60; color: white; }
        .rejected { background: #95a5a6; color: white; }
        .actions { 
            padding: 20px; 
            text-align: center; 
            background: #f9f0e8; 
            display: flex; 
            gap: 15px; 
            justify-content: center;
        }
        .btn { 
            padding: 12px 28px; 
            border-radius: 50px; 
            text-decoration: none; 
            font-weight: bold; 
            font-size: 1rem;
            transition: 0.3s;
        }
        .approve { background: #27ae60; color: white; }
        .reject { background: #e67e22; color: white; }
        .delete { background: #c0392b; color: white; }
        .btn:hover { transform: scale(1.1); }
    </style>
</head>
<body>
<div class="header">
    <h1>Manage Properties</h1>
    <a href="index.php" class="logout-btn">Admin Home</a>
    <a href="../logout.php" class="logout-btn">Logout</a>
</div>

<div class="container">
    <h2 style="text-align:center; color:#6d4c41; margin:40px 0; font-size:2.5rem;">
        All Property Listings (<?= $conn->query("SELECT COUNT(*) FROM properties")->fetch_array()[0] ?>)
    </h2>
    
    <div class="prop-grid">
        <?php
        $result = $conn->query("SELECT p.*, u.name as landlord, pi.image_path 
                                FROM properties p 
                                JOIN users u ON p.landlord_id = u.id 
                                LEFT JOIN property_images pi ON p.id = pi.property_id AND pi.is_main = 1
                                ORDER BY p.created_at DESC");
        
        if ($result->num_rows == 0) {
            echo "<div style='grid-column:1/-1; text-align:center; padding:100px;'>
                    <h2>No properties listed yet</h2>
                    <p>Waiting for landlords to add their homes</p>
                  </div>";
        }

        while ($p = $result->fetch_assoc()) {
            // Use uploaded image or placeholder
            $image_path = $p['image_path'] ? "../" . $p['image_path'] : "../images/placeholder.jpg";
            $status_class = $p['status'] == 'available' ? 'available' : ($p['status'] == 'rejected' ? 'rejected' : 'pending');
            
            echo "
            <div class='prop-card'>
                <img src='$image_path' alt='Property Image' class='prop-img' onerror=\"this.src='../images/placeholder.jpg'\">
                <div class='prop-info'>
                    <div class='prop-title'>" . htmlspecialchars($p['title']) . "</div>
                    <p class='landlord'>Landlord: " . htmlspecialchars($p['landlord']) . "</p>
                    <p class='price'>UGX " . number_format($p['price']) . " <small>/month</small></p>
                    <p class='location'>Location: " . htmlspecialchars($p['location']) . "</p>
                    <div class='status $status_class'>" . ucfirst($p['status']) . "</div>
                </div>
                <div class='actions'>
                    " . ($p['status'] == 'pending' ? "
                    <a href='?approve={$p['id']}' class='btn approve'>Approve</a>
                    <a href='?reject={$p['id']}' class='btn reject'>Reject</a>
                    " : "") . "
                    <a href='?delete={$p['id']}' class='btn delete' onclick='return confirm(\"Delete this property permanently?\")'>Delete</a>
                </div>
            </div>";
        }
        ?>
    </div>
</div>
</body>
</html>