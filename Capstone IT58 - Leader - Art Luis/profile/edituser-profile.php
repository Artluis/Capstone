<?php
include '../login/conn.php';
session_start();
if(!isset($_SESSION["email"])){
    header("Location:login.php");
}function checkUserRole() {
    if (isset($_SESSION["usertype"])) {
       
        if ($_SESSION["usertype"] === "user") {
 
        } else {
            header("Location: ../login/login.php");
            session_unset();
            exit();
        }
    } else {
        header("Location: ../login/login.php");
        session_unset();
            exit();
    }
}
checkUserRole();

    $email = $_SESSION['email'];
    $sql ="SELECT * FROM profile WHERE email ='$email'";
    $stmt = $pdo->query($sql);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">


<title>Edit Profile</title>
 <link
      rel="icon"
      type="image/png"
      sizes="192x192"
      href="/Logo2.jpg"
    />
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="profile.css">
<link rel="stylesheet" href="../Dashboard/style.css">
	<link rel="stylesheet" href="../Dashboard/settings.js">
	<link rel="stylesheet" href="../Dashboard/loghistory.css">
    <style>
	main {
    background: url(../logobg2.png);
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed; /* Makes the background fixed */
    background-position:right ; /* Center the image */
}

        #nami { position: fixed;
    top: 0;
    width: 100%;
    background-color: #42b3c2;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 10px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    z-index: 1000;}
    
    .card{
        background-color:white;
    }
    .form-control{
        height:89%;
    }
    
    .form-control::-webkit-file-upload-button{
    background:#42b3c2;
    color:white;
    border:none;
    border-radius:4px;
    height:40px;
    width:35%;
    cursor:pointer;

    </style>

    <section id="sidebar">
    <a style="background-color:#42b3c2;color:white;" href="#" class="brand"><i></i><img src="../Dashboard/img/rizallogo.png" class="szlogo">Barangay Rizal Guagua Pampanga</a>
    <ul class="side-menu">
        <li><a style="background-color:#42b3c2;color:white;" href="../Dashboard/user-side.php" class="active" button onclick="toggleMainSections('main1')"><i><img src="img/bxs-dashboard.png" class="sz"></i> Dashboard</a></li>
       
        </li>
    </ul>
    
</section>
<section id="content">
    <!-- NAVBAR -->
    <nav id="nami" >
		<span style="border-right: 2px solid black; padding-right:38px;" ><a href="#" class="brand" style="font-weight:1000; font-size:smaller; background-color:#42b3c2;color:white;"><img style="height: 40px;width:40px; float:left; margin-left:0px;" src="../Dashboard/img/rizallogo.png" class="szlogo">Barangay Rizal Guagua <br>Pampanga </a>
			</span> <span><i class='bx bx-menu toggle-sidebar' ></i></span>
			
        
        <form action="#">
            <div class="form-group">
                
            </div>
        <!-- NOTIFIVATION -->
        </form>
        <a href="#" class="nav-link">
            
        </a>
        <!-- MESSAGE -->
        <a href="#" class="nav-link">
            
        </a>
        <!-- PROFILE -->
        <span class="divider"></span>
        <div class="profile">
            <img src="../upload/<?= $row['image']?>" alt="">
            <ul class="profile-link">
                
            <li><form action="../login/logout-process.php" method="post"><button style="background-color:#42b3c2;color:white; margin:10px; padding-top:5px; padding-bottom:5px;  border-color:#42b3c2;  border-radius:10px; width:87%;" type="submit" style="width:90%;padding:5px;right:5px;    margin: auto;
                    margin-left: 5px;">Logout</button></form></li>
            </ul>
        </div>
    </nav>
</head>
<body>
    <main>
        <div class="container">
            <div class="main-body">
        <h1 class="title">Edit Profile</h1>
        <ul class="breadcrumbs">
            <li><a href="../Dashboard/user-side.php" >Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Edit Profile</a></li>
        </ul>
        <body>
        
        <div class="rov">
        <div class="col-lg-4">
        <div class="card">
        <div class="card-body">
        <div class="d-flex flex-column align-items-center text-center">
        <img src="../upload/<?= $row['image']?>"  alt="User" class="rounded-circle1" width="110">
        <div class="mt-3">
        <h4><?=$row['username'];?></h4>
        <p class="text-secondary mb-1"><?=$row['usertype'];?></p>
        <p class="text-muted font-size-sm"><?=$row['gender'];?></p>
        <p class="text-muted font-size-sm"><?=$row['civilstatus'];?></p>
        </div>
        </div>
        
        </div>
        </div>
        </div>
       
        <div class="col-lg-8">
        <div class="card">
        <div class="card-body">
       <div class="rov mb-3">
        <div class="col-sm-3">
        <form action="edit-process.php" method="post" enctype="multipart/form-data">
             <h6 class="mb-0">First Name</h6>  </div>
        <div class="col-sm-9 text-secondary">
        <input type="text" name="fname" class="form-control" value="<?=$row['fname'];?>">
        </div>
        </div>
     
      <div>   <div class="rov mb-3">
        <div class="col-sm-3">
        <form action="edit-process.php" method="post" enctype="multipart/form-data">
             <h6 class="mb-0">Middle Name</h6>  </div>
        <div class="col-sm-9 text-secondary">
        <input type="text" name="mname" class="form-control" value=" <?=$row['mname'];?>">
        </div>
        </div>
      </div>
      <div>   <div class="rov mb-3">
        <div class="col-sm-3">
        <form action="edit-process.php" method="post" enctype="multipart/form-data">
             <h6 class="mb-0">Last Name</h6>  </div>
        <div class="col-sm-9 text-secondary">
        <input type="text" name="lname" class="form-control" value="<?=$row['lname'];?>">
        </div>
        </div>
      </div>
           <?php
            if(isset($_SESSION['message'])){
                ?>
                <div id="alert"><?php echo $_SESSION['message']; 
                                  unset($_SESSION['message'])?></div>
                <?php
            }
            ?>
        
        
        <div class="rov mb-3">
        <div class="col-sm-3">
        <h6 class="mb-0">Email</h6>
        </div>
        <div class="col-sm-9 text-secondary">
        <input type="text" class="form-control" name="email" value="<?=$row['email'];?>" disabled>
        </div>
        </div>
        
        <div class="rov mb-3">
        <div class="col-sm-3">
        <h6 class="mb-0">Mobile</h6>
        </div>
        <div class="col-sm-9 text-secondary">
        <input type="text" class="form-control" name="mobileno" value="<?=$row['mobileno'];?>">
        </div>
        </div>
        <div class="rov mb-3">
        <div class="col-sm-3">
        <h6 class="mb-0">Address</h6>
        </div>
        <div class="col-sm-9 text-secondary">
        <input type="text" class="form-control"name="address" value="<?=$row['address'];?>">
        </div>
        </div>
        <div class="rov mb-3">
        <div class="col-sm-3">
        <h6 class="mb-0">Occupation</h6>
        </div>
        <div class="col-sm-9 text-secondary">
        <input type="text" class="form-control"name="occupation" value="<?=$row['occupation'];?>">
        </div>
        </div>
        <div class="rov mb-3">
        <div class="col-sm-3">
        <h6 class="mb-0">Civil Status</h6>
        </div>
        <div class="col-sm-9 text-secondary">
        <input type="text" class="form-control"name="civilstatus" value="<?=$row['civilstatus'];?>">
        </div>
        </div>
        <div class="rov mb-3">
        <div class="col-sm-3">
        <h6 class="mb-0">Religion</h6>
        </div>
        <div class="col-sm-9 text-secondary">
        <input type="text" class="form-control"name="relegion" value="<?=$row['relegion'];?>">
        </div>
        </div>
        <div class="rov mb-3">
        <div class="col-sm-3">
        <h6 class="mb-0">Birth Date</h6>
        </div>
        <div class="col-sm-9 text-secondary">
        <input type="date" class="form-control"name="birthdate" value="<?=$row['birthdate'];?>">
        </div>
        </div>
        <div class="rov mb-3">
        <div class="col-sm-3">
        <h6 class="mb-0">Gender</h6>
        </div>
        <div class="col-sm-9 text-secondary">
        <input type="text" class="form-control"name="gender" value="<?=$row['gender'];?>">
        </div>
        </div>
       
        <div class="rov mb-3">
        <div class="col-sm-3">
        <h6 class="mb-0">Upload Profile Picture</h6>
        </div>
        <div class="col-sm-9 text-secondary">
        <input type="file" class="form-control"name="myimage" value="../upload/<?= $row['image']?>">
        </div>
        </div>
        
    


        <div class="rov">
        <div class="col-sm-3"></div>
        <div class="col-sm-9 text-secondary">
        <button style="background-color:#42b3c2:hover { color: red; }" type="submit" class="btn btn-primary px-4" name="submit">Save Changes</button>
        
        </div>
        </div>
        </div>
        </div>
        </form>
        
        <script src="https://code.jquery.com/jquery-1.10.2.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/js/bootstrap.bundle.min.js"></script>
        <script type="text/javascript">
            
        </script>
        </main>
        </body>
	<!-- FOOTER -->
<footer  style=" background-color:#42b3c2;color:white; padding: 40px;" >
        <div class="container" style="text-align: center;">
            <div class="row">
              
 
                <div class="footer-col">
                    <h4>Contact Us</h4>
                    <ul >
                       
                     <li><a style="color: white;" href="#">brgyrizalguaguapampanga@gmail.com</a></li>
					 <li><a style="color: white;" href="#">Barangay Rizal Guagua, Pampanga</a></li>
                     <li><a style="color: white;" href="#">#09959008571</a></li>
                    </ul>
                </div>
 
    
            
 
            </div>
 
         <div class="box__copyright">
             <hr><br>
             <p> Guagua InfoSys .© 2024 All rights reserved.</p>
         </div>
 
        </div>
   </footer>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="../Dashboard/script.js"></script>
<script src="../Dashboard/settings.js"></script>

</body>
</html>