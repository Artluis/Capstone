<?php include '../login/conn.php';
session_start();
if(!isset($_SESSION["email"])){
    header("Location:../login/login.php");
}
function checkUserRole() {
    if (isset($_SESSION["usertype"])) {
       
        if ($_SESSION["usertype"] === "admin") {
 
        } else {
            header("Location: ../login/login.php");
			session_unset();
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
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
	<link rel="stylesheet" href="style.css">
	<link rel="stylesheet" href="setting.css">
	<link rel="stylesheet" href="loghistory.css">
	 <link
      rel="icon"
      type="image/png"
      sizes="192x192"
      href="/Logo2.jpg"
    />

	<title>Barangay Rizal Guagua</title>
	<style> 
	#sidebar .side-menu a {
	
	color:black;
}
	
	#sidebar .side-menu > li > a:hover {
	background:#0b5761;
	color:white;
}
	
	.post {
            background-color: #ffffffde;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            padding: 5px;
            margin-left: 17%;
			margin-right: 17%;
        }
        .post-header {
            display: flex;
            align-items: center;
        }
        .post-header img {
            border-radius: 50%;
            margin-right: 10px;
        }
        .post-header .poster-name {
            font-weight: bold;
        }
        .post-image {
            margin: 20px 0;
			
        }
        .post-image img {
            max-width: 300px;
			background-color: #ffffffde;
            border-radius: 10px;
        }
        .post-caption {
            margin: 10px 0;
        }
        .post-date {
            color: #888;
            font-size: 0.9em;
        }
		.postimg {height:300px;
			background-color: #ffffffde;
		width: 300px;}

	
		a{color: black;}

	.rnrheader  { 
		margin-top: -20px;
		margin-left: -20px;
		margin-right: -20px;
background-color: #42b3c2;
border-top-right-radius:7px; 
border-top-left-radius:7px; 
color: white;
padding:5px;

}

.admindashdiv{padding-top:0px; padding-left:0px;padding-right:0px;}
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
	.adcard {height: 150px; width:150px; 
        box-shadow: 4px 4px 5px rgba(0, 0, 0, 0.3);
    border-radius: 10px;  transition: background-color 0.8s ease, transform 0.8s ease;
    }
    .adcard:hover{
        transform: scale(1.15);
       transition: 1s;
        box-shadow: 1px 5px 5px 7px  rgba(173, 246, 250, 0.5);
        
    }
	.card{height: 280px;width: 300px;}
	.aa{background-color:#42b3c2;color:white;}
	.main-skills .card {padding:0;}
	a:hover{cursor: pointer;}
	.post-image-container{text-align: center ; background-color: #ffffffde;}

	main {
    background: url(../logobg2.png);
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed; /* Makes the background fixed */
    background-position:right ; /* Center the image */
    
}
.statusbtn0 {padding:5px;}
.statusbtn1 {padding:5px;}
a .editbtn {padding:5px;}

a.statusbtn0 {
    background-color:#2ac82a;
}

a.statusbtn0:hover {
    background-color: #055212;
}
a.statusbtn1 {
    background-color: red;
}

a.statusbtn1:hover {
    background-color: #710707;
}


.main-skills .card{
	background: white;
  }
  
a.addbtn:hover {
    background-color: #3c7b83;
}
main .data .content-data {
    background-color:white;
    
    #sidebar .side-menu > li > a:hover {
    background: #0b5761;
}
  .notification {
            position: fixed;
            top: 20px;
            right: -300px; /* Start hidden off-screen */
            background-color: #f44336;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            z-index: 1000;
            transition: right 0.5s ease-in-out;
            display:none;
        }
#cursorinci:hover{cursor:pointer !important;}
        </style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">



</head>

<body >

	<!-- SIDEBAR -->
	<section id="sidebar">
		<a href="#" style="background-color:#6DC5D1;color:white;" class="brand"><i></i><img src="img/rizallogo.png" class="szlogo">Barangay Rizal Guagua Pampanga</a>
		<ul class="side-menu">
			<li><a  id="over" style="background-color:#42b3c2;color:white;" href="#" class="active" button onclick="toggleMainSections('main1')"><i><img src="img/bxs-dashboard.png" class="sz"></i> Dashboard</a></li>
			<li class="divider" data-text="main">Main</li>
			<li><a  id="over" style="background-color:#42b3c2;color:white;"  href="#" button onclick="toggleMainSections('main5')"><i><img src="img/LogHistory.png" class="sz"></i>Barangay Feed</a></li>
			<li><a  id="over" style="background-color:#42b3c2;color:white;" href="#"button onclick="toggleMainSections('main6')"><i><img src="img/accountmanagement.png" class="sz"></i>Account Management</a></li>
			<li><a  id="over" style="background-color:#42b3c2;color:white;" href="#"button onclick="toachat()" ><i><img style="height: 20px;"  src="img/email.png" class="sz" ></i>Messaging</a></li> <script>function toachat() {window.location.href = 'admin_chat.php';} </script>
			<li>
				<a  id="over" style="background-color:#42b3c2;color:white;" href="#" button onclick="toggleMainSections('main2')"><i><img src="img/detail-solid-24.png" class="sz"></i>About Us<i class='bx bx-chevron-right icon-right' ></i></a>
				<ul  id="over" style="background-color:#F0F8FF;color:black;" class="side-dropdown">
					<li><a  id="over" href="#ovrvw">Overview</a></li>
					<li><a  id="over" href="#abtus">About Us</a></li>
					<li><a  id="over" href="#fqs">FAQS</a></li>
					
				</ul>
			</li>
			<li>
				<a  id="over" style="background-color:#42b3c2;color:white;" href="#" button onclick="toggleMainSections('main3')"><i><img src="img/bxs-lock.png" class="sz"></i> Privacy <i class='bx bx-chevron-right icon-right' ></i></a>
				<ul  id="over" style="background-color:#F0F8FF;color:black;" class="side-dropdown">
					<li><a  id="over" href="#pp">Privacy Policy</a></li>
					<li><a  id="over" href="#dp">Data Protection Policy</a></li>
					<li><a  id="over" href="#ts">Terms of Service</a></li>
				</ul>
			</li>
			<li  class="divider" data-text="Feedback">Feedback</li> <script>function adminrnr() {window.location.href = 'adminrnrpage.php';} </script>
			<li><a style="background-color:#42b3c2;color:white;" onclick="adminrnr()"><i><img style="height: 20px;" src="img/file.png" class="sz"></i>Barangay Rules<br>and Regulation</a></li>
			<li>
				<a style="background-color:#42b3c2;color:white;" onclick="officialspage()"><i><img  src="img/founder.png" class="sz"></i> Barangay Officials Chart<i class='bx bx-chevron' ></i></a>
			</li>
		</ul>
		
	</section>
	<!-- SIDEBAR -->

	<!-- NAVBAR -->
	<section id="content">
		<!-- NAVBAR -->
		<nav id="nami">
		<span style="border-right: 2px solid black; padding-right:38px;" ><a href="#" class="brand" style="font-weight:1000; font-size:smaller; background-color:#42b3c2;color:white;"><img style="height: 40px;width:40px; float:left; margin-left:0px;" src="img/rizallogo.png" class="szlogo">Barangay Rizal Guagua <br>Pampanga </a>
		</span> <span><i class='bx bx-menu toggle-sidebar' ></i></span>
		
		
		<span>	 




</span>
			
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





<span><div id="doc-notification-container"></div></span>
<span class="divider"></span>
			
			
			
			



			<div class="profile">
				<img src="../upload/<?= $row['image']?>" alt="">
				<ul style="border-radius: 20px;" style="background-color:#42b3c2;" class="profile-link">
					<li><a style="background-color:#42b3c2;color:white; margin:10px; border-radius:10px;" href="../profile/adminprofile.php"><i class='bx bxs-user-circle icon' ></i> Profile</a></li>
					<li><form action="../login/logout-process.php" method="post"><button class="#"type="submit" style="background-color:#42b3c2;color:white; margin:10px;border-radius:10px; width:87%;">Logout</button></form></li>
				</ul>
			</div>
		</nav>
		<!-- NAVBAR -->
		<!-- Unique Features -->
  <div id="notification-container"></div>


<!-- no reload

<?php
/*
include '../login/conn.php';


$sql = "SELECT COUNT(*) AS unnotified_count FROM posts WHERE notified = 0";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);


if ($row['unnotified_count'] > 0) {
    echo '<div onclick="adminincident()" style="background-color:#ec284a ; padding:15px; width:500px; margin-left:25%; font-size:x-large; border-radius:20px; text-align:center; position:absolute; z-index:1000; box-shadow: 0 0 50px 15px #EA1136;" id="notification" class="notification">New Incident Report Submitted!</div><audio id="notificationSound" src="sound.mp3" preload="auto"></audio>
';


}*/
?>

-->

		<!-- MAIN -->
        <div class="unique-features"  id="main1">
		<main >
			
			
<script> 
function course() {window.location.href = '../Community/aduser.php';}
function resreq() {window.location.href = '../Community/requestpaperadmin.php';}
function chartspage() {window.location.href = '../Adminchart/chartspage.php';} 
function adminfeedback() {window.location.href = '../Community/adminfeedback.php';} 
function adminincident() {window.location.href = '../Community/adminincident.php';} 
function officialspage() { window.location.href = '../Dashboard/officials.php';}
</script>


			<h1 class="title">Dashboard</h1>
			<ul class="breadcrumbs">
				<li><a href="#">Home</a></li>
				<li class="divider">/</li>
				<li><a href="#" class="active">Dashboard</a></li>
			</ul>
			<div class="bodyHeader">
            </div>
			<div class="main-skills">
			<div  class="card admindashdiv">
				<h4  class="rnrheader" style="width:100%; margin-left:0px; margin-top:0px;">Barangay Information</h4>
				  <img  onclick="chartspage()" src="img/pie.png" class="fas adcard">
				  <label>View Barangay Rizal's Relevant Information</label>
				</img>
				
				</div>
				<div class="card admindashdiv">
				<h4  class="rnrheader" style="width:100%; margin-left:0px; margin-top:0px;">Resident Record Management</h4>
				  <img   onclick="course()" src="img/group.png" class="fas adcard">
				 
				  <label>Manage and View List of Residents</label>
				
				</div>
				<div  class="card admindashdiv">
				<h4  class="rnrheader" style="width:100%; margin-left:0px; margin-top:0px;">Manage Resident Request</h4>
				  <img   onclick="docreq()" src="img/docurequest.png" class="fas adcard"><br>
				  <label>Manage and Respond to Residents' Requests</label>
				  <!--  doqreq notification  -->
				<script>
    function docreq() {
        // Mark document requests as notified before navigating
        var xhr = new XMLHttpRequest();
        xhr.open('GET', 'mark_doc_as_notified.php', true);
        
        xhr.onload = function() {
            if (xhr.status === 200) {
                console.log("Document requests marked as viewed.");
                window.location.href = '../Community/requestpaperadmin.php'; // Redirect after marking as viewed
            } else {
                console.error("Error marking document requests as viewed.");
            }
        };
        
        xhr.onerror = function() {
            console.error("AJAX request failed.");
        };

        xhr.send();
    }
</script>
<script>
		    function checkDocNotifications() {
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'check_doc_notifications.php?t=' + new Date().getTime(), true);

    xhr.onload = function() {
        if (xhr.status === 200) {
            var responseText = xhr.responseText.trim();

            if (responseText !== '') {
                var notificationContainer = document.getElementById('doc-notification-container');

                if (!notificationContainer) {
                    notificationContainer = document.createElement('div');
                    notificationContainer.id = 'doc-notification-container';
                    document.body.appendChild(notificationContainer);
                }

                notificationContainer.innerHTML = responseText;

                var notificationSound = document.getElementById('docNotificationSound');
                if (notificationSound) {
                    notificationSound.play();
                }

                var notification = document.getElementById('doc-notification');
                if (notification) {
                    notification.addEventListener('click', markDocNotificationAsNotified);
                }
            }
        }
    };

    xhr.onerror = function() {
        console.error("AJAX request failed.");
    };

    xhr.send();
}

function markDocNotificationAsNotified() {
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'mark_doc_as_notified.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function() {
        if (xhr.status === 200) {
            console.log('Document requests marked as notified.');
            var notificationContainer = document.getElementById('doc-notification-container');
            if (notificationContainer) {
                notificationContainer.innerHTML = '';
            }
        }
    };

    xhr.send();
}

setInterval(checkDocNotifications, 5000);

		</script>
<!--	 -->
	
				
				
				
				</div></div>
				<div  class="main-skills" style="margin-bottom: -20px;">

				<div class="card admindashdiv">
				<h4  class="rnrheader" style="width:100%; margin-left:0px; margin-top:0px;">Announcement posting</h4>
				  <img  onclick="communityadmin()"  src="img/ann.png" class="fas adcard">
				  <label>Post Different Types of <br> Announcements for the Residents</label>
				
				</div>
			<div class="card admindashdiv">
    <h4 class="rnrheader" style="width:100%; margin-left:0px; margin-top:0px;">Incident Reports</h4>
    <img onclick="adminincident()" src="img/incident.png" class="fas adcard">
  
  <script>
function checkNotifications() {
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'check_notifications.php?t=' + new Date().getTime(), true); // Cache-busting

    xhr.onload = function() {
        if (xhr.status === 200) {
            var responseText = xhr.responseText.trim();

            if (responseText !== '') {
                var notificationContainer = document.getElementById('notification-container');

                if (!notificationContainer) {
                    notificationContainer = document.createElement('div');
                    notificationContainer.id = 'notification-container';
                    document.body.appendChild(notificationContainer);
                }

                notificationContainer.innerHTML = responseText;

                // Play notification sound
                var notificationSound = document.getElementById('notificationSound');
                if (notificationSound) {
                    notificationSound.play();
                }

                // Add click event to mark as viewed
                var notification = document.getElementById('notification');
                if (notification) {
                    notification.addEventListener('click', markNotificationAsViewed);
                }
            }
        }
    };

    xhr.onerror = function() {
        console.error("AJAX request failed.");
    };

    xhr.send();
}

