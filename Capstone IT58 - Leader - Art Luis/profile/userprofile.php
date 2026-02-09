<?php
include '../login/conn.php';
session_start();
if(!isset($_SESSION["email"])){
    header("Location:login.php");
}
function checkUserRole() {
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

<style>


  .btn-info {
    background-color: #42b3c2;
    border-color: #42b3c2;
    color:white;
}
    .btn-info:hover {
    background-color: #0b5761;
    border-color: #0b5761;
    color:white;
}
	main {
    background: url(../logobg2.png);
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed; /* Makes the background fixed */
    background-position:right ; /* Center the image */
}
#userlog {display: none;}
    li{color:white;
    font-weight: bold;}


.thlog{width: 25%;}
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
    
    .card-body{
        background-color:white;
    }
   .cardd {
       background-color:white;
   }
 
</style>
<title>User Profile</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
 <link
      rel="icon"
      type="image/png"
      sizes="192x192"
      href="/Logo2.jpg"
    />
<link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="profile.css">
<link rel="stylesheet" href="../Dashboard/style.css">
	<link rel="stylesheet" href="../Dashboard/settings.js">
	<link rel="stylesheet" href="../Dashboard/loghistory.css">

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
<div   class="container">
<div  class="main-body" style="padding: 10px; font-size:smaller;" >

    <h1 class="title">User Profile</h1>
    <ul class="breadcrumbs">
        <li><a href="../Dashboard/user-side.php" onclick="">Home</a></li>
        <li class="divider">/</li>
        <li><a href="#" class="active">User Profile</a></li>
    </ul>



<div  class="rov gutters-sm" >
<div  class="col-md-4 mb-3"  >
<div   class="cardd" >
<div  class="card-body"  >
<div  style="background-color:  white;" class="d-flex flex-column align-items-center text-center">
<img src="../upload/<?= $row['image']?>" alt="user" class="rounded-circle1" width="150">
<div  class="mt-3">
<h4><?=$row['username'];?></h4>
<p class="text-secondary mb-1"><?=$row['usertype'];?></p><hr>
<p class="text-muted font-size-sm"><?=$row['gender'];?></p><hr>
<p class="text-muted font-size-sm"><?=$row['civilstatus'];?></p>
</div>
</div>
</div>
</div>
</div>

<div class="col-md-8">
<div style="height:97%;" class="card mb-3">
<div class="card-body">
<div class="rov">
<div class="col-sm-3">
<p class="mb-0">Full Name</p>
</div>
<div class="col-sm-9 text-secondary">
<input type="text" name="fullname" value="<?=$row['fname'];?> <?=$row['mname'];?>&nbsp;<?=$row['lname'];?>" disabled style="border:0;background:transparent">
</div>
</div>
<hr>
<div class="rov">
<div class="col-sm-3">
<p class="mb-0">Age</p>
</div>
<div class="col-sm-9 text-secondary">
<input type="text" name="age" value="<?php include 'age.php'; ?>" disabled style="border:0;background:transparent">
</div>
</div>
<hr>
<div class="rov">
<div class="col-sm-3">
<p class="mb-0">Birth Date</p>
</div>
<div class="col-sm-9 text-secondary">
<input type="date" name="birthdate" value="<?=$row['birthdate'];?>" disabled style="border:0;background:transparent">
</div>
</div>

<hr>
<div class="rov">
<div class="col-sm-3">
<p class="mb-0">Email</p>
</div>
<div class="col-sm-9 text-secondary">
<input type="text" name="email" value="<?=$row['email'];?>" disabled style="border:0;background:transparent">
</div>
</div>
<hr>
<div class="rov">
<div class="col-sm-3">
<p class="mb-0">Mobile</p>
</div>
<div class="col-sm-9 text-secondary">
<input type="text" name="mobileno" value="<?=$row['mobileno'];?>" disabled style="border:0;background:transparent">
</div>
</div>
<hr>
<div class="rov">
<div class="col-sm-3">
<p class="mb-0">Address</p>
</div>
<div class="col-sm-9 text-secondary">
<input type="text" name="address" value="<?=$row['address'];?>" disabled style="border:0;background:transparent">
</div>
</div>
<hr>
<div class="rov">
<div class="col-sm-3">
<p class="mb-0">Occupation</p>
</div>
<div class="col-sm-9 text-secondary">
<input type="text" name="occupation" value="<?=$row['occupation'];?>" disabled style="border:0;background:transparent">
</div>
</div>
<hr>
<div class="rov">
<div class="col-sm-3">
<p class="mb-0">Religion</p>
</div>
<div class="col-sm-9 text-secondary">
<input type="text" name="relegion" value="<?=$row['relegion'];?>" disabled style="border:0;background:transparent">
</div>
</div>
<hr>

<div class="rov">
<div class="col-sm-12">
<a class="btn btn-info "href="edituser-profile.php">Edit</a>
<div class=><?php
            if(isset($_SESSION['message'])){
                ?>
                <div class="alert"><?php echo $_SESSION['message']; 
                                  unset($_SESSION['message'])?></div>
                <?php
            }
            ?></div>
</div>
</div>
</div>
</div>

</div></div> <div class="card"  style="padding: 15px; margin-right:20px; background-color:white;" class="tabular--wrapper">
				<div class="table-container">
					
                <h1>Log History
                <img style="height: 39px; width:39px; float:left; margin-top:7px;background-color:white" src="img/LogHistory.png" class="sz">
                <button onclick="log_show()" style="border-style:none; background-color: #42b3c2; color: white;  float: right ; border-radius: 7px; font-size:21px; padding:10px;">Show</button>
                </h1>
                <script>
        function log_show() {
            var log = document.getElementById('userlog');
            var button = document.querySelector('h1 button');
            
            if (log.style.display === 'none' || log.style.display === '') {
                log.style.display = 'block';
                button.textContent = 'Hide';
            } else {
                log.style.display = 'none';
                button.textContent = 'Show';
            }
        }
    </script>
                <table  id="userlog" style="align-items:center;  margin-right:10px; " class="table"> 
						<thead >
							<tr id="tableHeader">
							<th class="thlog">Username</th>
							<th class="thlog">Action</th>
							<th class="thlog">Details</th>
							<th class="thlog">Date and Time</th>
							</tr>

							<?php
								$users=	$_SESSION['id'];
								$sql = "SELECT * FROM audit_log WHERE users_id = :userid ORDER BY timeDate DESC";
							$stmt = $pdo->prepare($sql);
							$stmt->bindParam(':userid', $users);
							$stmt->execute();

								while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
									echo "<tr>
											<td align='center' >{$row['username']}</td>
											<td  align='center'>{$row['action']}</td>
											<td align='center' >{$row['details']}</td>
											<td align='center' >{$row['timeDate']}</td>
										  </tr>";
								}
								?>
						</thead>
					</table>
				</div>
			</div>
        <!--new log -->
       



</main>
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