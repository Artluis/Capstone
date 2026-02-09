<?php
include '../login/conn.php';
session_start();

if(!isset($_SESSION["email"])) {
    header("Location: ../login/login.php");
}

function checkUserRole() {
    if (isset($_SESSION["usertype"])) {
        if ($_SESSION["usertype"] === "admin") {
            // User is an admin, allow access
        } else {
            header("Location: ../login/login.php");
            session_unset();
            exit();
        }
    } else {
        header("Location: ../login/login.php");
        session_unset();
        exit();
    }
}

checkUserRole();

// Database connection
$servername = "34.143.199.190";
$username = "root";
$password = "capstonedb";
$dbname = "it58";

// Include PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'sendemail/Exception.php';
require 'sendemail/PHPMailer.php';
require 'sendemail/SMTP.php';

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);
    $pickup_date = $_POST['pickup_date'];

    // Update the pickup date in the database
    $stmt = $conn->prepare("UPDATE document_requests SET pickup_date = ? WHERE id = ?");
    $stmt->bind_param("si", $pickup_date, $id);

    if ($stmt->execute()) {
        // Fetch the user's email and name to send the confirmation email
        $stmt = $conn->prepare("SELECT name, email FROM document_requests WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->bind_result($name, $email);
        $stmt->fetch();
        $stmt->close();

        // Send the confirmation email
        $mail = new PHPMailer(true);

        try {
            //Server settings
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'bsit3hgroup4@gmail.com'; // SMTP username
            $mail->Password = 'zjsygbplimfmnuua'; // SMTP password
            $mail->SMTPSecure = 'ssl'; // Enable SSL encryption
            $mail->Port = 465; // TCP port to connect to

            //Recipients
            $mail->setFrom('bsit3hgroup4@gmail.com', 'Document Request Team');
            $mail->addAddress($email, $name); // Add a recipient

            // Content
            $mail->isHTML(true); // Set email format to HTML
            $mail->Subject = 'Document Pickup Date Confirmation';

            $date = new DateTime($pickup_date);

// Format the date and time to 12-hour format with AM/PM
$formatted_pickup_date = $date->format('F j, Y, g:i A'); // Example: "October 11, 2024, 12:30 AM"

// Your email body with the formatted pickup date
$mail->Body = "Hello $name,<br><br>Your document request is ready for pickup on $formatted_pickup_date.<br><br>Best regards,<br>Document Request Team";

            $mail->send();
            echo "<script>window.location.href='requestpaperadmin.php'; alert('Pickup date updated successfully! An Email will be sent to $name'); </script>";
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        echo "There was an error updating the pickup date.";
    }

    
} else {
    echo "Invalid request method.";
}

$conn->close();
?>