<?php
error_reporting(E_ALL);  // Report all PHP errors
ini_set('display_errors', 1);  // Display errors on screen

session_start();
include 'conn.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

$activestatus = 0;
$code = rand(999999, 111111);
$status = "Not Verified";
$password_hash = password_hash($_POST["password"], PASSWORD_DEFAULT);
$email = $_POST['email'];

$otp_expiry = date("Y-m-d H:i:s", strtotime('+3 minutes'));

$imagePath = ""; // Default image path

// Check if an image has been uploaded
if (!empty($_FILES["image"]["name"]) && $_FILES["image"]["error"] == 0) {
    $targetDirectory = "uploadedids/";
    $uniqueFileName = uniqid() . "_" . basename($_FILES["image"]["name"]);
    $targetFile = $targetDirectory . $uniqueFileName;
    $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Allow only specific file types
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
    if (in_array($fileType, $allowedTypes)) {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $imagePath = $targetFile; // Store file path
        } else {
            $_SESSION['message'] = "Failed to upload the image. Please try again.";
            header('location: login.php');
            exit();
        }
    } else {
        $_SESSION['message'] = "Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.";
        header('location: login.php');
        exit();
    }
}

// Ensure image path is not empty
if (empty($imagePath)) {
    $_SESSION['message'] = "Image is required to complete the signup process.";
    header('location: login.php');
    exit();
}

// Continue with signup process
try {
    // Insert user along with other details
    $sql = "INSERT INTO users (fname, mname, lname, user, email, mobileno, address, status, occupation, civilstatus, birthdate, gender, password, code, activestatus, otp_expiry, image_path) 
            VALUES (:fname, :mname, :lname, :user, :email, :mobileno, :address, :status, :occupation, :civilstatus, :birthdate, :gender, :password, :code, :activestatus, :otp_expiry, :image_path)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(":fname", $_POST["fname"], PDO::PARAM_STR);
    $stmt->bindParam(":mname", $_POST["mname"], PDO::PARAM_STR);
    $stmt->bindParam(":lname", $_POST["lname"], PDO::PARAM_STR);
    $stmt->bindParam(":user", $_POST["uname"], PDO::PARAM_STR);
    $stmt->bindParam(":email", $_POST["email"], PDO::PARAM_STR);
    $stmt->bindParam(":mobileno", $_POST["mobileno"], PDO::PARAM_STR);
    $stmt->bindParam(":address", $_POST["address"], PDO::PARAM_STR);
    $stmt->bindParam(":occupation", $_POST["occupation"], PDO::PARAM_STR);
    $stmt->bindParam(":civilstatus", $_POST["civilstatus"], PDO::PARAM_STR);
    $stmt->bindParam(":birthdate", $_POST["birthdate"], PDO::PARAM_STR);
    $stmt->bindParam(":gender", $_POST["gender"], PDO::PARAM_STR);
    $stmt->bindParam(":password", $password_hash, PDO::PARAM_STR);
    $stmt->bindParam(':code', $code, PDO::PARAM_STR);
    $stmt->bindParam(':status', $status, PDO::PARAM_STR);
    $stmt->bindParam(':activestatus', $activestatus, PDO::PARAM_STR);
    $stmt->bindParam(':otp_expiry', $otp_expiry, PDO::PARAM_STR);
    $stmt->bindParam(':image_path', $imagePath, PDO::PARAM_STR);

    if ($stmt->execute()) {
        // Send email verification code
        require 'sendemail/Exception.php';
        require 'sendemail/PHPMailer.php';
        require 'sendemail/SMTP.php';
       $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'bsit3hgroup4@gmail.com';
        $mail->Password = 'zjsygbplimfmnuua';
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        $mail->setFrom('bsit3hgroup4@gmail.com');
        $mail->addAddress($_POST['email']);
        $mail->isHTML(true);
        $mail->Subject = 'Email Verification Code';
        $mail->Body = "Your verification code is '$code'. This code will expire in 3 minutes.";

        if ($mail->send()) {
            $message = "We've sent a verification code to your Email <br> $email";
            $_SESSION['message'] = $message;
            $_SESSION['email'] = $_POST['email'];
            header('location: verifyEmail.php');
            exit();
        } else {
            $_SESSION['message'] = 'Failed while sending code!';
        }
    } else {
        $errorInfo = $stmt->errorInfo();
        if ($errorInfo[1] === 1062) {
            die("Email already taken");
        } else {
            die("SQL error: " . $errorInfo[2]);
        }
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

?>
