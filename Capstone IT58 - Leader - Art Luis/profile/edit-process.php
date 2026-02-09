<?php
session_start();
include '../login/conn.php';

if (isset($_POST['submit'])) {
    $fname = $_POST['fname'];
    $mname = $_POST['mname'];
    $lname = $_POST['lname'];
    $mobileno = $_POST['mobileno'];
    $address = $_POST['address'];
    $occupation = $_POST['occupation'];
    $civilstatus = $_POST['civilstatus'];
    $relegion = $_POST['relegion'];
    $birthdate = $_POST['birthdate'];
    $gender = $_POST['gender'];
    $email = $_SESSION['email'];  
  
  
    $img_name = $_FILES['myimage']['name'];
    $img_size = $_FILES['myimage']['size'];
    $tmp_name = $_FILES['myimage']['tmp_name'];
    $error = $_FILES['myimage']['error'];

    $img_ex = pathinfo($img_name, PATHINFO_EXTENSION);
    $img_ex_lc = strtolower($img_ex);
    $allowed_exs = array("jpg", "jpeg", "png"); 
            
    $new_img_name = uniqid("IMG-", true) . '.' . $img_ex_lc;
    $img_upload_path = '../upload/' . $new_img_name;
    
    if (move_uploaded_file($tmp_name, $img_upload_path)) {
        $sql = "UPDATE users SET fname = :fname, mname = :mname, lname = :lname, mobileno = :mobileno, address = :address,
         occupation = :occupation, civilstatus = :civilstatus, relegion = :relegion, birthdate = :birthdate, gender = :gender, image = :image WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':fname', $fname);
        $stmt->bindParam(':mname', $mname);
        $stmt->bindParam(':lname', $lname);
        $stmt->bindParam(':mobileno', $mobileno);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':occupation', $occupation);
        $stmt->bindParam(':civilstatus', $civilstatus);
        $stmt->bindParam(':relegion', $relegion);
        $stmt->bindParam(':birthdate', $birthdate);
        $stmt->bindParam(':gender', $gender);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':image', $new_img_name);
    } else {
        $sql = "UPDATE users SET fname = :fname, mname = :mname, lname = :lname, mobileno = :mobileno, address = :address, occupation = :occupation, civilstatus = :civilstatus, relegion = :relegion, birthdate = :birthdate, gender = :gender WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':fname', $fname);
        $stmt->bindParam(':mname', $mname);
        $stmt->bindParam(':lname', $lname);
        $stmt->bindParam(':mobileno', $mobileno);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':occupation', $occupation);
        $stmt->bindParam(':civilstatus', $civilstatus);
        $stmt->bindParam(':relegion', $relegion);
        $stmt->bindParam(':birthdate', $birthdate);
        $stmt->bindParam(':gender', $gender);
        $stmt->bindParam(':email', $email);
    }

    try {
        if ($stmt->execute()) {
            $_SESSION['message'] = "Record successfully updated";
        } else {
            $_SESSION['message'] = "No record updated";
        }
    } catch (PDOException $e) {
        $_SESSION['message'] = "Error: " . $e->getMessage();
    }

    if (isset($_SESSION["usertype"])) {
        if ($_SESSION["usertype"] === "admin") {
            header("location: adminprofile.php");
            exit();
        } else {
            header("location: userprofile.php");
            exit();
        }
    }
}

$conn->close();
?>