function markNotificationAsViewed() {
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'mark_as_viewed.php', true); // Endpoint to mark as viewed
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function() {
        if (xhr.status === 200) {
            console.log('Notification marked as viewed.');
            var notificationContainer = document.getElementById('notification-container');
            if (notificationContainer) {
                notificationContainer.innerHTML = ''; // Remove notification from UI
            }
        }
    };

    xhr.send('action=viewed'); // Send data to mark notification
}

// Check for notifications every 5 seconds
setInterval(checkNotifications, 5000);


</script>
  
 <!-- 
 <script>function checkNotifications() {
    console.log("Checking for notifications...");

    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'check_notif.php?t=' + new Date().getTime(), true); // Cache-busting
    xhr.onload = function () {
        if (xhr.status === 200) {
            var response = JSON.parse(xhr.responseText);
            console.log("Notifications:", response);

            // Handle incident notifications
            if (response.incidents > 0) {
                showIncidentNotification();
            }

            // Handle document notifications
            if (response.docs > 0) {
                showDocNotification();
            }
        } else {
            console.error("Error checking notifications.");
        }
    };
    xhr.send();
}

function showIncidentNotification() {
    var incidentNotif = document.getElementById("incident-notification");
    if (!incidentNotif) {
        incidentNotif = document.createElement('div');
        incidentNotif.id = "incident-notification";
        incidentNotif.className = "notification";
        incidentNotif.innerHTML = "New Incident Report!";
        document.body.appendChild(incidentNotif);
    }
    incidentNotif.style.display = 'block';
}

