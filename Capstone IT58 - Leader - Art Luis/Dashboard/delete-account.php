<?php
session_start();
include '../login/conn.php';
?>
<body>
    <link rel="stylesheet" href="delete.css">
    <h1>Delete Account</h1>
    <div class="delete-password-form">
    <form action="" method="post">
       
<div onclick="history.back()" class="close-btn">&times;</div>


    <p>Are you sure you want to delete user?</p>
   
    <button type="submit" name="yes" class="btn solid">Yes</button>
        <button  type="submit" name="no" class="btn solid">No</button>

</form>
</div>
</body>
<?php
 if (isset($_POST['yes'])){ try{
    // Assuming you have a users table with a column 'id' for the user ID
    $userID = $_SESSION['id'];

    // Prepare and execute the SQL statement to delete the account
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
    $stmt->bindParam(':id', $userID, PDO::PARAM_INT);
    $stmt->execute();
    $_SESSION['message'] = 'Account '. $userID. 'has been deleted'; 
    header("Location: ../login/login.php");
    session_unset();
    session_destroy();

} catch (PDOException $e) {
    // If an error occurs, return 'error' and log the error
    $_SESSION['message'] = "error";
    // You might want to log the error in a production environment
    // error_log("PDO Error: " . $e->getMessage());
}
 }
 
 if (isset($_POST['no'])) {
    function checkUserRole() {
        if (isset($_SESSION["usertype"])) {
           
            if ($_SESSION["usertype"] === "admin") {
                header("Location: ./admin-side.php");
            } else if($_SESSION["usertype"] === "user") {
                header("Location: ./user-side.php");  
            }
        } else {
            header("Location: ../login/login.php");
            session_unset();
            exit();
        }
    }
    checkUserRole();
}

 ?> 

