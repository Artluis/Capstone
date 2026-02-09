<?php
include '../login/conn.php';
session_start();
$id= $_GET['delete'];

$sql ="DELETE FROM users WHERE ID='$id'";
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
if (isset($_POST['yes'])) {
$stmt = $pdo->prepare($sql);

if ($stmt->execute()) {
    $_SESSION['message'] = "Record successfully updated";
} else {
    $_SESSION['message'] = "No record updated";
}


header("location:../Dashboard/admin-side.php#ums");}

if (isset($_POST['no'])) {
    $_SESSION['message'] = "Delete has been cancelled";
    header("location:../Dashboard/admin-side.php#ums");
}


?> 