function showDocNotification() {
    var docNotif = document.getElementById("doc-notification");
    if (!docNotif) {
        docNotif = document.createElement('div');
        docNotif.id = "doc-notification";
        docNotif.className = "notification";
        docNotif.innerHTML = "New Document Request!";
        document.body.appendChild(docNotif);
    }
    docNotif.style.display = 'block';
}

// Check every 5 seconds
setInterval(checkNotifications, 5000);
</script>
-->




  
    <label>View Latest Incident Reports<br> from the Residents</label>
</div>

<script>
    function adminincident() {
        // Mark reports as notified before navigating
        var xhr = new XMLHttpRequest();
        xhr.open('GET', 'mark_as_notified.php', true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                console.log("Reports marked as notified.");
               window.location.href = '../Community/adminincident.php';// Redirect to the reports page
            } else {
                console.error("Error marking reports as notified.");
            }
        };
        xhr.send();
    }
</script>

				<div  class="card admindashdiv">
				<h4  class="rnrheader" style="width:100%; margin-left:0px; margin-top:0px;">User Feedback</h4>
				  <img onclick="adminfeedback()"  src="img/ufeedback.png" class="fas adcard">
				  <label>View Users Feedback data and chart</label>
				 
	  



				
				</div>
			  </div> 
             				
			</div>
