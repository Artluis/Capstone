<?php
session_start();
include 'conn.php';

// Redirect to email input page if no valid email is found in session
if (!isset($_SESSION['email']) || empty($_SESSION['email'])) {
    $_SESSION['message'] = "Please enter your email first.";
    header('location: forgot.php');
    exit();
}

if (isset($_POST['verify2'])) {
    $otp = htmlspecialchars($_POST['otp']);

    if (empty($otp) || !is_numeric($otp)) {
        $_SESSION['message'] = "Invalid OTP provided!";
        header('location: forgot2.php');
        exit();
    }

    $email = $_SESSION['email'];

    // Fetch the OTP and expiry time from the database
    $stmt = $pdo->prepare("SELECT code, otp_expiry FROM users WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $stored_code = $row['code'];
        $otp_expiry = $row['otp_expiry'];
        $current_time = date('Y-m-d H:i:s');

        // Check if OTP is expired
        if ($current_time > $otp_expiry) {
            $_SESSION['message'] = "OTP has expired! Please enter your email to request a new one.";
            header('location: forgot.php'); // Redirect to the email input page
            exit();
        }

        // Check if OTP matches
        if ($stored_code == $otp) {
            $stmt = $pdo->prepare("UPDATE users SET status = 'Verified', code = 0 WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $_SESSION['message'] = "Your email has been verified!";
                header('location: newPassword.php'); // Redirect to the new password page
                exit();
            } else {
                $_SESSION['message'] = "Failed to update verification status!";
                header('location: forgot2.php');
                exit();
            }
        } else {
            $_SESSION['message'] = "Invalid verification code!";
            header('location: forgot2.php');
            exit();
        }
    } else {
        $_SESSION['message'] = "Email not found!";
        header('location: forgot.php');
        exit();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link
      rel="icon"
      type="image/png"
      sizes="192x192"
      href="/Logo2.jpg"
    />
    <title>OTP Verification Form</title>
    <link rel="stylesheet" type="text/css" href="forgotpassstyle.css">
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
    <div id="step2" class="forgot-password-form larger-panel">
        <p>We've sent a verification code to your Email</p>
        <form action="" method="POST" autocomplete="off">
            <?php
            if (isset($_SESSION['message'])) {
                ?>
                <div id="alert"><?php echo $_SESSION['message'];
                unset($_SESSION['message']) ?></div>
                <?php
            }
            ?>
            <div class="input-field rounded-input">
                <input type="number" name="otp" placeholder="Verification Code" required><br>
            </div>
            <input class="btn solid" type="submit" name="verify2" value="Verify">
        </form>
    </div>
</body>
</html>
