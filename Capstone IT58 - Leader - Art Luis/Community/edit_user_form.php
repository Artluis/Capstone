<?php
// Database connection settings
$servername = "34.143.199.190";
$username = "root";
$password = "capstonedb";
$dbname = "it58";

try {
    // Create PDO connection
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    // Set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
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
$id = sanitize_input($_POST['id']); // Ensure this is properly retrieved

try {
    // Prepare and bind
    $stmt = $conn->prepare("UPDATE resident_list SET fname = ?, mname = ?, lname = ?, mobileno = ?, Purok = ?, occupation = ?, civilstatus = ?, relegion = ?, birthdate = ?, gender = ?, role = ? WHERE id = ?");
    if ($stmt->execute([$fname, $mname, $lname, $mobileno, $Purok, $occupation, $civilstatus, $relegion, $birthdate, $gender, $role, $id])) {
        echo "Rows affected: " . $stmt->rowCount();
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit(); // Ensure no further code is executed after the redirect
    } else {
        echo "Update failed.";
    }
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}

// Close the connection
$conn = null;
?>
