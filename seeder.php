<?php
require_once 'config.php';

echo "Starting Migration & Seeding...\n";

try {
    // 1. Apply Schema Changes (Quick & Dirty Migration)
    // Add columns if they don't exist
    try {
        $pdo->exec("ALTER TABLE users ADD COLUMN latitude DECIMAL(10, 8)");
        echo "Added latitude column.\n";
    } catch (Exception $e) { /* Ignore if exists */ }
    
    try {
        $pdo->exec("ALTER TABLE users ADD COLUMN longitude DECIMAL(11, 8)");
        echo "Added longitude column.\n";
    } catch (Exception $e) { /* Ignore if exists */ }

    // Create Messages table
    $pdo->exec("CREATE TABLE IF NOT EXISTS messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        sender_id INT NOT NULL,
        receiver_id INT NOT NULL,
        message TEXT NOT NULL,
        is_read BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
    )");
    echo "Ensured messages table exists.\n";

    // 2. Seed 10 Restaurants (Donors)
    $restaurants = [
        ['name' => 'The Grand Plaza', 'lat' => 40.7128, 'lng' => -74.0060],
        ['name' => 'Ocean View Bistro', 'lat' => 40.7138, 'lng' => -74.0070],
        ['name' => 'Spicy Curry House', 'lat' => 40.7118, 'lng' => -74.0050],
        ['name' => 'Luigi\'s Trattoria', 'lat' => 40.7148, 'lng' => -74.0080],
        ['name' => 'Burger Kingpin', 'lat' => 40.7108, 'lng' => -74.0040],
        ['name' => 'Sushi Master', 'lat' => 40.7158, 'lng' => -74.0090],
        ['name' => 'Vegan Delight', 'lat' => 40.7098, 'lng' => -74.0030],
        ['name' => 'Steakhouse 99', 'lat' => 40.7168, 'lng' => -74.0100],
        ['name' => 'Taco Fiesta', 'lat' => 40.7088, 'lng' => -74.0020],
        ['name' => 'Morning Bakery', 'lat' => 40.7178, 'lng' => -74.0110]
    ];

    $password = password_hash('password123', PASSWORD_DEFAULT);

    foreach ($restaurants as $i => $rest) {
        $email = "donor" . ($i + 1) . "@example.com";
        
        // Check if exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            echo "Skipping {$rest['name']} (already exists)\n";
            continue;
        }

        // Insert User
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role, organization_name, latitude, longitude) VALUES (?, ?, ?, 'donor', ?, ?, ?)");
        $stmt->execute([$rest['name'], $email, $password, $rest['name'], $rest['lat'], $rest['lng']]);
        $donor_id = $pdo->lastInsertId();

        // Insert Random Food Items (with Real Photos)
        $food_items = [
            ['title' => 'Gourmet Salad Bowl', 'qty' => '5 kg', 'img' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=800'],
            ['title' => 'Fresh Sourdough Bread', 'qty' => '20 loaves', 'img' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=800'],
            ['title' => 'Vegetable Soup Pot', 'qty' => '10 liters', 'img' => 'https://images.unsplash.com/photo-1547592166-23acbe3a624b?w=800'],
            ['title' => 'Assorted Donuts', 'qty' => '2 boxes', 'img' => 'https://images.unsplash.com/photo-1551024601-5629c9719628?w=800'],
            ['title' => 'Chicken Rice Meal', 'qty' => '15 portions', 'img' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=800'],
            ['title' => 'Sushi Platter', 'qty' => '4 trays', 'img' => 'https://images.unsplash.com/photo-1579871494447-9811cf80d66c?w=800'],
            ['title' => 'Pasta Primavera', 'qty' => '8 kg', 'img' => 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?w=800'],
            ['title' => 'Fruit Basket', 'qty' => '10 kg', 'img' => 'https://images.unsplash.com/photo-1610832958506-aa56368176cf?w=800']
        ];
        
        // Pick 2 random items per donor
        $keys = array_rand($food_items, 2);
        
        foreach($keys as $k) {
            $item = $food_items[$k];
            $expiry = date('Y-m-d H:i:s', strtotime('+'.rand(1, 48).' hours'));
            
            $stmt = $pdo->prepare("INSERT INTO food_items (donor_id, title, description, quantity, expiry_date, status, image_path) VALUES (?, ?, ?, ?, ?, 'available', ?)");
            $stmt->execute([$donor_id, $item['title'], 'Freshly cooked surplus food saved from waste.', $item['qty'], $expiry, $item['img']]);
        }

        echo "Created {$rest['name']} with food items.\n";
    }

    echo "Seeding Complete!\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
