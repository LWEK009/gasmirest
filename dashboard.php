<?php
session_start();
require_once 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$user_name = $_SESSION['name'];

// Handle Food Posting (Donor Only)
if ($role === 'donor' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_food') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $quantity = $_POST['quantity'];
    $expiry = $_POST['expiry'];
    
    // File Upload
    $image_path = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $image_path = $targetPath;
        }
    }
    
    // Basic validation
    if($title && $quantity) {
         $new_item = [
             'id' => count($_SESSION['food_items']) + 1,
             'donor_id' => $user_id,
             'title' => $title,
             'description' => $description,
             'quantity' => $quantity,
             'expiry_date' => $expiry,
             'image_path' => $image_path,
             'status' => 'available',
             'created_at' => date('Y-m-d H:i:s'),
             'organization_name' => $user_name // approximate
         ];
         $_SESSION['food_items'][] = $new_item;
         header('Location: dashboard.php?msg=item_added');
         exit;
    }
}

// Handle Food Request (Receiver Only)
if ($role === 'receiver' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'request_food') {
    $food_id = $_POST['food_id'];
    $message = $_POST['message'];
    
    // Find item to get title
    $item_title = "Unknown Item";
    foreach($_SESSION['food_items'] as &$f) {
        if ($f['id'] == $food_id) {
            $f['status'] = 'requested';
            $item_title = $f['title'];
            break;
        }
    }
    
    $_SESSION['requests'][] = [
        'id' => count($_SESSION['requests']) + 1,
        'food_id' => $food_id,
        'receiver_id' => $user_id,
        'status' => 'pending',
        'request_message' => $message,
        'title' => $item_title
    ];

    header('Location: dashboard.php?msg=requested');
    exit;
}

// Fetch Data for Views
$my_items = [];
$available_food = [];
$my_requests = [];

