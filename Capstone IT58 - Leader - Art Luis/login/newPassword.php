<?php
session_start();
include 'conn.php';

if (isset($_POST['changePassword'])) {
    $password = htmlspecialchars($_POST['password']);
    $confirmPassword = htmlspecialchars($_POST['confirmPassword']);

    // Ensure the email from the session is set (set during OTP verification)
    if (!isset($_SESSION['email']) || empty($_SESSION['email'])) {
        $_SESSION['message'] = "Session expired. Please restart the process.";
        header('location: forgot.php'); // Redirect to the forgot password page
        exit();
    }

    $email = $_SESSION['email']; // Retrieve email from the session

    // Validate that the email exists in the database
    $stmt = $pdo->prepare("SELECT email FROM users WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->rowCount() == 0) {
        $_SESSION['message'] = "Invalid email address. Please restart the process.";
        header('location: forgot.php');
        exit();
    }

    // Password validation
    if (empty($password) || empty($confirmPassword)) {
        $_SESSION['message'] = "All fields are required.";
        header('location: newPassword.php');
        exit();
    }

    if ($password !== $confirmPassword) {
        $_SESSION['message'] = "Passwords do not match.";
        header('location: newPassword.php');
        exit();
    }

    if (strlen($password) < 8) {
        $_SESSION['message'] = "Password must be at least 8 characters long.";
        header('location: newPassword.php');
        exit();
    }

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Update the user's password in the database
    try {
        $stmt = $pdo->prepare("UPDATE users SET password = :password WHERE email = :email");
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $_SESSION['message'] = "Password changed successfully. You can now log in.";
            unset($_SESSION['email']); // Clear the email from session
            header('location: login.php'); // Redirect to the login page
            exit();
        } else {
            $_SESSION['message'] = "Failed to update password. Please try again.";
            header('location: newPassword.php');
            exit();
        }
    } catch (PDOException $e) {
        error_log("Database Error: " . $e->getMessage());
        $_SESSION['message'] = "An error occurred. Please try again.";
        header('location: newPassword.php');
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
    <title>Change Password</title>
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
    <div id="step3" class="forgot-password-form larger-panel">
        <p>Set a new Password.</p> 
        <div><?php
            if (isset($_SESSION['message'])) {
                ?>
                <div id="alert"><?php echo $_SESSION['message']; 
                                  unset($_SESSION['message'])?></div>
                <?php
            }
            ?></div>
        <div class="input-field rounded-input">
        
        <div id="line"></div>
        <form action="./newPassword.php" method="POST" autocomplete="off">
           
            <input type="password" name="password" placeholder="Password" required><br>
        </div>
        <div class="input-field rounded-input">
            <input type="password" name="confirmPassword" placeholder="Confirm Password" required><br>
        </div>
            <input  class="btn solid" type="submit" name="changePassword" value="Save">
        </form>
    </div>
</body>
</html>
