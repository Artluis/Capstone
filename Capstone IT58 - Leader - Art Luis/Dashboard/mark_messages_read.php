<?php
// Path to your messages.json file
$jsonFile = 'messages.json';

// Retrieve the email of the user whose messages need to be marked as read
$userEmail = $_POST['user_email'];

// Load existing messages
$data = json_decode(file_get_contents($jsonFile), true);

// Check if data was loaded successfully
if ($data && isset($data['messages'])) {
    // Update the status to 'read' for messages sent by the specified user
    foreach ($data['messages'] as &$msg) {
        if ($msg['sender_email'] === $userEmail && $msg['status'] === 'unread') {
            $msg['status'] = 'read';
        }
    }

    // Save the updated data back to the JSON file
    file_put_contents($jsonFile, json_encode($data));
    
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to load messages"]);
}
?>
