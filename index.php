<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apartment Rental - Home</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.263.1/lucide.min.css">
    <style>
        :root {
            --primary: #6d4c41;
            --secondary: #8d6e63;
            --background: #f9f0e8;
            --card: #ffffff;
            --muted: #8d6e63;
            --border: #d8c3a5;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { 
            font-family: 'Poppins', sans-serif; 
            background: var(--background); 
            color: #5d4037; 
            line-height: 1.6;
        }

        /* HEADER */
        .header {
            position: fixed;
            top: 0;
            width: 100%;
            background: var(--primary);
            color: white;
            padding: 18px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .header h1 { font-size: 1.5rem; font-weight: 600; margin: 0; }
        .nav-links { display: flex; align-items: center; gap: 20px; }
        .btn {
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-primary {
            background: var(--secondary);
            color: white;
        }
        .btn-primary:hover { background: #a1887f; transform: translateY(-2px); }
        .btn-outline {
            background: transparent;
            color: white;
            border: 2px solid rgba(255,255,255,0.3);
        }
        .btn-outline:hover { background: rgba(255,255,255,0.15); }

        /* replace/append these styles for a centered, consistent nav */
        .top-nav {
            display: flex;
            gap: 12px;
            margin: 0 auto;
            align-items: center;
            justify-content: center;
        }
        .top-nav .nav-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 14px;
            color: white;
            font-weight: 600;
            text-decoration: none;
            border-radius: 12px;
            transition: transform .18s ease, box-shadow .18s ease, opacity .18s ease, background .18s ease;
            border: 1px solid rgba(255,255,255,0.12);
            background: transparent;
            font-size: 0.95rem;
        }
        .top-nav .nav-btn.primary { background: var(--secondary); color: white; border-color: rgba(255,255,255,0.12); }
        .top-nav .nav-btn.ghost { background: transparent; color: white; border-color: rgba(255,255,255,0.12); }
        .top-nav .nav-btn:hover { transform: translateY(-3px); box-shadow: 0 12px 30px rgba(0,0,0,0.12); opacity:0.98; }

        /* improved auth link styles (Login / Sign Up) */
        .header .auth-links {
            margin-left: auto;
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .header .auth-links .nav-btn {
            padding: 8px 16px;
            border-radius: 999px;
            font-weight: 700;
            letter-spacing: 0.2px;
            box-shadow: none;
            border: 1px solid rgba(255,255,255,0.14);
            background: rgba(255,255,255,0.06);
            color: #fff;
            transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
        }
        .header .auth-links .nav-btn.ghost {
            background: transparent;
            color: rgba(255,255,255,0.95);
            border-color: rgba(255,255,255,0.16);
        }
        .header .auth-links .nav-btn.primary {
            background: #fff;
            color: var(--primary);
            border-color: transparent;
            box-shadow: 0 8px 24px rgba(109,76,65,0.12);
        }
        .header .auth-links .nav-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 36px rgba(13,12,11,0.10);
            background: rgba(255,255,255,0.9);
        }
        .header .auth-links .nav-btn:focus {
            outline: none;
            box-shadow: 0 0 0 4px rgba(141,110,99,0.14);
        }

        /* HERO */
        .hero {
            padding: 140px 20px 100px;
            text-align: center;
            background: linear-gradient(135deg, rgba(109,76,65,0.1) 0%, var(--background) 50%, rgba(141,110,99,0.1) 100%);
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><circle cx="20" cy="20" r="3" fill="%23d8c3a5"/><circle cx="80" cy="80" r="2" fill="%23e0d4c3"/></svg>');
            opacity: 0.3;
        }
        .hero-content { position: relative; max-width: 800px; margin: 0 auto; }
        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero p {
            font-size: 1.25rem;
            color: var(--muted);
            margin-bottom: 32px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        .hero-buttons {
            display: flex;
            flex-direction: column;
            gap: 16px;
            align-items: center;
        }
        @media (min-width: 640px) {
            .hero-buttons { flex-direction: row; justify-content: center; }
            .hero h1 { font-size: 4.5rem; }
        }

        /* FEATURES */
        .features {
            padding: 100px 20px;
            background: white;
        }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }
        .section-title h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 16px;
            color: #5d4037;
        }
        .section-title p {
            font-size: 1.1rem;
            color: var(--muted);
            max-width: 700px;
            margin: 0 auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 32px;
        }
        .feature-card {
            background: var(--card);
            padding: 32px;
            border-radius: 16px;
            border: 1px solid var(--border);
            transition: all 0.3s ease;
            text-align: left;
        }
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border-color: var(--primary);
        }
        .icon-wrapper {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: rgba(109,76,65,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        .icon-wrapper i {
            width: 32px;
            height: 32px;
            color: var(--primary);
        }
        .feature-card h3 {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 12px;
            color: #5d4037;
        }
        .feature-card p {
            color: var(--muted);
            font-size: 0.95rem;
        }

        /* CTA */
        .cta {
            padding: 100px 20px;
            background: rgba(109,76,65,0.05);
            text-align: center;
        }
        .cta h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 16px;
            color: #5d4037;
        }
        .cta p {
            font-size: 1.1rem;
            color: var(--muted);
            margin-bottom: 32px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .hero h1 { font-size: 2.8rem; }
            .hero-buttons { flex-direction: column; }
            .features-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<!-- HEADER -->
<div class="header">
    <h1>TenantHub</h1>

    <nav class="top-nav" role="navigation" aria-label="Main navigation">
        <a href="index.php" class="nav-btn ghost">Home</a>
        <a href="about.html" class="nav-btn ghost">About Us</a>
        <a href="gallery.html" class="nav-btn ghost">Gallery</a>
        <a href="contact.php" class="nav-btn ghost">Contact Us</a>
    </nav>

    <div class="auth-links">
        <?php if (isset($_SESSION['user'])): ?>
            <a href="login.php" class="nav-btn ghost">login</a>
<a href="register.php" class="nav-btn primary">Sign Up</a>
        <?php else: ?>
            <a href="login.php" class="nav-btn ghost">Login</a>
            <a href="register.php" class="nav-btn primary">Sign Up</a>
        <?php endif; ?>
    </div>
</div>

<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <h1>Welcome to TenantHub</h1>
        <p>Your all-in-one solution for seamless rental property management. Find your perfect home or manage your properties with ease.</p>
        <div class="hero-buttons">
            <a href="gallery.html" class="btn btn-primary btn-lg">
                Browse Properties
                <i data-lucide="arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="features">
    <div class="container">
        <div class="section-title">
            <h2>Why Choose Us?</h2>
            <p>Everything you need to manage your rental experience in one powerful platform</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="icon-wrapper">
                    <i data-lucide="home"></i>
                </div>
                <h3>Smart Property Listings</h3>
                <p>Browse and manage properties with advanced search and filtering options</p>
            </div>

            <div class="feature-card">
                <div class="icon-wrapper">
                    <i data-lucide="shield"></i>
                </div>
                <h3>Secure Authentication</h3>
                <p>Protected user accounts with role-based access for tenants and landlords</p>
            </div>

            <div class="feature-card">
                <div class="icon-wrapper">
                    <i data-lucide="dollar-sign"></i>
                </div>
                <h3>Easy Payments</h3>
                <p>Integrated payment processing for rent and deposits</p>
            </div>

            <div class="feature-card">
                <div class="icon-wrapper">
                    <i data-lucide="message-square"></i>
                </div>
                <h3>Built-in Messaging</h3>
                <p>Communicate directly with property owners and tenants</p>
            </div>

            <div class="feature-card">
                <div class="icon-wrapper">
                    <i data-lucide="star"></i>
                </div>
                <h3>Reviews & Ratings</h3>
                <p>Make informed decisions with transparent feedback</p>
            </div>

            <div class="feature-card">
                <div class="icon-wrapper">
                    <i data-lucide="calendar"></i>
                </div>
                <h3>Booking System</h3>
                <p>Schedule viewings and manage bookings effortlessly</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta">
    <div class="container">
        <h2>Ready to Get Started?</h2>
        <p>Join thousands of satisfied users who have simplified their rental experience</p>
        <a href="properties.php" class="btn btn-primary btn-lg">
            Explore Properties Now
        </a>
    </div>
</section>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>
</body>
</html>