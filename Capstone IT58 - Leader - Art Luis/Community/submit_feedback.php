<?php
session_start();
$servername = "34.143.199.190";
$username = "root";
$password = "capstonedb";
$dbname = "it58";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $overall_star = (int)$_POST['overallsatisfaction_star'];
    $information_star = (int)$_POST['information_star'];
    $userinterface_star = (int)$_POST['userinterface_star'];
    $navigation_star = (int)$_POST['navigation_star'];
    $content_star = (int)$_POST['content_star'];
    $description = htmlspecialchars($_POST['description']);

    // Prepare the SQL statement
    $stmt = $conn->prepare("INSERT INTO user_feedback (user, email, overallsatisfaction_star, information_star, userinterface_star, navigation_star, content_star, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiiiiis", $name, $email, $overall_star, $information_star, $userinterface_star, $navigation_star, $content_star, $description);

    if ($stmt->execute()) {
        echo "Feedback saved successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
