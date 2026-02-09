<?php
// Assuming the user's ID is stored in the session
$user_id = $_SESSION['id'];

// Database connection details
 $host = '34.143.199.190'; 
$dbname = 'it58';   
$username = 'root';       
$password = 'capstonedb';

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch birth date from database based on user ID stored in session
$sql = "SELECT birthdate FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id); // Bind the user ID to the prepared statement
$stmt->execute();
$stmt->bind_result($birthDate);
$stmt->fetch();

if ($birthDate) {
    // Calculate age
    $birthDateTime = new DateTime($birthDate);
    $currentDateTime = new DateTime();
    $age = $currentDateTime->diff($birthDateTime)->y;

    // Display age
    echo "Age: " . $age;
} else {
    echo "No records found";
}

$stmt->close();
$conn->close();
?>