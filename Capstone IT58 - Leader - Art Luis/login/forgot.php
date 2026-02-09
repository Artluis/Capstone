<?php

error_reporting(E_ALL);  // Report all PHP errors
ini_set('display_errors', 1);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

session_start();
include 'conn.php';

if (isset($_POST['forgot_password'])) {
    $email = htmlspecialchars($_POST['email']);
    $_SESSION['email'] = $email;

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->rowCount() == 0) {
        $_SESSION['message'] = "Email does not exist!";
        header('location: forgot.php');
        exit();
    }

    $code = rand(999999, 111111);
    $otp_expiry = date('Y-m-d H:i:s', strtotime('+3 minutes'));
    $stmt = $pdo->prepare("UPDATE users SET code = :code, otp_expiry = :otp_expiry WHERE email = :email");
    $stmt->bindParam(':code', $code);
    $stmt->bindParam(':otp_expiry', $otp_expiry);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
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
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Forgot Password OTP';
            $mail->Body = "Your verification code is '$code'. It will expire in 3 minutes.";

            if ($mail->send()) {
                $_SESSION['message'] = "Verification code for $email has been sent! It will expire in 3 minutes";
                $_SESSION['email'] = $_POST['email'];
                header('location: forgot2.php');
                exit();
            }
        } catch (Exception $e) {
            error_log("Mailer Error: " . $mail->ErrorInfo);
            $_SESSION['message'] = 'Failed while sending code!';
        }
    } else {
        $_SESSION['message'] = "Could not update code!";
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="forgotpassstyle.css">
       <link
      rel="icon"
      type="image/png"
      sizes="192x192"
      href="/Logo2.jpg"
    />
    <title>Forgot Your Password</title>
   <style>
       .btn.solid{
           background-color:#42b3c2;
           color:white;
       }
        .btn.solid:hover{
           background-color:#1d6368;
           color:white;
       }
   </style>
    
</head>

<body>
<h1>Forgot Password</h1>
<div class="forgot-password-form larger-panel">
        <p>Enter your existing email address to reset your password.</p>
        <div><?php
            if(isset($_SESSION['message'])){
                ?>
                <div id="alert"><?php echo $_SESSION['message']; 
                                  unset($_SESSION['message'])?></div>
                <?php
            }
            ?></div>
        <div class="input-field rounded-input">
        <form action="" method="POST" autocomplete="off">
        <div class="input-field">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" placeholder="Email" required><br></div>
        </div>
            <input class="btn solid" type="submit" name="forgot_password" value="Check">
            
        </form>
    </div>
</body>

</html>