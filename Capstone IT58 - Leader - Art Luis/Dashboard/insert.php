<?php
    include '../login/conn.php';
    session_start();
?>
<head>
    <style>
     .form-container {
    max-width: 900px;
    margin: 0 auto;
    padding: 20px;
    background: #ffffff;
    border-radius: 10px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.input-field {
    display: flex;
    flex-direction: column;
}

label {
    margin-bottom: 5px;
    font-weight: bold;
}

input, select {
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

button {
    grid-column: span 2;
    padding: 10px;
    background-color: #222;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}


    </style>
    <title>Add User</title>
     <link
      rel="icon"
      type="image/png"
      sizes="192x192"
      href="/Logo2.jpg"
    />
</head>
<body style="

    background: url(../logobg5.png);
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed; /* Makes the background fixed */
    /* Center the image */
    background-position: bottom;

"><div id="formcon">
    
  <form style="overflow-y: hidden;" action="insert-process.php" method="post">
    <link rel="stylesheet" href="accountmanagement.css">

    <div style="overflow-x: hidden; font-size: smaller; background-color:#ffffffde;" class="forgot-password-form larger-panel">
        <div onclick="history.back()" class="close-btn">&times;</div>
      <div class="form-container">
    <h2>Add Member</h2>
    <div class="form-grid">
        <div class="input-field">
            <label for="fname">First Name</label>
            <input type="text" name="fname" id="fname" required>
        </div>
        <div class="input-field">
            <label for="lname">Last Name</label>
            <input type="text" name="lname" id="lname" required>
        </div>
        <div class="input-field">
            <label for="mname">Middle Name</label>
            <input type="text" name="mname" id="mname" required>
        </div>
        <div class="input-field">
            <label for="uname">Username</label>
            <input type="text" name="uname" id="uname" required>
        </div>
        <div class="input-field">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>
        </div>
        <div class="input-field">
            <label for="mobileno">Mobile Number</label>
            <input type="text" name="mobileno" id="mobileno" required>
        </div>
        <div class="input-field">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>
        <div class="input-field">
            <label for="address">Address</label>
            <input type="text" name="address" id="address" required>
        </div>
        <div class="input-field">
            <label for="occupation">Occupation</label>
            <input type="text" name="occupation" id="occupation" required>
        </div>
        <div class="input-field">
            <label for="civilstatus">Civil Status</label>
            <input type="text" name="civilstatus" id="civilstatus" required>
        </div>
        <div class="input-field">
            <label for="religion">Religion</label>
            <input type="text" name="religion" id="religion" required>
        </div>
        <div class="input-field">
            <label for="birthdate">Birthdate</label>
            <input type="date" name="birthdate" id="birthdate" required>
        </div>
        <div class="input-field">
            <label for="gender">Gender</label>
            <input type="text" name="gender" id="gender" required>
        </div>
        <div class="input-field">
            <label for="role">Role</label>
            <input type="text" name="role" id="role" required>
        </div>
        <div class="input-field">
            <label for="utype">User Type</label>
            <select name="utype" required>
                <option value="">--Select User Type--</option>
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <button type="submit" name="submit">Add</button>
    </div>
</div>

</form>

</div></body>