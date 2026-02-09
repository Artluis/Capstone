<?php
    include '../login/conn.php';
session_start();
    if(isset($_POST['submit'])){
        $ID =$_POST['id'];
        $FNAME =$_POST['fname'];
        $UNAME=$_POST['uname'];
        $LNAME=$_POST['lname'];
        $UTYPE=$_POST['utype'];
        $STATUS=$_POST['status'];

        
        $sql ="UPDATE users SET fname='$FNAME', user='$UNAME', lname='$LNAME', status='$STATUS', usertype='$UTYPE'  WHERE id='$ID'";
        $stmt = $pdo->prepare($sql);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Record successfully updated";
        } else {
            $_SESSION['error'] = "No record updated";
        }

    }
    header("location:../Dashboard/admin-side.php#ums");
?>