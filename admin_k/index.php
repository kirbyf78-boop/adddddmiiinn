<?php
require 'db_connection.php';

// Fetch featured products for the landing page
$featured_cakes = $conn->query("SELECT * FROM products WHERE category = 'Cake' LIMIT 3");
$featured_cupcakes = $conn->query("SELECT * FROM products WHERE category = 'Cupcake' LIMIT 3");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crème Haven | Exquisite Cakes & Cupcakes</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        :root {
            --cream: #f9f3f3;
            --peach: #f2d1c9;
            --orange: #f39c12;
            --terracotta: #c84b2c;
            --text: #5f4b4b;
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background-color: var(--cream);
            color: var(--text);
            scroll-behavior: smooth;
        }

        /* Navigation */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 10%;
            background: white;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .nav-logo img {
            height: 60px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text);
            margin-left: 30px;
            font-weight: 600;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: var(--orange);
        }

        /* Hero Section */
        .hero {
            height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: linear-gradient(rgba(249, 243, 243, 0.8), rgba(249, 243, 243, 0.8)), url('https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&q=80&w=1920');
            background-size: cover;
            background-position: center;
        }

        .hero-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            color: var(--terracotta);
            margin-bottom: 20px;
        }

        .hero-content p {
            font-size: 1.2rem;
            margin-bottom: 30px;
        }

        .btn-order {
            background: var(--terracotta);
            color: white;
            padding: 15px 40px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-order:hover {
            background: var(--orange);
            transform: translateY(-3px);
        }

        /* Menu Section */
        .section {
            padding: 80px 10%;
        }

        .section-title {
            text-align: center;
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: var(--terracotta);
            margin-bottom: 50px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .product-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            transition: 0.3s;
            text-align: center;
            padding-bottom: 20px;
        }

        .product-card:hover {
            transform: translateY(-10px);
        }

        .product-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .product-card h3 {
            margin: 20px 0 10px;
            color: var(--terracotta);
        }

        .product-card .price {
            font-weight: 600;
            color: var(--orange);
            font-size: 1.2rem;
        }

        /* Footer */
        footer {
            background: var(--peach);
            text-align: center;
            padding: 40px;
            margin-top: 50px;
        }

        .admin-link {
            display: block;
            margin-top: 20px;
            font-size: 0.8rem;
            color: var(--text);
            text-decoration: none;
            opacity: 0.6;
        }
    </style>
</head>
<body>

    <nav>
        <div class="nav-logo">
            <img src="logo.png" alt="Crème Haven">
        </div>
        <div class="nav-links">
            <a href="#home">Home</a>
            <a href="#menu">Menu</a>
            <a href="#about">About</a>
            <a href="admin_login.php">Admin Login</a>
        </div>
    </nav>

    <header class="hero" id="home">
        <div class="hero-content">
            <h1>Baked with Love,<br>Served with Joy</h1>
            <p>Experience the finest artisan cakes and cupcakes in town.</p>
            <a href="#menu" class="btn-order">View Our Menu</a>
        </div>
    </header>

    <section class="section" id="menu">
        <h2 class="section-title">Our Signature Creations</h2>
        
        <h3 style="color: var(--terracotta); margin-bottom: 20px;">🎂 Featured Cakes</h3>
        <div class="product-grid">
            <?php while($row = $featured_cakes->fetch_assoc()): ?>
            <div class="product-card">
                <img src="uploads/<?php echo $row['image']; ?>" onerror="this.src='https://via.placeholder.com/300x250?text=Delicious+Cake'">
                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                <p class="price">₱<?php echo number_format($row['price'], 2); ?></p>
            </div>
            <?php endwhile; ?>
        </div>

        <h3 style="color: var(--terracotta); margin: 60px 0 20px;">🧁 Heavenly Cupcakes</h3>
        <div class="product-grid">
            <?php while($row = $featured_cupcakes->fetch_assoc()): ?>
            <div class="product-card">
                <img src="uploads/<?php echo $row['image']; ?>" onerror="this.src='https://via.placeholder.com/300x250?text=Delicious+Cupcake'">
                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                <p class="price">₱<?php echo number_format($row['price'], 2); ?></p>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <footer id="about">
        <img src="logo.png" alt="Crème Haven Logo" style="height: 80px; margin-bottom: 20px;">
        <p>&copy; 2026 Crème Haven Bakery. All rights reserved.</p>
        <p>123 Sweet Street, Dessert City</p>
        <a href="admin_login.php" class="admin-link">Staff Portal Access</a>
    </footer>

</body>
</html>