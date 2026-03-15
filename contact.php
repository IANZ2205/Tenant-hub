<?php
require 'config.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') $errors[] = 'Please enter your name.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email.';
    if ($message === '') $errors[] = 'Please enter a message.';

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("sss", $name, $email, $message);
        if ($stmt->execute()) {
            $success = 'Thank you! Your message has been sent.';
            $name = $email = $message = '';
        } else {
            $errors[] = 'Failed to send message. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Contact Us - TenantHub</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.263.1/lucide.min.css">
  <style>
    /* ========================================
       CONTACT FORM - INTERNAL CSS
       Color Schema: #6d4c41 (primary), #8d6e63 (secondary)
       Matches Proposal: "User-friendly interface"
       ======================================== */

    :root {
        --primary: #6d4c41;
        --secondary: #8d6e63;
        --background: #f9f0e8;
        --card: #ffffff;
        --muted: #8d6e63;
        --border: #d8c3a5;
        --danger: #e74c3c;
        --success: #27ae60;
        --shadow: rgba(0, 0, 0, 0.08);
        --transition: all 0.3s ease;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: var(--background);
        color: #5d4037;
        line-height: 1.7;
        padding: 20px 0;
    }

    /* Header */
    .header {
        background: var(--primary);
        color: white;
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 16px;
        margin: 0 20px 40px;
        box-shadow: 0 8px 25px rgba(109, 76, 65, 0.15);
    }

    .header h1 {
        font-size: 1.8rem;
        font-weight: 700;
    }

    .top-nav, .auth-links {
        display: flex;
        gap: 12px;
    }

    .nav-btn {
        padding: 12px 24px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
        font-size: 0.95rem;
    }

    .nav-btn.ghost {
        background: transparent;
        color: white;
        border: 2px solid rgba(255,255,255,0.3);
    }

    .nav-btn.ghost:hover {
        background: rgba(255,255,255,0.1);
        border-color: white;
    }

    .nav-btn.primary {
        background: white;
        color: var(--primary);
    }

    .nav-btn.primary:hover {
        background: #f5f5f5;
        transform: translateY(-2px);
    }

    .nav-btn.secondary {
        background: var(--secondary);
        color: white;
    }

    .nav-btn.secondary:hover {
        background: #a1887f;
    }

    /* Hero */
    .hero {
        text-align: center;
        padding: 80px 20px;
        background: linear-gradient(135deg, rgba(109,76,65,0.08), var(--background), rgba(141,110,99,0.08));
        border-radius: 24px;
        margin: 0 20px 40px;
    }

    .hero h1 {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 16px;
        background: linear-gradient(to right, var(--primary), var(--secondary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero p {
        font-size: 1.2rem;
        color: var(--muted);
        max-width: 700px;
        margin: 0 auto;
    }

    /* Container */
    .container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* Contact Grid */
    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        margin-bottom: 60px;
    }

    .contact-info, .contact-form {
        background: var(--card);
        padding: 32px;
        border-radius: 16px;
        border: 1px solid var(--border);
        box-shadow: 0 8px 25px var(--shadow);
    }

    .contact-info h3, .contact-form h3 {
        font-size: 1.5rem;
        color: var(--primary);
        margin-bottom: 24px;
        font-weight: 600;
    }

    .info-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 20px;
        font-size: 1.05rem;
    }

    .info-item i {
        color: var(--primary);
        width: 20px;
        margin-top: 4px;
    }

    .info-item div strong {
        color: #5d4037;
        display: block;
        margin-bottom: 4px;
    }

    /* Form Messages */
    .form-errors, .form-success {
        padding: 12px 16px;
        border-radius: 12px;
        margin-bottom: 20px;
        font-weight: 500;
    }

    .form-errors {
        background: #ffebee;
        color: var(--danger);
        border: 1px solid #ffcdd2;
    }

    .form-success {
        background: #e8f5e8;
        color: var(--success);
        border: 1px solid #c8e6c9;
    }

    /* Form */
    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #5d4037;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 14px;
        border: 1px solid var(--border);
        border-radius: 12px;
        font-family: inherit;
        font-size: 1rem;
        background: #fdfaf7;
        transition: var(--transition);
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(109, 76, 65, 0.15);
        background: white;
    }

    .form-group textarea {
        min-height: 130px;
        resize: vertical;
    }

    .btn {
        display: inline-block;
        padding: 14px 32px;
        border: none;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1.05rem;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none;
    }

    .btn-primary {
        background: var(--primary);
        color: white;
    }

    .btn-primary:hover {
        background: #5d4037;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(109, 76, 65, 0.25);
    }

    /* Back Button */
    .back-btn {
        display: block;
        width: fit-content;
        margin: 40px auto;
        padding: 14px 36px;
        background: var(--secondary);
        color: white;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        font-size: 1.1rem;
        transition: var(--transition);
        box-shadow: 0 6px 20px rgba(141, 110, 99, 0.25);
    }

    .back-btn:hover {
        background: #a1887f;
        transform: translateY(-3px);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .header {
            flex-direction: column;
            text-align: center;
            gap: 16px;
        }
        .top-nav, .auth-links {
            flex-wrap: wrap;
            justify-content: center;
        }
        .hero h1 { font-size: 2.3rem; }
        .contact-grid { grid-template-columns: 1fr; gap: 30px; }
        .contact-info, .contact-form { padding: 24px; }
    }
  </style>
</head>
<body>

<div class="header">
    <h1>TenantHub</h1>
    <nav class="top-nav">
        <a href="index.php" class="nav-btn ghost">Home</a>
        <a href="about.html" class="nav-btn ghost">About Us</a>
        <a href="gallery.html" class="nav-btn secondary">Gallery</a>
        <a href="contact.php" class="nav-btn primary">Contact Us</a>
    </nav>
    <div class="auth-links">
        <a href="login.php" class="nav-btn ghost">Login</a>
        <a href="register.php" class="nav-btn primary">Sign Up</a>
    </div>
</div>

<section class="hero">
  <h1>Contact Us</h1>
  <p>We'd love to hear from you! Get in touch with our team.</p>
</section>

<div class="container">
  <div class="contact-grid">
    <div class="contact-info">
      <h3>Get in Touch</h3>
      <div class="info-item"><i data-lucide="mail"></i><div><strong>Email</strong><br>support@tenanthub.ug</div></div>
      <div class="info-item"><i data-lucide="phone"></i><div><strong>Phone</strong><br>+256 700 123 456</div></div>
      <div class="info-item"><i data-lucide="map-pin"></i><div><strong>Office</strong><br>Plot 12, Nakasero Road, Kampala</div></div>
      <div class="info-item"><i data-lucide="clock"></i><div><strong>Hours</strong><br>Mon–Fri: 8AM–6PM<br>Sat: 9AM–4PM</div></div>
    </div>

    <div class="contact-form">
      <h3>Send a Message</h3>

      <?php if (!empty($errors)): ?>
        <div class="form-errors">
          <?php foreach ($errors as $e) echo '<div>'.htmlspecialchars($e).'</div>'; ?>
        </div>
      <?php elseif (!empty($success)): ?>
        <div class="form-success"><?php echo htmlspecialchars($success); ?></div>
      <?php endif; ?>

      <form method="post" action="contact.php" novalidate>
        <div class="form-group">
          <label for="name">Your Name</label>
          <input id="name" name="name" type="text" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
        </div>
        <div class="form-group">
          <label for="email">Email Address</label>
          <input id="email" name="email" type="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
        </div>
        <div class="form-group">
          <label for="message">Message</label>
          <textarea id="message" name="message" required><?php echo htmlspecialchars($message ?? ''); ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Send Message</button>
      </form>
    </div>
  </div>

  <a href="index.php" class="back-btn">Back to Home</a>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>
</body>
</html>