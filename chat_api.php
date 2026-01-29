<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'send_message') {
    $receiver_id = $_POST['receiver_id'];
    $message = trim($_POST['message']);

    if (empty($message)) {
        echo json_encode(['success' => false, 'message' => 'Message empty']);
        exit;
    }

    $_SESSION['messages'][] = [
        'id' => count($_SESSION['messages']) + 1,
        'sender_id' => $user_id,
        'receiver_id' => $receiver_id,
        'message' => $message,
        'direction' => 'sent', // calculated relative to session later, but we store raw
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    echo json_encode(['success' => true]);

} elseif ($action === 'get_messages') {
    $contact_id = $_GET['contact_id'];
    
    $messages = [];
    foreach($_SESSION['messages'] as $m) {
        if (($m['sender_id'] == $user_id && $m['receiver_id'] == $contact_id) || 
            ($m['sender_id'] == $contact_id && $m['receiver_id'] == $user_id)) {
            
            $m['direction'] = ($m['sender_id'] == $user_id) ? 'sent' : 'received';
            $messages[] = $m;
        }
    }

    echo json_encode(['success' => true, 'messages' => $messages]);
}
?>
