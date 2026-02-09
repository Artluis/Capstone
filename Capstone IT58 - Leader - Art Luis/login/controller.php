<?php
error_reporting(E_ALL);  // Report all PHP errors
ini_set('display_errors', 1);  // Display errors on screen

include 'conn.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();




// When you click verify button:
if (isset($_POST['verify'])) {
    // Sanitize the user input for OTP
    $otp = htmlspecialchars($_POST['otp']);
    
    // Prepare SQL query to retrieve the stored OTP and expiration time
    $sql = "SELECT code, otp_expiry FROM users WHERE code = :otp";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':otp', $otp);
    $stmt->execute();
    
    // Fetch the OTP data
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Check if a result was found
    if ($result) {
        $stored_code = $result['code'];
        $otp_expiry = $result['otp_expiry'];
        
        // Check if the OTP has expired
        if (new DateTime() > new DateTime($otp_expiry)) {
            $_SESSION['message'] = "The OTP has expired. Please request a new one.";
        } else {
            // If OTP is correct and not expired, update the user status
            if ($otp === $stored_code) {
                $updateStmt = $pdo->prepare("UPDATE users SET status = 'Verified', code = 0 WHERE code = :otp");
                $updateStmt->bindParam(':otp', $otp);
                $updateStmt->execute();
                
                if ($updateStmt->rowCount() > 0) {
                    $_SESSION['message'] = "Your email has been verified!";
                    header('location: login.php');
                    exit();
                } else {
                    $_SESSION['message'] = "Failed to verify email. Please try again.";
                }
            } else {
                $_SESSION['message'] = "Invalid verification code!";
            }
        }
    } else {
        $_SESSION['message'] = "No such OTP found. Please request a valid OTP.";
    }
}

if (isset($_POST['resend'])) {
    // Generate new OTP and set expiry time to 3 minutes from now
    $new_otp = rand(111111, 999999);  // Generate new OTP
    $otp_expiry = date('Y-m-d H:i:s', strtotime('+3 minutes'));

    // Send new OTP to the user's email
    // Assume email is already available in session or elsewhere
    $user_email = $_SESSION['email'];  // Example, adjust as necessary

    $sql = "UPDATE users SET code = :new_otp, otp_expiry = :otp_expiry WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':new_otp', $new_otp);
    $stmt->bindParam(':otp_expiry', $otp_expiry);
    $stmt->bindParam(':email', $user_email);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        // Send OTP email
        require 'sendemail/Exception.php';
        require 'sendemail/PHPMailer.php';
        require 'sendemail/SMTP.php';
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'bsit3hgroup4@gmail.com';
            $mail->Password = 'zjsygbplimfmnuua';
            $mail->SMTPSecure = 'ssl';
            $mail->Port = 465;

            $mail->setFrom('bsit3hgroup4@gmail.com');
            $mail->addAddress($user_email);
            $mail->isHTML(true);
            $mail->Subject = 'New OTP Verification Code';
            $mail->Body = "Your new verification code is '$new_otp'. This code will expire in 3 minutes.";

            if ($mail->send()) {
                $_SESSION['message'] = "A new OTP has been sent to your email.";
                header('Location: verifyEmail.php');
                exit();
            } else {
                $_SESSION['message'] = "Failed to send new OTP!";
            }
        } catch (Exception $e) {
            $_SESSION['message'] = "Mailer Error: " . $mail->ErrorInfo;
        }
    } else {
        $_SESSION['message'] = "Failed to resend OTP. Please try again.";
    }
}

//OTP when non-verified users logged in:
if (isset($_POST['sendotp'])){
    $email = htmlspecialchars($_SESSION['email']);
    $code = rand(999999, 111111);

    $stmt = $pdo->prepare("UPDATE users SET code = :code WHERE email = :email");
    $stmt->bindParam(':code', $code);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
            require 'sendemail\Exception.php';
            require 'sendemail\PHPMailer.php';
            require 'sendemail\SMTP.php';
            $mail = new PHPMailer(true);

            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;

            $mail->Username = 'bsit3hgroup4@gmail.com';
            $mail->Password = 'zjsygbplimfmnuua';
            $mail->SMTPSecure = 'ssl';
            $mail->Port = 465;
    
            $mail->setFrom('bsit3hgroup4@gmail.com');

            $mail->addAddress($_SESSION['email']);

            $mail->isHTML(true);

            $mail->Subject = 'Email Verification Code';
            $mail->Body = "our verification code is '$code'";

    

            if ($mail->send()) {
                $message = "We've sent a verification code to your Email <br> $email";
                $_SESSION['message'] = $message;
                header('location: nonvalidemail.php');
                ;
            } else {
                $_SESSION['message'] = 'Failed while sending code!';
            }
    }else {
        $_SESSION['message'] = "Invalid verification code!";
    }


}