if ($role === 'donor') {
    foreach($_SESSION['food_items'] as $item) {
        if ($item['donor_id'] == $user_id) {
            $my_items[] = $item;
        }
    }
} elseif ($role === 'receiver') {
    // Show available items
    foreach($_SESSION['food_items'] as $item) {
        if ($item['status'] === 'available') {
            // Ensure necessary fields exist (legacy compat)
            if (!isset($item['organization_name'])) {
                 // Try to find donor name from users
                 $donor_name = "Donor";
                 foreach($GLOBALS['mock_restaurants'] as $r) { if($r['id'] == $item['donor_id']) $donor_name = $r['organization_name']; }
                 $item['organization_name'] = $donor_name;
            }
            $available_food[] = $item;
        }
    }
    
    // Show my requests
    foreach($_SESSION['requests'] as $req) {
        if ($req['receiver_id'] == $user_id) {
            $my_requests[] = $req;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FoodShare</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;800&display=swap" rel="stylesheet">
    <style>
        .dashboard-grid {
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 30px;
            margin-top: 30px;
        }
        .sidebar {
            background: var(--card-bg);
            padding: 20px;
            border-radius: 12px;
            height: fit-content;
            border: 1px solid var(--border-color);
        }
        .sidebar ul { list-style: none; }
        .sidebar li { margin-bottom: 10px; }
        .sidebar a {
            display: block;
            padding: 10px;
            color: var(--text-color);
            text-decoration: none;
            border-radius: 6px;
            transition: var(--transition);
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: var(--bg-light);
            color: var(--primary);
        }
        [data-theme="dark"] .sidebar a:hover { background-color: #374151; }
        
        .main-content {
            background: var(--card-bg);
            padding: 30px;
            border-radius: 12px;
            min-height: 500px;
            border: 1px solid var(--border-color);
        }
        
        .food-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .food-item {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 15px;
            background: var(--bg-color);
        }
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .status-available { background-color: #D1FAE5; color: #065F46; } /* Green */
        .status-requested { background-color: #DBEAFE; color: #1E40AF; } /* Blue */
        .status-collected { background-color: #F3F4F6; color: #374151; } /* Gray */
        
        /* Modal for Requesting */
        #requestModal {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: var(--card-bg);
            padding: 30px;
            border-radius: 12px;
            width: 400px;
            max-width: 90%;
        }
    </style>
</head>
<body>
    <nav class="container navbar">
        <a href="index.php" class="logo">FoodShare.</a>
        <div class="nav-links">
            <span>Welcome, <strong><?php echo htmlspecialchars($user_name); ?></strong> (<?php echo ucfirst($role); ?>)</span>
            <a href="auth.php?action=logout" class="btn btn-outline" style="margin-left: 15px; padding: 5px 15px; font-size: 0.9rem;">Logout</a>
        </div>
    </nav>

    <div class="container dashboard-grid animate-fade-in">
        <aside class="sidebar">
            <ul>
                <li><a href="#" class="active">Dashboard</a></li>
                <li><a href="#">Profile</a></li>
                <?php if($role === 'donor'): ?>
                <li><a href="#">My History</a></li>
                <?php endif; ?>
                <?php if($role === 'receiver'): ?>
                <li><a href="#">My Requests</a></li>
                <?php endif; ?>
            </ul>
        </aside>

        <main class="main-content">
            <?php if ($role === 'donor'): ?>
                <!-- DONOR VIEW -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h2>Manage Food Inventory</h2>
                </div>

                <div class="card" style="margin-bottom: 30px;">
                    <h3>Post New Item</h3>
                    <form action="dashboard.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="add_food">
                        <div class="form-group">
                            <label class="form-label">Food Title</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g., 50 Sandwiches" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Photo</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div class="form-group">
                                <label class="form-label">Quantity</label>
                                <input type="text" name="quantity" class="form-control" placeholder="e.g., 10 kg" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Expiry Date/Time</label>
                                <input type="datetime-local" name="expiry" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Post Item</button>
                    </form>
                </div>

                <h3>My Posted Items</h3>
                <div class="food-grid">
                    <?php if (empty($my_items)): ?>
                        <p>No items posted yet.</p>
                    <?php else: ?>
                        <?php foreach($my_items as $item): ?>
                            <div class="food-item">
                                <?php if(isset($item['image_path']) && $item['image_path']): ?>
                                    <img src="<?php echo htmlspecialchars($item['image_path']); ?>" style="width:100%; height:120px; object-fit:cover; border-radius:6px; margin-bottom:10px;">
                                <?php endif; ?>
                                <h4><?php echo htmlspecialchars($item['title']); ?></h4>
                                <p style="font-size: 0.9rem; margin-bottom: 5px; color: var(--text-color); opacity: 0.8;"><?php echo htmlspecialchars($item['quantity']); ?></p>
                                <div style="margin-top: 10px; display: flex; justify-content: space-between; align-items: center;">
                                    <span class="status-badge status-<?php echo $item['status']; ?>"><?php echo ucfirst($item['status']); ?></span>
                                    <small><?php echo date('M d, H:i', strtotime($item['expiry_date'])); ?></small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

            <?php elseif ($role === 'receiver'): ?>
                <!-- RECEIVER VIEW -->
                <h2>Available Food Near You</h2>
                
                <!-- Map Container -->
                <div id="map" style="height: 300px; width: 100%; border-radius: 12px; margin-bottom: 20px;"></div>

                <div class="food-grid">
                    <?php if (empty($available_food)): ?>
                        <p>No food items available at the moment.</p>
                    <?php else: ?>
                        <?php foreach($available_food as $item): ?>
                            <div class="food-item">
                                <?php if(isset($item['image_path']) && $item['image_path']): ?>
                                    <img src="<?php echo htmlspecialchars($item['image_path']); ?>" alt="Food" style="width:100%; height:150px; object-fit:cover; border-radius:8px; margin-bottom:10px;">
                                <?php endif; ?>
                                <h4><?php echo htmlspecialchars($item['title']); ?></h4>
                                <p style="font-size: 0.9rem; color: var(--text-color); opacity: 0.8;">From: <?php echo htmlspecialchars($item['organization_name'] ?? 'Donor'); ?></p>
                                <p style="margin: 10px 0;"><?php echo htmlspecialchars($item['description']); ?></p>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px;">
                                    <span style="font-weight: bold; color: var(--primary);"><?php echo htmlspecialchars($item['quantity']); ?></span>
                                    <div style="display:flex; gap:5px;">
                                        <button onclick="startChat(<?php echo $item['donor_id']; ?>, '<?php echo htmlspecialchars($item['organization_name'] ?? 'Donor'); ?>')" class="btn btn-outline" style="padding: 5px 10px; font-size: 0.8rem;">Chat</button>
                                        <button onclick="openRequestModal(<?php echo $item['id']; ?>, '<?php echo htmlspecialchars($item['title']); ?>')" class="btn btn-primary" style="padding: 5px 15px; font-size: 0.9rem;">Request</button>
                                    </div>
                                </div>
                                <small style="display: block; margin-top: 10px; color: red;">Expires: <?php echo date('M d, H:i', strtotime($item['expiry_date'])); ?></small>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <h3 style="margin-top: 40px;">My Requests</h3>
                 <div class="food-grid">
                    <?php if (empty($my_requests)): ?>
                        <p>You haven't requested anything yet.</p>
                    <?php else: ?>
                        <?php foreach($my_requests as $req): ?>
                            <div class="food-item">
                                <h4><?php echo htmlspecialchars($req['title']); ?></h4>
                                <p>Status: <span class="status-badge status-<?php echo $req['status'] === 'pending' ? 'requested' : $req['status']; ?>"><?php echo ucfirst($req['status']); ?></span></p>
                                <p style="margin-top: 5px;">Msg: "<?php echo htmlspecialchars($req['request_message']); ?>"</p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <!-- Request Modal -->
    <div id="requestModal">
        <div class="modal-content">
            <h3>Request Food: <span id="modalFoodTitle"></span></h3>
            <form action="dashboard.php" method="POST">
                <input type="hidden" name="action" value="request_food">
                <input type="hidden" name="food_id" id="modalFoodId">
                <div class="form-group" style="margin-top: 15px;">
                    <label class="form-label">Message to Donor</label>
                    <textarea name="message" class="form-control" placeholder="I can pick this up at..." required></textarea>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 10px;">
                    <button type="button" class="btn btn-outline" onclick="closeRequestModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Send Request</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Chat Box -->
    <div id="chatBox" style="display:none; position: fixed; bottom: 20px; right: 20px; width: 300px; height: 400px; background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.2); flex-direction: column;">
        <div style="padding: 10px; background: var(--primary); color: white; border-top-left-radius: 12px; border-top-right-radius: 12px; display: flex; justify-content: space-between;">
            <span id="chatTitle">Chat</span>
            <button onclick="closeChat()" style="background:none; border:none; color:white; cursor:pointer;">X</button>
        </div>
        <div id="chatMessages" style="flex: 1; padding: 10px; overflow-y: auto; display: flex; flex-direction: column; gap: 8px;">
            <!-- Messages go here -->
        </div>
        <div style="padding: 10px; border-top: 1px solid var(--border-color); display: flex;">
            <input type="text" id="chatInput" placeholder="Type a message..." style="flex: 1; padding: 5px; border-radius: 4px; border: 1px solid #ccc;">
            <button onclick="sendMessage()" class="btn btn-primary" style="margin-left: 5px; padding: 5px 10px;">Send</button>
        </div>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="assets/js/script.js"></script>
    <script>
        // Pass PHP data to JS
        const availableFood = <?php echo json_encode($available_food ?? []); ?>;
        
        function openRequestModal(id, title) {
            document.getElementById('requestModal').style.display = 'flex';
            document.getElementById('modalFoodId').value = id;
            document.getElementById('modalFoodTitle').innerText = title;
        }
        function closeRequestModal() {
            document.getElementById('requestModal').style.display = 'none';
        }
        window.onclick = function(event) {
            if (event.target == document.getElementById('requestModal')) {
                closeRequestModal();
            }
        }
        
        // Initialize Map if div exists
        if (document.getElementById('map')) {
            const map = L.map('map').setView([26.5080, 8.4790], 13); // Illizi, Algeria
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
            
            if (typeof availableFood !== 'undefined') {
                availableFood.forEach(item => {
                    if (item.latitude && item.longitude) {
                         const marker = L.marker([item.latitude, item.longitude]).addTo(map);
                         marker.bindPopup(`<b>${item.title}</b><br>${item.organization_name}<br>Qty: ${item.quantity}`);
                    }
                });
            }
        }
    </script>
</body>
</html>
