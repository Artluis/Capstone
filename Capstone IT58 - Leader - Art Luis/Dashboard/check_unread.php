<?php
session_start();

$resident_email = $_SESSION['email'];
$messages = json_decode(file_get_contents('messages.json'), true);

// Check for unread messages
$hasUnreadMessages = false;

foreach ($messages['messages'] as $msg) {
    if ($msg['receiver_email'] === $resident_email && $msg['status'] === 'unread') {
        $hasUnreadMessages = true;
        break;
    }
}

echo json_encode(['hasUnreadMessages' => $hasUnreadMessages]);
?>
