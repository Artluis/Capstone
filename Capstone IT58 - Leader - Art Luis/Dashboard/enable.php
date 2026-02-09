<?php
error_reporting(E_ALL);  // Report all PHP errors
ini_set('display_errors', 1);  // Display errors on screen

// Include database connection file
require_once '../login/conn.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
// Use PHPMailer with correct namespace
require 'sendemail/Exception.php';
require 'sendemail/PHPMailer.php';
require 'sendemail/SMTP.php';


// Check if 'enable' parameter is set in the URL
if (isset($_GET['enable'])) {
    // Get the user ID from the URL
    $userId = $_GET['enable'];

    // Prepare the SQL query to update the activestatus to 1 (enabled)
    $sql = "UPDATE users SET activestatus = 1 WHERE id = :id";

    // Prepare the statement
    $stmt = $pdo->prepare($sql);

    // Bind the user ID to the query
    $stmt->bindParam(':id', $userId, PDO::PARAM_INT);

    // Execute the query to update the user
    if ($stmt->execute()) {
        // Fetch the user's email to send the notification
        $sqlEmail = "SELECT email, fname FROM users WHERE id = :id";
        $stmtEmail = $pdo->prepare($sqlEmail);
        $stmtEmail->bindParam(':id', $userId, PDO::PARAM_INT);
        $stmtEmail->execute();
        $user = $stmtEmail->fetch(PDO::FETCH_ASSOC);

        // Check if the user's email was found
        if ($user) {
            $userEmail = $user['email'];
            $userName = $user['fname'];

    
   $mail = new PHPMailer(true);

            try {
                // Set PHPMailer to use SMTP
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'bsit3hgroup4@gmail.com'; // Your Gmail address
                $mail->Password = 'zjsygbplimfmnuua'; // Your Gmail app password
               $mail->SMTPSecure = 'ssl'; 
                $mail->Port = 465;

                // Set the sender and recipient
                $mail->setFrom('bsit3hgroup4@gmail.com', 'Guagua Infosys'); // Sender email and name
                $mail->addAddress($userEmail, $userName); // Recipient email and name

                // Set the email format to HTML
                $mail->isHTML(true);
                $mail->Subject = 'Account Activation Notice!';
                $mail->Body = "Dear $userName,<br><br>Your account has been verified/activated and is now ready to use.<br><br>Best regards,<br>Guagua Infosys";

                // Send the email
                if ($mail->send()) {
                    $previousPage = $_SERVER['HTTP_REFERER'];
        header("Location: $previousPage");
                } else {
                    echo 'Error: Could not send email.';
                }

            } catch (Exception $e) {
                echo "Error: {$mail->ErrorInfo}"; // If email sending fails
            }
        } else {
            echo "Error: User not found.";
        }
    } else {
        echo "Error: Unable to update the user.";
    }
} else {
    echo "Error: Missing 'enable' parameter.";
}
?>
