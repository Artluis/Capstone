<?php
include 'conn.php';
session_start();

if (isset($_POST["login"])) {
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        // Check if the email exists
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $hashedPassword = $user['password'];

            if (password_verify($password, $hashedPassword)) {
                $usertype = $user['usertype'];
                $username = $user['user'];
                $name = $user['fname'] . " " . $user['lname'];
                $status = $user['status'];
                $_SESSION['name'] = $name;
                $_SESSION['email'] = $user['email'];
                $_SESSION['id'] = $user['id'];
                $_SESSION['usertype'] = $user['usertype'];
                $_SESSION['activestatus'] = $user['activestatus'];
               
               
                logLoginAttempt($user['id'], 'LOGIN', 'User logged in successfully', $usertype, $user['user']);

                if ($status === 'Verified') {
                   
                    if ($usertype == 'admin') {
            
                        header('location: ../Dashboard/admin-side.php');
                        exit();
                    } elseif ($usertype ==='user') {
                       
                        header('location: ../Dashboard/user-side.php');
                        exit();
                    } else {
                        $_SESSION['message'] = "Usertype not indicated.";
                        header('location:login.php');
                    }
                } else {
                    logLoginAttempt($user['id'], 'FAILED_LOGIN', 'Email is not yet verified ' . $email, $user['usertype'], $user['user']);
                    $_SESSION['message'] = "It looks like you haven't verified your email: $email";
                    header('location: nonvalidemail.php');
                    exit();
                }
            } else {
               
                logLoginAttempt($user['id'], 'FAILED_LOGIN', 'Login failed for user' . $email, $user['usertype'], $user['user']);
                $_SESSION['message'] = "Invalid email or password. Please try again.";
                header('location:login.php');
            }
        } else {
            $_SESSION['message'] = "Invalid email or password. Please try again.";
            header('location:login.php');
        }
  
}



function logLoginAttempt($userId, $action, $details, $usertype, $uname) {
    try {
        
        include 'conn.php';
        $query = "INSERT INTO audit_log (users_id, action, details, usertype, username, timeDate) VALUES (:users_id, :action, :details, :usertype, :username, NOW())";
        $statement = $pdo->prepare($query);

        $statement->bindParam(':users_id', $userId, PDO::PARAM_INT);
        $statement->bindParam(':action', $action, PDO::PARAM_STR);
        $statement->bindParam(':details', $details, PDO::PARAM_STR);
        $statement->bindParam(':usertype', $usertype, PDO::PARAM_STR);
        $statement->bindParam(':username', $uname, PDO::PARAM_STR);

        $statement->execute();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    } finally {
        $pdo = null; // Close the database connection
    }
}


?>
