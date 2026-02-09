<?php
error_reporting(E_ALL);  // Report all PHP errors
ini_set('display_errors', 1);  // Display errors on screen

session_start();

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
    // Collect and sanitize input data
    if (isset($_SESSION['name']) && isset($_SESSION['email'])) {
        $name = htmlspecialchars($_SESSION['name']);
        $email = htmlspecialchars($_SESSION['email']);
    } else {
     
        echo "Session expired. Please log in again.";
        exit;
    }

    $document_type = htmlspecialchars($_POST['document_type']);

    $details1 = $_POST['details1'] ?? '';
    $details2 = $_POST['details2'] ?? '';
    $details3 = $_POST['details3'] ?? '';
    $details4 = $_POST['details4'] ?? '';
    
    // Concatenate all details, separated by a newline, and remove any empty lines
    $details = trim($details1 . "\n" . $details2 . "\n" . $details3 . "\n" . $details4);
    

  //  $details = htmlspecialchars($_POST['details']);

    // Insert request into the database
    $stmt = $conn->prepare("INSERT INTO document_requests (name, email, document_type, details) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $document_type, $details);

    if ($stmt->execute()) {
        // Create the response message
        $response_message = "Hello $name,\n\n";
        $response_message .= "We have received your request for a $document_type.\n";
        $response_message .= "Details: $details\n\n";
        $response_message .= "We will process your request and get back to you soon.\n\n";
        $response_message .= "Best regards,\n";
        $response_message .= "Barangay Rizal Guagua, Pampanga Office";

        // Send the response via email using PHPMailer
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
            $mail->setFrom('bsit3hgroup4@gmail.com', 'Barangay Rizal Guagua, Pampanga Office');
            $mail->addAddress($email, $name); // Add a recipient

            // Content
            $mail->isHTML(false); // Set email format to plain text
            $mail->Subject = 'Document Request Confirmation';
            $mail->Body    = $response_message;
 $_SESSION['show_feedback_modal'] = true;
        $mail->send();
            echo "<script>
                alert('Request received. A confirmation email has been sent to $email.');
                window.location.href = 'requestpaper.php';
            </script>";

        } catch (Exception $e) {
            header('location:requestpaper.php');
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        echo "There was an error processing your request.";
    }

    $stmt->close();
} else {
    echo "Invalid request method.";
}

$conn->close();
?>