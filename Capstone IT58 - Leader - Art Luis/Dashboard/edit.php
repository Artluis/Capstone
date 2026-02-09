<?php
    include '../login/conn.php';
    session_start();
    $id =$_GET['edit'];
    
    $sql ="SELECT * FROM users WHERE id ='$id'";
    $stmt = $pdo->query($sql);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
?> 
<body>
    

<title>Edit User Account</title>
<link rel="stylesheet" href="accountmanagement.css">
<form action="update.php" method="post">

<div class="forgot-password-form larger-panel">
<div onclick="history.back()" class="close-btn">&times;</div>
<h2>Edit Member's Profile</h2>
<div class="input-field rounded-input">
    <label for="id">ID NUMBER</label>  
    <div class="input-field">
        
        <input type="text" value="<?=$row['id'];?>" name="id" id="id"  required readonly>
    </div>
    <label for="lname">Last Name</label>
    <div class="input-field">
          
        <input type="text" value="<?=$row['lname'];?>" name="lname" id="lname" required required>
    </div>
    <label for="fname">First Name</label>
    <div class="input-field">
         
        <input type="text" value="<?=$row['fname'];?>" name="fname" id="fname" required>
    </div>
    <label for="uname">Username</label> 
    <div class="input-field">
         
        <input type="text" value="<?=$row['user'];?>" name="uname" id="uname" required>
    </div>
    <label for="email">Email</label> 
    <div class="input-field">
         
        <input type="text" value="<?=$row['email'];?>" name="email" id="Email" required>
    </div>
    <label for="status">Status</label>
    <div class="input-field">
        
        <input type="text" value="Verified" name="status" required readonly>
    </div>
    <div class="input-field">
        <label for="usertype">User Type</label>
        <select name="utype" >UserType
        <option value="">--Select UserType--</option>
        <option value="user">User</option>
        <option value="admin">Admin</option> </select>
    </div>
    
    
</div>
<button class="btn solid" type="submit" name="submit">Update</button>
</form></body>