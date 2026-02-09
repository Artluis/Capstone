<?php
include 'controller.php';
?>
<!DOCTYPE html>
<html lang="en">
  <head>
      <style>
          .input-field4 {
    max-width: 380px;
    width: 100%;
    background-color: #f0f0f0;
    margin: 5px 0;
    margin-top: 5px;
    margin-right: 0px;
    margin-bottom: 5px;
    margin-left: 0px;
    height: 55px;
    border-radius: 55px;
    display: inline;
    grid-template-columns: 15% 85%;
    padding: 0 0.3rem;
    position: relative;
}
          .input-field1 {
    max-width: 380px;
    width: 100%;
    background-color: #f0f0f0;
    margin: 5px 0;
    height: 55px;
    border-radius: 55px;
    display: grid;
    grid-template-columns: 15% 85%;
    padding: 0 0.3rem;
    position: relative;
    align-items: center;
}

/* Icon styling */
.input-field1 i {
    color: #888;
    font-size: 1.2rem;
    display: flex;
    align-items: center;
    justify-content: center;
}
    .custom-select {
    width: 100%;
    height: 100%;
    border: none;
    outline: none;
    background-color: transparent;
    font-size: 1rem;
    color: #333;
    padding-left: 0.5rem;
    appearance: none; /* Removes default browser styling */
    font-family: "Poppins", sans-serif;
        font-weight: 600;
    border-radius: 55px;
    cursor: pointer;
    text-align: left; /* Align text to the left */
}

.input-field1::after {
    content: '\25BC'; /* Unicode for downward arrow */
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    color: #888;
    font-size: 0.9rem;
    pointer-events: none;
}

/* Hover/Focus states for dropdown */
.custom-select:hover,
.custom-select:focus {
    color: #000;
    
    #alert-modal {
    display: none; /* Hidden by default */
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5); /* Semi-transparent background */
    z-index: 1000; /* Ensure it appears above all other elements */
}

/* Modal Content Box */
.modal-content {
    background-color: #fff;
    margin: 15% auto; /* Center the modal vertically and horizontally */
    padding: 20px;
    border: 1px solid #ccc;
    border-radius: 5px;
    width: 50%; /* Adjust width as needed */
    text-align: center;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    animation: fadeIn 0.3s ease-in-out; /* Optional animation */
}

/* Close Button */
.close-btn {
    color: #aaa;
    float: right;
    font-size: 24px;
    font-weight: bold;
    cursor: pointer;
    position: absolute;
    top: 10px;
    right: 20px;
}

.close-btn:hover,
.close-btn:focus {
    color: #000;
    text-decoration: none;
}




/* Animation for Modal */
@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}
}
      </style>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="Logo2.jpg" type="image/icon" />
    <title>CB-BIMS - sign in or sign up</title>
    <link rel="icon" href="Logo2.jpg" type="image/icon" />
      <link href="assets/img/favicons/ryzen.png" rel="icon">
  <link href="assets/img/favicons/ryzen-icon.png" rel="apple-icon">
    <link rel="stylesheet" type="text/css" href="./stylelogin.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link
      rel="icon"
      type="image/png"
      sizes="192x192"
      href="/Logo2.jpg"
    />
    <script
      src="https://kit.fontawesome.com/64d58efce2.js"
      crossorigin="anonymous"
    ></script>
    
  
  </head>
  <body>
    <div  style="overflow-y:scroll;" class="container">
      <div class="forms-container">
        <div class="signin-signup">
          <form action="./login-process.php" class="sign-in-form" method= "POST">
            
            <h2 class="title" >Sign In</h2>
            <div><?php
            if (isset($_SESSION['message'])) {
    ?>
    <div id="alert-modal">
        <div class="modal-content">
            <p><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></p>
        </div>
    </div>
    <?php
}
?>
            </div>
            <div class="input-field">
              <i class="fas fa-user"></i>
              <input type="text" placeholder="Email" name="email" id="email" />
            </div>
            <div class="input-field">
              <i class="fas fa-lock"></i>
              <input type="password" placeholder="Password" name="password" id="password"/>
            </div>

            <a href="forgot.php" class="forgot-password">Forgot Password?</a>
           
            <input type="submit" a value="Login" class="btn solid" name="login" />


            
          </form>
            <div>
            <?php
     