<!-- MAIN
				
				 -->
			 
			    </div>
			  

		 </main>
        </div>

<!--ABOUT US -->
        <div class="unique-features"  id="main2">
		<main >
                <h1 class="title">About Us</h1>
				<ul class="breadcrumbs">
                    <li><a href="#" onclick="toggleMainSections('main1')">Home</a></li>
					<li class="divider">/</li>
					<li><a href="#" class="active">About Us</a></li>
                </ul>
				<div style="background-color:#42b3c2;" class="bodyHeader">
            </div>
                <div id="ovrvw" class="data">
                    <div class="content-data">
                        <div class="head">
                            <h3 class="rnrheader" style="width:110%;">Overview</h>
                        </div>
						Our proposed cloud-based information management system is designed to transform service delivery in barangays by enhancing community engagement and streamlining operations. With features like community awareness campaigns, advanced data analytics, donation drive support, and improved communication channels, this system aims to bridge the gap between residents and barangay officials. It adheres to ISO 25010 standards, ensuring a user-friendly and reliable experience.
<br><br>
The system offers residents easy online access to essential services, fostering better communication and engagement with local officials. It equips barangay leaders with data-driven insights for more informed decision-making and efficient policy planning. Timely updates and announcements can be shared effortlessly, keeping the community well-informed.
<br><br>
Security is a top priority, with strict access controls and regular data backups to protect sensitive information and maintain operational transparency. The system centralizes access to vital services and includes a secure administrative portal for managing requests and records. While the system offers numerous advantages, it also recognizes the need for hybrid processes to accommodate residents with limited technological access, particularly for services requiring physical documentation. <br><br>

</div>
				</div>

				<div id="abtus" class="data">
                    <div class="content-data">
                        <div class="head">
                            <h3 class="rnrheader" style="width:110%;">About Us</h>
                        </div>
						<p>Welcome to the official website of Municipality of Guagua! Our Cloud Based Management System (CBMS) is design to serve the community by using modern technology to streamline and improve local government. We want to create a connected, transparent, and efficient atmosphere in which every person feels prioritize and heard. <br><br><br>

• Mission<br><br>
Our goal is to empower all Barangays within the Municipality of Guagua by providing simple access to basic services, maintaining transparent government, and advocating participation in the community. We want to build a harmonious and progressive community in which everyone may live peacefully. <br><br><br>

• Vision<br><br>
Our vision is to be an example of successful and fair local government. We want to use creative solutions to meet community needs, improve public service delivery, and create  a resilient and environmentally friendly community.<br><br><br>

• What we do:<br><br>
Citizen Services: Our System provides quick and easy access to a variety of citizen services, including document requests, complaints reporting and ordinances of the community.<br><br><br>

