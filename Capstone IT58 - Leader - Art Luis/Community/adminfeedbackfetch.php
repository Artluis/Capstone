<?php
$host = "34.143.199.190";
$username = "root";
$password = "capstonedb";
$dbname = "it58";

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT 
            AVG(information_star) as information_star, 
            AVG(content_star) as content_star, 
            AVG(navigation_star) as navigation_star, 
            AVG(userinterface_star) as userinterface_star, 
            AVG(overallsatisfaction_star) as overallsatisfaction_star 
        FROM user_feedback";
$result = $conn->query($sql);

$data = array();
if ($result->num_rows > 0) {
    $data = $result->fetch_assoc();
}

$conn->close();

echo json_encode($data);
?>