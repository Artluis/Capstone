<?php
include '../login/conn.php';
session_start();
$password_hash = password_hash($_POST["password"], PASSWORD_DEFAULT);
$code = 0;
$activestatus = 1;

try {
    $sql = "INSERT INTO users (fname, mname, lname, user, email, mobileno, password, address, occupation, civilstatus, relegion, birthdate, gender, role, code, activestatus, status, usertype) 
            VALUES (:fname, :mname, :lname, :user, :email, :mobileno, :password, :address, :occupation, :civilstatus, :relegion, :birthdate, :gender, :role, :code, :activestatus, :status, :usertype)";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(":fname", $_POST["fname"], PDO::PARAM_STR);
    $stmt->bindParam(":mname", $_POST["mname"], PDO::PARAM_STR);
    $stmt->bindParam(":lname", $_POST["lname"], PDO::PARAM_STR);
    $stmt->bindParam(":user", $_POST["uname"], PDO::PARAM_STR);
    $stmt->bindParam(":email", $_POST["email"], PDO::PARAM_STR);
    $stmt->bindParam(":mobileno", $_POST["mobileno"], PDO::PARAM_STR);
    $stmt->bindParam(":password", $password_hash, PDO::PARAM_STR);
      $stmt->bindParam(":address", $_POST["address"], PDO::PARAM_STR);
        $stmt->bindParam(":occupation", $_POST["occupation"], PDO::PARAM_STR);
           $stmt->bindParam(":civilstatus", $_POST["civilstatus"], PDO::PARAM_STR);
              $stmt->bindParam(":relegion", $_POST["relegion"], PDO::PARAM_STR);
               $stmt->bindParam(":birthdate", $_POST["birthdate"], PDO::PARAM_STR);
                $stmt->bindParam(":role", $_POST["role"], PDO::PARAM_STR);
                $stmt->bindParam(":activestatus", $activestatus, PDO::PARAM_STR);
    $stmt->bindParam(":gender", $_POST["gender"], PDO::PARAM_STR);
    $stmt->bindParam(':code', $code, PDO::PARAM_STR);
    $stmt->bindParam(':status', $_POST["status"], PDO::PARAM_STR);
    $stmt->bindParam(":usertype", $_POST["utype"], PDO::PARAM_STR);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Record successfully inserted";
        header("location: admin-side.php");
    } else {
        $_SESSION['message'] = "No record created!";
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