• Community Engagement: We urge residents to actively participate through frequent updates, and feedback methods.<br><br><br>

•Transparent Governance: Our technology promotes transparency by giving real-time information on barangay projects, budgets, and public meetings.<br><br><br>

• Efficient Management: We employ innovative techniques to manage, ensuring that services are provided successfully and on time.<br><br><br>


Our Team<br><br>
The team works constantly to guarantee the prosperity of our community. We strongly believe that cooperation, creativity, and accountability are the foundations of our government.<br><br><br>
</p> </div>
				</div>

				<div id="fqs" class="data">
                    <div class="content-data">
                        <div class="head">
                            <h3 class="rnrheader" style="width:110%;">FAQS</h>
                        </div>
						<p>
						<br><strong>Can I add more information on my profile?</strong><br>
    Yes, just go to your account profile. Click the edit button and then you can add the information you want to insert. After that, you can now click the save button, and it will automatically update your information in your account.
</p>

<p>
<br>  <strong>How can I request certification?</strong><br>
    Go to barangay services and click "Document request." Click the Request button, and then you can see the list of certifications that you can request. After you click the certification that you want to request, proceed to the following fill-out form and then click the submit request. Then provide the following that the system will show based on the chosen type of document. You will be notified through your email or contact number.
</p>

<p>
<br> <strong>Where can I pick up or claim my certification request?</strong><br>
    Claim it at the designated barangay office.
</p>

<p>
<br>  <strong>What are the available service hours at the municipality office?</strong><br>
    8 am in the morning till 5 pm in the afternoon.
</p>

<p>
<br>  <strong>Where can I see the following events?</strong><br>
    Click the Barangay Feed on the left side, and it will show you the list of the events in the community.
</p>

<p>
<br>  <strong>How can I get notifications about my account?</strong><br>
    Click on the profile. Make sure you input your contact number or email address. Allow the site to send you notifications. The system will automatically send you a notification once your request is approved.
</p>

<p>
<br> <strong>How to submit a report?</strong><br>
    Click on Barangay services, then click Submit Reports. Then choose the type of report based on the options. Then provide additional information and an image.
</p>

<p>
<br>  <strong>Where can I send my feedback about suggesting improvements, services, etc.?</strong><br>
    Click on Barangay services, then click Feedback. Rate each attribute from 1 to 5 stars. Add additional information in the text box.
</p>
                    </div>
				</div>

             </main>
            </div>

<!--PRIVACY-->

<div class="unique-features" id="main3">
<main>
		<h1 class="title">Privacy</h1>
		<ul class="breadcrumbs">
                    <li><a href="#" onclick="toggleMainSections('main1')">Home</a></li>
					<li class="divider">/</li>
					<li><a href="#" class="active">Privacy</a></li>
                </ul>
		<div  style="background-color:#42b3c2;" class="bodyHeader">
            </div>
		<div id="pp" class="data">
			<div class="content-data">
				<div class="head">
					<h3 class="rnrheader" style="width:110%;">Privacy Policy</h>
				</div>

				<p>
    Welcome to our [cloud-based information system]. The Privacy Policy illustrates our commitment to protecting your personal information, as well as your rights concerning the data we collect, use, and retain when you use our cloud-based information system website. By using our services, you consent to the terms of this Privacy Policy.
</p>

<p>
<br> <strong>Information We Collect</strong><br>
    We collect various types of data and information to provide and improve our services:
</p>

<p>
<br> <strong>Personal Information</strong><br>
    • Account Information: When you create an account, we collect your name, email address, phone number, and other necessary details.<br>
    • Payment Information: For paid services, we collect payment information such as credit card details, billing address, and transaction history.
</p>

<p>
<br> <strong>Non-Personal Information</strong><br>
    • Usage Data: We collect information about your interaction with our website, including pages visited, links clicked, and other usage details.<br>
    • Log Data: Our servers automatically collect log data, including your IP address, browser type, operating system, and access times.<br>
    • Cookies and Tracking Technologies: We use cookies, web beacons, and similar technologies to collect data about your browsing activities and preferences.
</p>

<p>
<br><strong>How We Use Your Information</strong><br>
    We use the collected information for various purposes:<br>
    • To Provide Services: To create and manage your account, process transactions, and provide customer support.<br>
    • To Improve Services: To analyze usage trends, improve website functionality, and enhance user experience.<br>
    • To Communicate: To send you updates, newsletters, marketing materials, and other information that may be of interest to you.<br>
    • To Ensure Security: To protect our website from fraud, abuse, and other illegal activities.<br>
    • To Comply with Legal Obligations: To comply with applicable laws, regulations, and legal processes.
</p>

<p>
<br> <strong>Sharing Your Information</strong><br>
    We may share your information with:<br>
    • Service Providers: Third-party vendors who assist us in providing our services, such as payment processors, hosting providers, and customer support.<br>
    • Business Partners: Partners with whom we collaborate to offer joint services or promotions.<br>
    • Legal Authorities: Law enforcement or other government authorities when required by law or to protect our rights, safety, and property.
