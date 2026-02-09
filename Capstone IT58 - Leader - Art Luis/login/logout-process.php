<?php
include 'conn.php';
session_start();


function logLogout($email, $pdo) {
    
        $userDataStmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $userDataStmt->bindParam(':email', $email);
        $userDataStmt->execute();
        $userData = $userDataStmt->fetch(PDO::FETCH_ASSOC);

        $userId = $userData['id'];
        $username = $userData['user'];
        $userType = $userData['usertype'];
        $details = "User Logged Out Successfully";
       
        $action = "LOGOUT";

        $sql = "INSERT INTO audit_log (users_id, username, usertype, action, details, timeDate) VALUES (:users_id, :username, :usertype, :action, :details, NOW())";
        $stmt = $pdo->prepare($sql);

        $stmt->bindParam(':users_id', $userId);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':usertype', $userType);
        $stmt->bindParam(':action', $action);
        $stmt->bindParam(':details', $details);
        
        $stmt->execute();
  
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['email'])) {
    $email = $_SESSION['email'];
    logLogout($email, $pdo);

    // Clear all session variables
    session_unset();

    // Destroy the session
    session_destroy();

    header("Location: ../index.html");
    exit();
} else {
    header("Location: ../index.html");
    exit();
}

?>