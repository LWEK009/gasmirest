<?php
// Mock Configuration - NO DATABASE
// Instead of connecting to MySQL, we define static arrays.

$GLOBALS['mock_restaurants'] = [
    ['id' => 101, 'organization_name' => 'Chez Lamri', 'latitude' => 26.5085, 'longitude' => 8.4795],
    ['id' => 102, 'organization_name' => 'Pizza Pizza Illizi', 'latitude' => 26.5095, 'longitude' => 8.4805],
    ['id' => 103, 'organization_name' => 'Restaurant Tassili', 'latitude' => 26.5075, 'longitude' => 8.4785],
    ['id' => 104, 'organization_name' => 'El Rodeo Grill', 'latitude' => 26.5105, 'longitude' => 8.4815],
    ['id' => 105, 'organization_name' => 'Cafeteria La Dune', 'latitude' => 26.5065, 'longitude' => 8.4775],
    ['id' => 106, 'organization_name' => 'Restaurant El-Hoggar', 'latitude' => 26.5115, 'longitude' => 8.4825],
    ['id' => 107, 'organization_name' => 'Fast Food Le Sud', 'latitude' => 26.5055, 'longitude' => 8.4765],
    ['id' => 108, 'organization_name' => 'Boulangerie L\'Aube', 'latitude' => 26.5125, 'longitude' => 8.4835],
    ['id' => 109, 'organization_name' => 'Gazi Kebab', 'latitude' => 26.5045, 'longitude' => 8.4755],
    ['id' => 110, 'organization_name' => 'Hotel Tenebéré Kitchen', 'latitude' => 26.5135, 'longitude' => 8.4845]
];

$GLOBALS['mock_items'] = [
    ['id' => 1, 'donor_id' => 107, 'title' => 'Gourmet Salad Bowl', 'quantity' => '5 kg', 'image_path' => 'https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?w=800', 'organization_name' => 'Fast Food Le Sud', 'latitude' => 26.5055, 'longitude' => 8.4765, 'description' => 'A fresh mix of lettuce, cucumbers, tomatoes, and olive oil vinaigrette. Contains: Vegetables, Olive Oil.', 'expiry_date' => '2026-12-31 23:59:59', 'status' => 'available'],
    ['id' => 2, 'donor_id' => 110, 'title' => 'Fresh Semolina Bread', 'quantity' => '20 loaves', 'image_path' => 'https://images.unsplash.com/photo-1575402660143-a634458546de?w=800', 'organization_name' => 'Boulangerie L\'Aube', 'latitude' => 26.5135, 'longitude' => 8.4845, 'description' => 'Warm traditional bread baked this morning. Contains: Semolina, Yeast, Water.', 'expiry_date' => '2026-12-31 23:59:59', 'status' => 'available'],
    ['id' => 3, 'donor_id' => 102, 'title' => 'Pizza Slices', 'quantity' => '3 Boxes', 'image_path' => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=800', 'organization_name' => 'Pizza Pizza Illizi', 'latitude' => 26.5095, 'longitude' => 8.4805, 'description' => 'Leftover gourmet pizza slices with cheese and olives. Contains: Dairy, Wheat, Olives.', 'expiry_date' => '2026-12-31 23:59:59', 'status' => 'available'],
    ['id' => 4, 'donor_id' => 101, 'title' => 'Assorted Traditional Sweets', 'quantity' => '2 boxes', 'image_path' => 'https://images.unsplash.com/photo-1587314168485-3236d6710814?w=800', 'organization_name' => 'Chez Lamri', 'latitude' => 26.5085, 'longitude' => 8.4795, 'description' => 'Honey and almond based pastries. Contains: Nuts, Honey, Flour.', 'expiry_date' => '2026-12-31 23:59:59', 'status' => 'available'],
    ['id' => 5, 'donor_id' => 106, 'title' => 'Couscous Platter', 'quantity' => '4 trays', 'image_path' => 'https://images.unsplash.com/photo-1585937421612-70a008356f36?w=800', 'organization_name' => 'Restaurant El-Hoggar', 'latitude' => 26.5115, 'longitude' => 8.4825, 'description' => 'Steamed semolina with root vegetables. Contains: Wheat, Carrots, Zucchini.', 'expiry_date' => '2026-12-31 23:59:59', 'status' => 'available'],
    ['id' => 6, 'donor_id' => 104, 'title' => 'Grilled Meat Platter', 'quantity' => '8 kg', 'image_path' => 'https://images.unsplash.com/photo-1544025162-d76694265947?w=800', 'organization_name' => 'El Rodeo Grill', 'latitude' => 26.5105, 'longitude' => 8.4815, 'description' => 'Mixed grilled meats and sausages. Contains: Beef, Lamb, Spices.', 'expiry_date' => '2026-12-31 23:59:59', 'status' => 'available'],
    ['id' => 7, 'donor_id' => 105, 'title' => 'Sandwich Platter', 'quantity' => '15 portions', 'image_path' => 'https://images.unsplash.com/photo-1554433607-66b5efe9d304?w=800', 'organization_name' => 'Cafeteria La Dune', 'latitude' => 26.5065, 'longitude' => 8.4775, 'description' => 'Assorted cold cut sandwiches. Contains: Wheat, Cheese, Meat.', 'expiry_date' => '2026-12-31 23:59:59', 'status' => 'available'],
    ['id' => 8, 'donor_id' => 101, 'title' => 'Local Dates', 'quantity' => '10 kg', 'image_path' => 'https://images.unsplash.com/photo-1610832958506-aa56368176cf?w=800', 'organization_name' => 'Chez Lamri', 'latitude' => 26.5085, 'longitude' => 8.4795, 'description' => 'Freshly harvested sweet dates. Contains: Fruit (Dates).', 'expiry_date' => '2026-12-31 23:59:59', 'status' => 'available']
];

// Initialize Session Arrays if not present
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = []; 
    // Add dummy admin
    $_SESSION['users'][] = [
        'id' => 1, 
        'email' => 'admin@admin.com', 
        'password' => password_hash('admin', PASSWORD_DEFAULT),
        'role' => 'admin',
        'full_name' => 'Admin User',
        'organization_name' => 'FoodShare HQ'
    ];
}

if (!isset($_SESSION['food_items'])) {
    $_SESSION['food_items'] = $GLOBALS['mock_items'];
}

if (!isset($_SESSION['requests'])) {
    $_SESSION['requests'] = [];
}

if (!isset($_SESSION['messages'])) {
    $_SESSION['messages'] = [];
}
?>