</p>

<p>
<br> <strong>Data Security</strong><br>
    We implement appropriate technical and organizational measures to protect your personal information from unauthorized access, alteration, disclosure, or destruction. However, no method of transmission over the internet or electronic storage is 100% secure.
</p>

<p>
<br> <strong>Data Retention</strong><br>
    We retain your personal information only as long as necessary to fulfill the purposes for which it was collected and to comply with legal obligations.
</p>

<p>
<br><strong>Your Rights</strong><br>
    You have the following rights regarding your personal information:<br>
    • Access and Update: You can access and update your personal information by logging into your account.<br>
    • Delete: You can request the deletion of your personal information, subject to certain legal obligations.<br>
    • Opt-Out: You can opt-out of receiving marketing communications by following the unsubscribe instructions in the emails we send.
</p>

<p>
<br> <strong>Children's Privacy</strong><br>
    Our services are not intended for children under the age of 13. We do not knowingly collect personal information from children under 13. If we become aware that a child under 13 has provided us with personal information, we will take steps to delete it.
</p>

				</div>
		</div>

		<div id="dp" class="data">
			<div class="content-data">
				<div class="head">
					<h3 class="rnrheader" style="width:110%;">Data Protection Policy</h>
				</div>
				
				<p>
    <strong><br>Data Protection Policy<br></strong><br>
    Data Policy will explain how we collect the personal data that is necessary for its functions, use, and securing the data information. The main objective is to establish and maintain sufficient security and keep the users' data safe from breaches.
</p>

<p>
    <strong><br>Sensitive Information<br></strong><br>
    Sensitive Information must be protected. We will implement robust data security measures to protect personal data from unauthorized access, loss, or data breaches. Each user is required to comply with the data information policies.
</p>

<p>
    <br>When you create an account, we may collect some of your personal information.<br>
    Cloud-Based Barangay Information Management System in the Barangay, it's important to use data protection laws to ensure the privacy and security of personal information. The primary legislation governing data protection in the Philippines is the Data Privacy Act of 2012 (Republic Act No. 10173).
</p>

<p>
    <br>Our team will ensure that personal information will be secure and protected from unauthorized access. We will also establish and maintain the security.<br>
    This policy serves as a framework for safeguarding personal and sensitive information, ensuring that data handling practices comply with legal and ethical standards.
</p>

<p>
    <strong><br>Data Protection Policy Explanation<br></strong><br>
    Data Protection Policy will be explained to the users and will begin with a clear statement of purpose, explaining why data protection is essential and how the policy aims to achieve it.
</p>

<p>
    <strong><br>Data Collection<br></strong><br>
    Data Protection Policy is based on the principle of data minimization, which dictates that only the data needed for specific purposes should be collected. The policy should detail how data is gathered, ensuring that consent is obtained from users where required.
</p>

<p>
    <strong><br>Data Security<br></strong><br>
    The policy must address data security measures to protect users against unauthorized access, loss, or theft.
</p>

<p>
    <strong><br>Data Access<br></strong><br>
    Data Protection Policy ensures that users' rights regarding their personal data are respected and secure. Users have the right to access, correct, or delete their information.
</p>

<p>
    <strong><br>Incident Response<br></strong><br>
    The policy should include an incident response plan in case of a data breach or security incident. This plan should cover notification procedures, both to admin and to affected users. Compliance with Data Protection laws, such as Republic Act No. 10173, otherwise known as the Data Privacy Act of 2012 (DPA), is essential.
</p>
			</div>
		</div>

		<div id="ts" class="data">
			<div class="content-data">
				<div class="head">
					<h3 class="rnrheader" style="width:110%;">Terms of Service</h3>
				</div>
				<p><br><strong>1. Terms</strong></p>
<p>By accessing this Website, you agree to be bound by these Terms and Conditions of Use and acknowledge that you are responsible for compliance with any applicable local laws. If you disagree with any of these terms, you are prohibited from using this site. The materials on this Website are protected by copyright and trademark law.</p>

<p><br><strong>2. Use License</strong></p>
<p>You are granted permission to temporarily download one copy of the materials on the Community-Based Management System (CBMS) Website for personal, non-commercial, and transitory viewing only. This license does not transfer title to you, and under this license, you may not:</p>
<p>• Modify or copy the materials;<br>
• Use the materials for any commercial purpose or public display;<br>
• Attempt to reverse engineer any software on the CBMS Website;<br>
• Remove any copyright or other proprietary notations from the materials;<br>
• Transfer the materials to another person or mirror the materials on any other server.</p>
<p>Violation of any of these restrictions may result in termination of your license. Upon termination, you must destroy any downloaded materials in your possession, whether in printed or electronic format.</p>

