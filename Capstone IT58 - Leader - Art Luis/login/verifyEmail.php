<?php 
error_reporting(E_ALL);  // Report all PHP errors
ini_set('display_errors', 1);  // Display errors on screen
include 'conn.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();

$isOtpExpired = false; // Default value

// Handle resend OTP
if (isset($_POST['resend_otp'])) {
    if (isset($_SESSION['email'])) {
        $email = $_SESSION['email'];
        resendOtp($pdo, $email);
    } else {
        $_SESSION['message'] = "Email is not set. Please restart the verification process.";
    }
}

// Handle verify OTP

$isOtpExpired = false; // Default value

if (isset($_POST['verify'])) {
    $otp = htmlspecialchars($_POST['otp']);

    $sql = "SELECT code, otp_expiry, email FROM users WHERE code = :otp";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':otp', $otp);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        $stored_code = $result['code'];
        $otp_expiry = $result['otp_expiry'];

        if (new DateTime() > new DateTime($otp_expiry)) {
            $_SESSION['message'] = "The OTP has expired. Please request a new one.";
            $isOtpExpired = true; // Mark OTP as expired
        } else {
            if ($otp === $stored_code) {
                $updateStmt = $pdo->prepare("UPDATE users SET status = 'Verified', code = 0 WHERE code = :otp");
                $updateStmt->bindParam(':otp', $otp);
                $updateStmt->execute();

                if ($updateStmt->rowCount() > 0) {
                    $_SESSION['message'] = "Your email has been verified! Please wait for the residency verification email before you can log in.";
                    header('location: login.php');
                    exit();
                } else {
                    $_SESSION['message'] = "Failed to verify email. Please try again.";
                }
            } else {
                $_SESSION['message'] = "Invalid verification code!";
            }
        }
    }
}



function resendOtp($pdo, $email) {
    $isOtpExpired = false;
    $code = rand(999999, 111111);
    $otp_expiry = (new DateTime())->add(new DateInterval('PT3M'))->format('Y-m-d H:i:s');
 $email = $_SESSION['email'];
    $sql = "UPDATE users SET code = :code, otp_expiry = :otp_expiry WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':code', $code);
    $stmt->bindParam(':otp_expiry', $otp_expiry);
    $stmt->bindParam(':email', $email);

    if ($stmt->execute()) {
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
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = 465;

            $mail->setFrom('bsit3hgroup4@gmail.com');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Resend Email Verification Code';
            $mail->Body = "Your new verification code is '$code'. It is valid for 3 minutes.";

            if ($mail->send()) {
                $_SESSION['message'] = "A new verification code has been sent to your email: ". $email;
            } else {
                $_SESSION['message'] = "Failed while sending the verification code.";
            }
        } catch (Exception $e) {
            $_SESSION['message'] = "Mailer error: " . $mail->ErrorInfo;
        }
    } else {
        $_SESSION['message'] = "Failed to resend OTP. Please try again.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification Form</title>
    <style> #resendOtpButton {
        background-color: green;
        padding: 5px 10px;
        color: white; /* Text color */
        border: none;
        cursor: pointer;
        transition: background-color 0.3s ease; /* Smooth transition */
    }

    /* Disabled button style */
    #resendOtpButton:disabled {
        background-color: #a0d8a8; /* Lighter green */
        color: #c0c0c0; /* Gray text */
        cursor: not-allowed; /* Change cursor to indicate it's disabled */
    }

    /* Optional: Hover effect for enabled button */
    #resendOtpButton:not(:disabled):hover {
        background-color: #006400; /* Darker green when hovered */
    }</style>
    <link rel="stylesheet" type="text/css" href="forgotpassstyle.css">
</head>
<body>
<div id="step2" class="forgot-password-form larger-panel">
    <p>Enter the verification code sent to your email. The OTP will expire in 3 minutes.</p>
    <div>
        <?php
        if (isset($_SESSION['message'])) {
            ?>
            <div id="alert"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></div>
            <?php
        }
        ?>
    </div>
    <div class="input-field rounded-input">
        <div id="line"></div>
        
             <form action="" method="POST" autocomplete="off">
            <input style=" background-color:lightgrey; border-radius:10px; margin-bottom:20px;" type="text" name="otp" placeholder="Verification Code" required><br>
            <input style="background-color:green; padding:5px 10px 5px 10px; width:43%; float:left; margin-left:25px; " class="btn solid" type="submit" name="verify" value="Verify">
        </form>
       <span style=" float:right;width:50%; margin-right:10px; "> <form action="" method="POST" >
            <!-- Add a disabled attribute -->
            <input  style="background-color:green; padding:5px 10px 5px 10px;  "
                class="btn solid" 
                type="submit" 
                name="resend_otp" 
                value="Resend OTP" 
                id="resendOtpButton" 
                <?php echo $isOtpExpired ? '' : 'disabled'; ?>
            >
        </form> 
        </span>
      
    </div>
</div>

<script>
    // PHP to JavaScript: Pass OTP expiry status
    const isOtpExpired = <?php echo json_encode($isOtpExpired); ?>;

    const resendOtpButton = document.getElementById('resendOtpButton');

    // Enable the button if OTP is expired
    if (isOtpExpired) {
        resendOtpButton.disabled = false;
    }

    // Handle immediate disabling after clicking resend


    // Start the countdown after resend
    const otpExpiryTimestamp = "<?php echo isset($_SESSION['otp_expiry']) ? $_SESSION['otp_expiry'] : ''; ?>";
    function startCountdown(expiryTime) {
        const expiry = new Date(expiryTime).getTime();
        const currentTime = new Date().getTime();
        const timeRemaining = expiry - currentTime;

        if (timeRemaining > 0) {
            resendOtpButton.disabled = true;

            let countdown = Math.ceil(timeRemaining / 1000);
            const interval = setInterval(() => {
                countdown -= 1;
                if (countdown <= 0) {
                    clearInterval(interval);
                    resendOtpButton.disabled = false;
                    resendOtpButton.value = "Resend OTP";
                } else {
                    resendOtpButton.value = `Resend OTP in ${countdown}s`;
                }
            }, 1000);
        } else {
            resendOtpButton.disabled = false;
        }
    }

    if (otpExpiryTimestamp) {
        startCountdown(otpExpiryTimestamp);
    }
</script>