?>
            </div>
            <form action="./signup-process.php" method="post" class="sign-up-form" id="signup" novalidate enctype="multipart/form-data">
            <script src="https://unpkg.com/just-validate@latest/dist/just-validate.production.min.js"></script>
            <script src="validation.js" defer></script>
            <h2 class="title" >Sign up Form</h2>
            <div class="input-field">
              <i class="fas fa-user"></i>
              <input type="text" name="fname" id="fname"  placeholder="First Name" />
            </div>
            <div class="input-field">
              <i class="fas fa-user"></i>
              <input type="text" name="mname" id="mname" placeholder="Middle Name" />
            </div>
            <div class="input-field">
              <i class="fas fa-user"></i>
              <input type="text" name="lname" id="lname" placeholder="Last Name" />
            </div>
            <div class="input-field">
              <i class="fas fa-user"></i>
              <input type="text" name="uname" id="uname" placeholder="Username" />
            </div>
            <div class="input-field">
              <i class="fas fa-envelope"></i>
              <input name="email" type="email" id="email" placeholder="Email"  />
            </div>

           <div class="input-field">
    <i class="fas fa-mobile-alt"></i> <!-- Icon for mobile number -->
    <input name="mobileno" type="tel" id="mobileno" placeholder="Mobile Number" 
           maxlength="11" inputmode="numeric" pattern="[0-9]{11}" required />
</div>


            <div class="input-field">
              <i class="fas fa-home"></i>
              <input name="address" type="text" id="address" placeholder="Complete Address"  />
            </div>
           <div class="input-field1">
   <i class="fas fa-user-plus"></i> <!-- Icon for civil status -->
    <select class="custom-select" name="civilstatus" id="civilstatus" required>
        <option value="" disabled selected>Select Civil Status</option>
        <option value="single">Single</option>
        <option value="married">Married</option>
        <option value="divorced">Divorced</option>
        <option value="widowed">Widowed</option>
    </select>
</div>
            <div class="input-field">
              <i class="fa fa-briefcase"></i>
              <input name="occupation" type="text" id="occupation" placeholder="Enter occupation"  />
            </div>
           
          <div class="input-field1">
    <i class="fas fa-venus-mars"></i> <!-- Gender icon -->
    <select class="custom-select" name="gender" id="gender" required>
        <option value="" disabled selected>Select Gender</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
        <option value="other">Other</option>
        <option value="prefer_not_to_say">Prefer Not to Say</option>
    </select>
</div>

           
           
            <div class="input-field">
              <i class="fa fa-birthday-cake"></i>
              <input name="birthdate" type="date" id="birthdate" placeholder="Enter birthdate"  />
            </div>

            <div class="input-field">
              <i class="fas fa-lock"></i>
              <input type="password" name="password" id="password"  placeholder="Password" />
            </div>
            <div class="input-field">
              <i class="fas fa-lock"></i>
              <input type="password" name="confirmPassword" id="confirmPassword" placeholder="Confirm Password" />
            </div>
          
   <div class="input-field4">
    <i class="fas fa-id-card"></i> <!-- Icon for ID upload -->
    <label for="image">Upload Proof of Residency (ID or Utility Bill)</label>
     <input type="file"  name="image" id="image" accept="image/*" />
    <small id="upload-description">Accepted formats: Images (JPG, PNG) or PDF</small>
</div>

            <button class="btn solid">Sign Up</button>
            
            
          </form>
        </div>
      </div>   
      <div class="panels-container">
      <div class="panel left-panel">
        <div class="content">
          <h3>New here?</h3>
          <p>Welcome to our community! If you're new to our website, we're thrilled to have you on board. Signing up is quick and easy. By creating an account, you'll gain access to Barangay Services and information. Join us today and embark on a journey of discovery and engagement.</p>
          <button class="btn transparent" id="sign-up-btn">Sign Up</button>
        </div>
      <img src="./img/join.png" class="image" alt="">
      </div>
      <div class="panel right-panel">
        <div class="content">
          <h3>One of us?</h3>
          <p>Welcome back! If you're already a member of our community, simply sign in to access your account and enjoy all the benefits and features we have to offer. Whether you're a long-time user or returning visitor, we're excited to have you join us again!</p>
          <button class="btn transparent" id="sign-in-btn">Sign In</button>
        </div>
        <img src="./img/welcome.png" class="image" alt="">
      </div>
    </div>
    </div>
<script>
    document.getElementById('mobileno').addEventListener('input', function(event) {
        // Allow only numeric input
        this.value = this.value.replace(/\D/g, '');
    });
</script>
    <script defer src="./app.js"></script>
  </body>
</html>