<p><br><strong>3. Disclaimer</strong></p>
<p>The materials on the CBMS Website are provided "as is." The CBMS makes no warranties, express or implied, and disclaims all other warranties. Additionally, the CBMS does not make any representations regarding the accuracy or reliability of the use of the materials on its Website or related to any sites linked to this Website.</p>

<p><br><strong>4. Limitations</strong></p>
<p>The CBMS or its suppliers will not be liable for any damages arising from the use or inability to use the materials on the CBMS Website, even if the CBMS or an authorized representative has been notified of the possibility of such damage. Some jurisdictions do not allow limitations on implied warranties or limitations of liability for incidental damages, so these limitations may not apply to you.</p>

<p><br><strong>5. Revisions and Errata</strong></p>
<p>The materials on the CBMS Website may include technical, typographical, or photographic errors. The CBMS does not guarantee that any materials on its Website are accurate, complete, or current. The CBMS may change the materials on its Website at any time without notice and does not commit to updating the materials.</p>

<p><br><strong>6. Links</strong></p>
<p>The CBMS has not reviewed all sites linked to its Website and is not responsible for the content of any linked site. The inclusion of any link does not imply endorsement by the CBMS of the site. Use of any linked website is at the user’s own risk.</p>

<p><br><strong>7. Site Terms of Use Modifications</strong></p>
<p>The CBMS may revise these Terms of Use at any time without prior notice. By using this Website, you agree to be bound by the current version of these Terms and Conditions of Use.</p>

<p><br><strong>8. Your Privacy</strong></p>
<p>Please read our Privacy Policy.</p>

<p><br><strong>9. Governing Law</strong></p>
<p>Any claim related to the CBMS Website shall be governed by the laws of the Philippines, without regard to its conflict of law provisions.</p>
			</div>
		</div>
	 </main>
	</div>

	<div style="height: 700px;margin-top: 64px;" class="unique-features" id="main4">

		<main >
			<h1 class="title">Messaging</h1>
			<ul class="breadcrumbs">
                    <li><a href="#" onclick="toggleMainSections('main1')">Home</a></li>
					<li class="divider">/</li>
					<li><a href="#" class="active">Messaging</a></li>
                </ul>
				
                <div  style="background-color:#42b3c2;margin-top: -64px;" class="bodyHeader">
            </div>
			
            <script>function admin_chat() {window.location.href = 'admin_chat.php';} </script>
		
   
	
		 </main>
	</div>

<!--Audit Log-->

<div class="unique-features" id="main5">
	<main>
	<h1 class="title">Barangay Feed</h1>
		<ul class="breadcrumbs">
                    <li><a href="#" onclick="toggleMainSections('main1')">Home</a></li>
					<li class="divider">/</li>
					<li><a href="#" class="active">Barangay Feed</a></li>
                </ul>

        <div class="body">
		<div>
        <select class="filter-dropdown" id="filterDropdown" onchange="filterPosts()">
            <option value="">Show All</option>
            <option value="Events">Events</option>
            <option value="Acknowledgement">Acknowledgement</option>
            <option value="Barangay Activities">Barangay Activities</option>
            <option value="Barangay Update">Barangay Update</option>
        </select>
    </div>
    
    <div id="posts-container">
        <?php
        // Database connection
       $host = '34.143.199.190'; 
$dbname = 'it58';   
$username = 'root';       
$password = 'capstonedb';

        try {
            $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            $sql = "SELECT * FROM adminpost ORDER BY timestamp DESC";
            $result = $pdo->query($sql);

            if ($result->rowCount() > 0) {
                while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                    $postTime = strtotime($row["timestamp"]);
                    $formattedTime = date("F j, Y, g:i a", $postTime);

                    echo '<div style="padding: 0px 15px 15px 15px;" class="post" data-category="' . htmlspecialchars($row["post_type"]) . '">';
                    echo '<p style="padding:15px 5px 15px 5px; margin:0px -15px 0px -15px; border-top-left-radius:10px;border-top-right-radius:10px; background-color:#42b3c2;" class="poster-name">' . htmlspecialchars($row["name"]) . ' <span style="float:right;"> ' . $formattedTime . '</span></p>';
					echo '<div class="post-content">' . htmlspecialchars($row["post_type"]) . '</div>';
                    echo '<p class="post-caption">' . htmlspecialchars($row["description"]) . '</p>';
                    
                    // Check if an image is attached
                    if (!empty($row["image_path"])) {   
                        echo '<div style="background-color:#eeeeee;" class="post-image-container">';
                        echo '<img class="postimg" src="' . "../Community/" . htmlspecialchars($row["image_path"]) . '" alt="Posted Image">';
                        echo '</div>';
                    }
                    echo '</div>';
                }
            } else {
                echo "0 results";
            }
        } catch (PDOException $e) {
            die("Error: " . $e->getMessage());
        }
        ?>
    </div>

    <script>
        function filterPosts() {
            const dropdown = document.getElementById('filterDropdown');
            const category = dropdown.value;
            const posts = document.querySelectorAll('.post');
            posts.forEach(post => {
                if (category === '' || post.getAttribute('data-category') === category) {
                    post.style.display = 'block';
                } else {
                    post.style.display = 'none';
                }
            });
        }

        // Show all posts by default
        filterPosts();
    </script>


	 </main>
	 
