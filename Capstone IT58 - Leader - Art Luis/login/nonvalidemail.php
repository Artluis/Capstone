<?php 
error_reporting(E_ALL);  // Report all PHP errors
ini_set('display_errors', 1);  // Display errors on screen

include_once 'controller.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification Form</title>
    <link rel="stylesheet" type="text/css" href="forgotpassstyle.css">
</head>
<body>
        <h1>Verify Your Existing Email</h1>
        <div class="forgot-password-form larger-panel">
        <p>Enter your OTP that has been sent in your existing email address to verify.</p>
               <?php
            if(isset($_SESSION['message'])){
                ?>
                <div id="alert"><?php echo $_SESSION['message'];?></div>
                <?php
            }
            ?>
            <form action="" method="POST" autocomplete="off">
        <div class="input-field rounded-input">
            <i class="fas fa-envelope"></i>
       
            <input type="text" name="otp" placeholder="Enter OTP" ><br>
            </div>
            <input class="btn solid" type="submit" name="verify" value="Verify">
            <input class="btn solid" type="submit"  name="sendotp" value="Get OTP">
        </form>
    </div>
</body>
</html>

          