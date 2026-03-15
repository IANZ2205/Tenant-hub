<?php require 'config.php'; 
if (!isset($_SESSION['user'])) header('Location: login.php');
if (!isset($_GET['id'])) header('Location: properties.php');
$prop_id = $_GET['id'];

$stmt = $conn->prepare("SELECT p.*, u.name as landlord_name, u.phone as landlord_phone 
                        FROM properties p 
                        JOIN users u ON p.landlord_id = u.id 
                        WHERE p.id = ?");
$stmt->bind_param("i", $prop_id);
$stmt->execute();
$prop = $stmt->get_result()->fetch_assoc();

if (!$prop) header('Location: properties.php');

// Get images
$images = $conn->query("SELECT * FROM property_images WHERE property_id = $prop_id ORDER BY is_main DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($prop['title']) ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        .detail-container { max-width: 1100px; margin: 40px auto; background: white; border-radius: 25px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.2); }
        .gallery { display: flex; overflow-x: auto; padding: 20px; gap: 15px; }
        .gallery img { height: 300px; border-radius: 15px; object-fit: cover; flex-shrink: 0; border: 4px solid #d8c3a5; }
        .main-img { width: 100%; height: 500px; object-fit: cover; }
        .info { padding: 40px; }
        .price-big { font-size: 3rem; color: #6d4c41; font-weight: bold; }
        .book-btn { background: #6d4c41; color: white; padding: 20px 50px; font-size: 1.5rem; border-radius: 50px; border: none; cursor: pointer; }
        .book-btn:hover { background: #8d6e63; transform: scale(1.05); }
    </style>
</head>
<body>
<div class="header">
    <h1>Property Details</h1>
    <a href="properties.php">Back to Properties</a>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<div class="detail-container">
    <img src="<?= $images->fetch_assoc()['image_path'] ?? 'images/placeholder.jpg' ?>" class="main-img">
    
    <div class="gallery">
        <?php
        $images->data_seek(0);
        while ($img = $images->fetch_assoc()) {
            echo "<img src='{$img['image_path']}' onclick='this.src=this.src'>";
        }
        ?>
    </div>

    <div class="info">
        <h1><?= htmlspecialchars($prop['title']) ?></h1>
        <p class="price-big">UGX <?= number_format($prop['price']) ?> / month</p>
        
        <p><strong>Location:</strong> <?= htmlspecialchars($prop['location']) ?></p>
        <p><strong>Bedrooms:</strong> <?= $prop['bedrooms'] ?> | <strong>Bathrooms:</strong> <?= $prop['bathrooms'] ?> | <strong>Size:</strong> <?= $prop['size_sqft'] ?> sqft</p>
        <p><strong>Description:</strong><br><?= nl2br(htmlspecialchars($prop['description'])) ?></p>
        
        <hr style="margin:30px 0;">
        <h3>Landlord Contact</h3>
        <p><strong>Name:</strong> <?= htmlspecialchars($prop['landlord_name']) ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($prop['landlord_phone']) ?></p>
        <a href="chat.php" style="color:#6d4c41; font-weight:bold;">Message Landlord →</a>

        <?php if ($_SESSION['user']['role'] == 'tenant'): ?>
        <div style="text-align:center; margin:40px 0;">
            <button class="book-btn" onclick="document.getElementById('bookForm').style.display='block'">BOOK NOW</button>
        </div>

        <div id="bookForm" style="display:none; background:#f9f0e8; padding:30px; border-radius:20px;">
            <h3>Complete Your Booking</h3>
            <form method="POST" action="book_property.php">
                <input type="hidden" name="property_id" value="<?= $prop_id ?>">
                <label>Check-in Date</label>
                <input type="date" name="check_in" required min="<?= date('Y-m-d') ?>">
                <label>Check-out Date</label>
                <input type="date" name="check_out" required>
                <label>Payment Method</label>
                <select name="payment_method" required>
                    <option value="mobile_money">MTN Mobile Money</option>
                    <option value="card">Visa/Mastercard</option>
                </select>
                <button type="submit" style="background:#6d4c41; color:white; padding:15px 40px; margin-top:20px; border:none; border-radius:50px; font-size:1.2rem;">
                    Pay UGX <?= number_format($prop['price']) ?> & Book
                </button>
            </form>
        </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>