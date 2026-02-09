<?php
session_start();
$host = '34.143.199.190'; 
$dbname = 'it58';   
$username = 'root';       
$password = 'capstonedb';

// Connect to the database
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}

// Check if the request includes the user email
if (isset($_GET['user'])) {
    $user_email = $_GET['user'];
    $admin_email = $_SESSION['email']; // Fetch admin email from session

    // Fetch messages between the admin and the current user
    $stmt = $pdo->prepare("SELECT * FROM messages WHERE (sender_email = :admin_email AND receiver_email = :user_email) OR (sender_email = :user_email AND receiver_email = :admin_email) ORDER BY timestamp ASC");
    $stmt->execute(['admin_email' => $admin_email, 'user_email' => $user_email]);
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Output messages as JSON
    echo json_encode($messages);
}
?>