</div>
<div class="unique-features" id="main6">
		<main  >
            <div class="bodyHeader">
            </div>
		<h1 id="ums"class="title">Account Management</h1>
		<ul class="breadcrumbs">
                    <li><a href="#" onclick="toggleMainSections('main1')">Home</a></li>
					<li class="divider">/</li>
					<li><a href="#" class="active">Account Management</a></li>
                </ul>
				<a class="addbtn" href='insert.php'>Add Users</a>
				<a class="addbtn" href='directives/uploadfile.php'>Manage Directives</a>
			<div style="margin-top:20px; "  >
			
				<div style="width:auto; height:auto; background-color:white; "  class="table-container"> <!-- edited table -->
				
					<table  style="font-size:12px;" class="table" > 
						<thead >
							<tr id="tableHeader" style="border:2px solid black;">
							<th >ID</th>
                      <th>Last Name</th>
                    <th>First Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Usertype</th>
                    <th >ACTIONS</th>
					<th>Status</th>
					<th>Proof of Residency</th>
							</tr>

							<?php
                
$sql = "SELECT * FROM users WHERE id != 14 ORDER BY id ASC";

$stmt = $pdo->query($sql);

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>
        <td style='font-size:12px;' align='center'>{$row['id']}</td>
        <td style='font-size:12px;' align='center'>{$row['lname']}</td>
        <td style='font-size:12px;' align='center'>{$row['fname']}</td>
        <td style='font-size:12px;' align='center'>{$row['user']}</td>
        <td style='font-size:12px;' align='center'>{$row['email']}</td>
        <td style='font-size:12px;' align='center'>{$row['status']}</td>
        <td style='font-size:12px;' align='center'>{$row['usertype']}</td>
        <td style='font-size:12px;' align='center'>
            <a style='padding:5px;' class='editbtn' href='edit.php?edit={$row['id']}'>EDIT</a><br><br>
            <a style='padding:5px;' class='editbtn' href='delete.php?delete={$row['id']}'>DELETE</a>
        </td>
        <td style='font-size:12px;' align='center'>";
        
    if ($row['activestatus'] == '0') {
        echo "<a style='padding:5px;' class='statusbtn1' href='enable.php?enable={$row['id']}'>DEACTIVATED</a>";
    } else {
        echo "<a style='padding:5px;' class='statusbtn0' href='disable.php?disable={$row['id']}'>ACTIVATED</a>";
    }

    echo "</td>";
$imageFullPath = '../login/' . $imagePath; 
    // New column for profile image
    $imagePath = $row['image_path'] ?? 'default-image.jpg'; // Use a default image if none is uploaded
    echo "<td style='font-size:12px;' align='center'>
    <img src='../login/$imagePath' alt='Profile Image' style='width:100px; height:100px; object-fit:cover; cursor:pointer;' onclick='openModal(this.src)'>
</td>
</tr>"; }
				?>
						</thead>
					</table>
				</div>
			</div>
	 </main>
	 
<div id="myModal" class="modal">
   
    
    
   
    <span class="close" onclick="closeModal()"> <span>   <div style="font-size:x-small; float:left;" id="caption"></div></span>&times;</span>
    <img class="modal-content" id="img01">
   
</div>


<style>
    /* The Modal (background) */
    .modal {
        display: none; 
        position: fixed; 
        z-index: 1; 
        padding-top: 100px;
        left: 0;
        top: 0;
        width: 80%; 
        height: 100%; 
        overflow: auto;
        background-color: rgb(0,0,0); 
        background-color: rgba(0,0,0,0.9); /* Black w/ opacity */
        margin-left:10%;
    }

    /* Modal Content */
    .modal-content {
        margin: auto;
        display: block;
        width: auto;
        max-width: 700px;
        height:400px;
    }

    /* Caption of the image */
    #caption {
        margin: auto;
        display: block;
        text-align: center;
        color: #ccc;
        padding: 10px 0;
        height: 150px;
    }

    /* The Close Button */
    .close {
        color: #ccc;
        float: right;
        font-size: 28px;
        font-weight: bold;
        margin-right:40px;
    }

    .close:hover,
    .close:focus {
        color: #f1f1f1;
        text-decoration: none;
        cursor: pointer;
    }
</style>

<script>
var modal = document.getElementById("myModal");

// Get the image and insert it inside the modal
function openModal(imgSrc) {
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    modal.style.display = "block";
    modalImg.src = imgSrc; // Set the src of the modal image
    captionText.innerHTML = "Click to close"; // Optional: You can set a caption
}

// When the user clicks on <span> (x), close the modal
function closeModal() {
    modal.style.display = "none";
}
</script>
</div>
<!-- 	 FOOTER -->


<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="script.js"></script>
<script src="settings.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>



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

		
</body>
</html>