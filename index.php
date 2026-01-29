<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodShare - Redistribute Surplus Food</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;800&display=swap" rel="stylesheet">
</head>
<body>
    <!-- 1. Top Bar / Navbar -->
    <nav class="container navbar animate-fade-in">
        <a href="index.php" class="logo">FoodShare.</a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="#contact">Contact Us</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" class="btn btn-primary">Dashboard</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline" style="margin-right:0;">Login</a>
                <a href="signup.php" class="btn btn-primary">Sign Up</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- 2. Search Bar & Hero -->
    <header class="container hero animate-fade-in">
        <h1>Find Food Near You</h1>
        <div class="search-bar">
            <input type="text" id="searchInput" class="form-control" placeholder="Search by food name or restaurant..." onkeyup="filterFood()">
            <button class="btn btn-primary">Search</button>
        </div>
    </header>

    <?php
    require_once 'config.php';
    
    // In Mock Mode, config.php defines globals and/or session pre-fills
    // We just read from Session 'food_items' filtered by 'available'
    
    $restaurants = $GLOBALS['mock_restaurants'];
    $items = [];
    
    if (isset($_SESSION['food_items'])) {
        foreach($_SESSION['food_items'] as $f) {
            if ($f['status'] === 'available') {
                $items[] = $f;
            }
        }
    } else {
        $items = $GLOBALS['mock_items'];
    }

    // Pass to JS
    echo '<script> const availableFood = ' . json_encode($items) . '; </script>';
    ?>

    <!-- 3. Horizontal Scroll Restaurants -->
    <section class="container">
        <h3 style="margin-bottom: 15px;">Our Partner Restaurants</h3>
        <div class="scroll-container">
            <?php if (count($restaurants) > 0): ?>
                <?php foreach($restaurants as $rest): ?>
                    <div class="card restaurant-card">
                        <div class="restaurant-avatar">
                            <?php echo strtoupper(substr($rest['organization_name'], 0, 1)); ?>
                        </div>
                        <h4><?php echo htmlspecialchars($rest['organization_name']); ?></h4>
                        <p style="font-size:0.8rem; opacity:0.7;">Verified Partner</p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No restaurants found. Please run the seeder.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- 4. Top Rated Locations (Map) & Food Grid -->
    <section id="explore" class="container" style="padding: 40px 20px;">
        <h3 style="margin-bottom: 20px;">Map View</h3>
        <div id="map" style="height: 400px; width: 100%; border-radius: 12px; margin-bottom: 40px; border: 1px solid var(--border-color);"></div>

        <h3 style="margin-bottom: 20px;">Available Food</h3>
        <div class="food-grid" id="foodGrid">
            <?php if (count($items) > 0): ?>
                <?php foreach ($items as $item): ?>
                    <?php 
                        $img = $item['image_path'] ? htmlspecialchars($item['image_path']) : 'assets/img/default_food.jpg';
                        $org = htmlspecialchars($item['organization_name']);
                        $title = htmlspecialchars($item['title']);
                        
                        if (!$item['image_path']) {
                             $img_html = '<div style="width:100%; height:150px; background:linear-gradient(45deg, var(--primary), var(--secondary)); border-radius:8px; margin-bottom:10px; display:flex; align-items:center; justify-content:center; color:white; font-weight:bold;">Food Share</div>';
                        } else {
                             $img_html = '<img src="'.$img.'" alt="Food" style="width:100%; height:200px; object-fit:cover; border-radius:8px; margin-bottom:10px;">';
                        }
                    ?>
                    <div class="card food-item-card" data-title="<?php echo strtolower($title); ?>" data-org="<?php echo strtolower($org); ?>">
                        <?php echo $img_html; ?>
                        <h4><?php echo $title; ?></h4>
                        <p style="font-size: 0.9rem; color: var(--text-color); opacity: 0.8;">From: <?php echo $org; ?></p>
                        <p style="margin: 5px 0; font-size: 0.85rem; color: var(--text-color); font-style: italic;"><?php echo htmlspecialchars($item['description']); ?></p>
                        <p style="margin: 10px 0; font-weight:bold; color:var(--primary);"><?php echo htmlspecialchars($item['quantity']); ?></p>
                        
                        <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'receiver'): ?>
                            <a href="dashboard.php" class="btn btn-primary" style="width:100%; text-align:center;">Request</a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-outline" style="width:100%; text-align:center;">Login to Request</a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align:center; width:100%;">No active food donations right now.</p>
            <?php endif; ?>
        </div>
    </section>
    
    <!-- 5. Footer -->
    <footer>
        <div class="container" style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 30px;">
            <div>
                <a href="#" class="logo">FoodShare.</a>
                <p style="margin-top:10px; font-size:0.9rem;">Connecting hotels and restaurants with communities to reduce waste and hunger.</p>
            </div>
            <div>
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>
            <div id="contact">
                <h3>Contact Us</h3>
                <ul>
                    <li>Email: support@foodshare.com</li>
                    <li>Phone: +1 234 567 890</li>
                    <li>Address: 123 Green Street, NY</li>
                </ul>
            </div>
        </div>
        <div style="text-align: center; margin-top: 40px; border-top: 1px solid var(--border-color); padding-top: 20px;">
            <p>&copy; <?php echo date('Y'); ?> FoodShare. All rights reserved.</p>
            <button id="theme-toggle" class="btn btn-outline" style="margin-top: 15px; font-size: 0.8rem;">Toggle Dark Mode</button>
        </div>
    </footer>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="assets/js/script.js"></script>
    <script>
        function filterFood() {
            const input = document.getElementById('searchInput').value.toLowerCase();
            const cards = document.querySelectorAll('.food-item-card');
            
            cards.forEach(card => {
                const title = card.getAttribute('data-title');
                const org = card.getAttribute('data-org');
                if (title.includes(input) || org.includes(input)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
    <style>
    .food-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 30px;
    }
    </style>
</body>
</html>
