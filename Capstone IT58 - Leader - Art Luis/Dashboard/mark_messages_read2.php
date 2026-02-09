<?php

include '../login/conn.php';
session_start();

// Ensure the resident is logged in
if (!isset($_SESSION['email']) || $_SESSION['usertype'] != 'user') {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

$resident_email = $_SESSION['email'];

// Load existing messages
$messages = json_decode(file_get_contents('messages.json'), true);

// Mark unread messages as read
foreach ($messages['messages'] as &$msg) {
    if ($msg['receiver_email'] === $resident_email && $msg['status'] === 'unread') {
        $msg['status'] = 'read';
    }
}

// Save updated messages
file_put_contents('messages.json', json_encode($messages, JSON_PRETTY_PRINT));

echo json_encode(['status' => 'success']);
?>
