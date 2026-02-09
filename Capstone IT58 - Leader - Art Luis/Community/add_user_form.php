<?php
session_start();
error_reporting(E_ALL);  // Report all PHP errors
ini_set('display_errors', 1);  // Display errors on screen
// Database connection settings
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

// Function to sanitize input
function sanitize_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Collect and sanitize form data
$fname = sanitize_input($_POST['fname']);
$mname = sanitize_input($_POST['mname']);
$lname = sanitize_input($_POST['lname']);
$email = sanitize_input($_POST['email']);
$mobileno = sanitize_input($_POST['mobileno']);
$Purok = sanitize_input($_POST['Purok']);
$occupation = sanitize_input($_POST['occupation']);
$civilstatus = sanitize_input($_POST['civilstatus']);
$relegion = sanitize_input($_POST['relegion']);
$birthdate = sanitize_input($_POST['birthdate']);
$gender = sanitize_input($_POST['gender']);
$role = sanitize_input($_POST['role']);

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO resident_list (fname, mname, lname, email, mobileno, Purok, occupation, civilstatus, relegion, birthdate, gender, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssssssss", $fname, $mname, $lname, $email, $mobileno, $Purok, $occupation, $civilstatus, $relegion, $birthdate, $gender, $role);

// Execute the statement
if ($stmt->execute()) {
     $_SESSION['message'] = "Record added!";
     header('location:aduser.php');
     exit();
} else {
    echo "Error: " . $stmt->error;
}

// Close statement and connection
$stmt->close();
$conn->close();
?>