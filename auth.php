<?php
session_start();
require_once 'config.php';

// Helper to send JSON response
function sendResponse($success, $message = '', $data = []) {
    header('Content-Type: application/json');
    echo json_encode(['success' => $success, 'message' => $message, 'data' => $data]);
    exit;
}

// REGISTER
if (isset($_POST['action']) && $_POST['action'] === 'register') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    $org_name = trim($_POST['org_name'] ?? '');
    
    // Simulate DB Insert
    $new_user = [
        'id' => count($_SESSION['users']) + 100, // Offset to avoid conflict
        'full_name' => $name,
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'role' => $role,
        'organization_name' => $org_name,
        'latitude' => 40.7128 + (rand(-100, 100) / 10000), // Randomize slightly near NY
        'longitude' => -74.0060 + (rand(-100, 100) / 10000)
    ];
    
    $_SESSION['users'][] = $new_user;
    sendResponse(true, 'Registration successful! Please login.');
}

// LOGIN
if (isset($_POST['action']) && $_POST['action'] === 'login') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $user = null;
    foreach ($_SESSION['users'] as $u) {
        if ($u['email'] === $email) {
            $user = $u;
            break;
        }
    }

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['full_name'];
        sendResponse(true, 'Login successful!', ['role' => $user['role']]);
    } else {
        // Fallback for demo convenience: If user doesn't exist, create it on the fly or just fail
        // Let's fail correcty to force registration
        sendResponse(false, 'Invalid email or password. (For demo: Register first, or use admin@admin.com / admin)');
    }
}

// LOGOUT
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    // Keep data, just unset user session
    unset($_SESSION['user_id']);
    unset($_SESSION['role']);
    unset($_SESSION['name']);
    header('Location: index.php');
    exit;
}
?>
