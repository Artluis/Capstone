<?php include '../login/conn.php';
session_start();
if(!isset($_SESSION["email"])){
    header("Location:../login/login.php");
	exit();
}
function checkUserRole() {
    if (isset($_SESSION["usertype"])) {

        if ($_SESSION["usertype"] === "admin") {
          
            return;

     
        } else if ($_SESSION["usertype"] === "user") {
            
          
            if (isset($_SESSION["activestatus"]) && $_SESSION["activestatus"] == 1) {
                return;
            } else {
				$_SESSION['message'] = "Account is either Deactivated or in the process of Verification for Residency. Contact Admin for further assistance.";
                header('location:../login/login.php');
            }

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

  $messages = json_decode(file_get_contents('messages.json'), true);

// Check for unread messages
$resident_email = $_SESSION['email'];
$hasUnreadMessages = false;

foreach ($messages['messages'] as $msg) {
    if ($msg['receiver_email'] === $resident_email && $msg['status'] === 'unread') {
        $hasUnreadMessages = true;
        break;
    }
}  

 ?>
<!DOCTYPE html>
<html lang="en">
<head>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A==" crossorigin="anonymous" referrerpolicy="no-referrer"
      />
      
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
	<title>Guagua Infosys</title>
	<style>
	body {
    background: url(../logobg2.png);
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed; /* Makes the background fixed */
    background-position:right ; /* Center the image */
}


	
	.post {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            padding: 20px;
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
		width: 300px;}

	#rules_reg{
		display: none;
	}
	.rnr {
            font-family: Arial, sans-serif;
            margin: 20px;
            line-height: 1.6;
        }
        .rnr h1, .rnr h2, .rnr h3 {
            color: #333;
        }
        .rnr h1 {
            text-align: center;
        }
        .rnr ul {
            list-style-type: none;
            padding: 0;
        }
        .rnr ul li {
            margin-bottom: 10px;
        }
        .rnr .section {
            margin-bottom: 20px;
        }
        .dropdown {
            cursor: pointer;
            margin-bottom: 10px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
        .dropdown-content {
            display: none;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #f1f1f1;
        }
        .dropdown:hover {
            background-color: #f1f1f1;
        }
		a{color: black;}

	.rnrheader  { 
		margin-top: -20px;margin-left: -20px;margin-right: -20px;
background-color: #42b3c2;
border-top-right-radius:7px; 
border-top-left-radius:7px; 
color: aliceblue;
padding:15px;
}
main .data .content-data {
    background-color:white;
}
#sidebar .side-menu a {

    color:black;
}

#sidebar .side-menu > li > a:hover {
	background:#0b5761;
	color:white;
}
.content-data{padding: 15px;}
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
	.servimg {height: 200px; width:200px;border-radius: 20px;}
	.servimg2 {height: 150px; width:150px;border-radius: 20px;  margin-top: 0px;}
	.card{height: 450px;}
	.aa{background-color:#42b3c2;color:white;}

	.main-skills .card{
		width: 35%;
		height: 40%;
		background-color: white;
	}
	.servimg2 {height: 150px; width:150px; 
        box-shadow: 4px 4px 5px rgba(0, 0, 0, 0.3);
    border-radius: 10px;  transition: background-color 0.8s ease, transform 0.8s ease;
    }
    .servimg2:hover{
        transform: scale(1.15);
       transition: 1s;
        box-shadow: 1px 5px 5px 7px  rgba(173, 246, 250, 0.5);
        
    }
	.servimg {height: 150px; width:150px; 
        box-shadow: 4px 4px 5px rgba(0, 0, 0, 0.3);
    border-radius: 10px;  transition: background-color 0.8s ease, transform 0.8s ease;
    }
    .servimg:hover{
        transform: scale(1.15);
       transition: 1s;
        box-shadow: 1px 5px 5px 7px  rgba(173, 246, 250, 0.5);
        
    }
.card{height: 400px;}
.post-image-container{text-align: center;}
iframe {
            border: none;
            width: 100%;
            height: 500px; /* Adjust the height as needed */
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        
   .notification-badge {
            background-color: red;
            color: white;
            border-radius: 50%;
            padding: 4px;
            font-size: 12px;
            position: relative;
            top: -17px;
            right: -50px;
        }
        
        
        
        </style>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>
<body>
	
	<!-- SIDEBAR -->
	<section id="sidebar" style="z-index: 1000;" >
	<a href="#" class="brand" style=" background-color:#42b3c2;color:white;"><i></i><img src="img/rizallogo.png" class="szlogo">Barangay Rizal Guagua Pampanga </a>
		<ul class="side-menu">
			<li><a class="aa" href="#" class="active" onclick="toggleMainSections('main1')"><i><img src="img/bxs-dashboard.png" class="sz"></i>Barangay Information<br> & Services</a></li>
			
			<li class="divider" data-text="main">Main</li>
			
			<li><a class="aa" href="#"button onclick="toggleMainSections('main5')"><i><img src="img/LogHistory.png" class="sz"></i>Barangay Feed</a></li>
	<li>
    <a class="aa" href="#" onclick="touchat2()">
        <i>
            <img style="width: 17px;" src="img/email.png" class="sz">
        </i>
        Message Admin
        <?php if ($hasUnreadMessages): ?>
            <span class="notification-badge">📩</span>
        <?php endif; ?>
    </a>
</li>
<script>
    function checkForUnreadMessages() {
    $.getJSON('check_unread.php', function(response) {
        if (response.hasUnreadMessages) {
            $('.notification-badge').show(); // Show the badge
        } else {
            $('.notification-badge').hide(); // Hide the badge
        }
    });
}

$(document).ready(function() {
    // Check for unread messages every 5 seconds
    setInterval(checkForUnreadMessages, 5000);

    // Initial check
    checkForUnreadMessages();
});

</script>
<script>
    function touchat2() {
        // Send an AJAX request to mark messages as read
        $.post('mark_messages_read2.php', {}, function(response) {
            if (response.status === 'success') {
                console.log("Messages marked as read.");
            } else {
                console.error("Failed to mark messages as read:", response.message);
            }
        }, "json");

        // Redirect to the chat page
        window.location.href = 'user_chat.php';
    }
</script>

			<li><a class="aa" href="directives/uploadfileuser.php"button ><i><img style="width: 17px;" src="img/info.png" class="sz" ></i>Barangay Directives</a></li>
			<li><a class="aa" href="#" button onclick="toggleMainSections('main2')"><i><img src="img/detail-solid-24.png" class="sz"></i>About us <i class='bx bx-chevron-right icon-right' ></i></a>
				<ul style="background-color:#F0F8FF;color:#000000;"  class="side-dropdown">
					<li><a href="#ovrvw">Overview</a></li>
					<li><a href="#abtus">About Us</a></li>
					<li><a href="#fqs">FAQS</a></li>
					
				</ul>
			</li>
			 
			
			
			
			<li>
				<a class="aa" href="#" button onclick="toggleMainSections('main3')"><i><img src="img/bxs-lock.png" class="sz"></i> Privacy <i class='bx bx-chevron-right icon-right' ></i></a>
				<ul style="background-color:#F0F8FF;color:#000000;" class="side-dropdown">
					<li><a href="#pp">Privacy Policy</a></li>
					<li><a href="#dp">Data Protection Policy</a></li>
					<li><a href="#ts">Terms of Service</a></li>
				</ul>
			</li>
			<li class="divider" data-text="Other">Other</li><!-- toggleMainSections('main6')--> <script>function userrnr() {window.location.href = 'userrnrpage.php';} </script>
			<li><a class="aa" href="#" button onclick="userrnr()"><i><img style="width: 17px;" src="img/file.png" class="sz"></i> Barangay Rules & <br>Regulations <i class='bx bx-chevron-right icon-right' ></i></a></li>
			<li><script>function officialspage() { window.location.href = '../Dashboard/officialsuser.php';}</script>
				<a class="aa" onclick="officialspage()" href="#"><i><img style="width: 17px;" src="img/founder.png" class="sz"></i>Barangay Offials</a>
			</li>
		</ul>
	
	</section>
	<!-- SIDEBAR -->

	<!-- NAVBAR -->
	<section id="content">
		<nav></nav>
		<!-- NA<VBAR -->
		<nav id="nami" >
		<span style="border-right: 2px solid black; padding-right:38px;" ><a href="#" class="brand" style="font-weight:1000; font-size:smaller; background-color:#42b3c2;color:white;"><img style="height: 40px;width:40px; float:left; margin-left:0px;" src="img/rizallogo.png" class="szlogo">Barangay Rizal Guagua <br>Pampanga </a>
			</span> <span><i class='bx bx-menu toggle-sidebar' ></i></span>
			<!-- SEARCH -->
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
			<div  style="border-radius: 20px;" style="background-color:#42b3c2;"  class="profile">
				<img  src="../upload/<?= $row['image']?>" alt="">
				<ul style="text-align: center;" class="profile-link">
					<li ><a style="background-color:#42b3c2;color:white; margin:10px; border-radius:10px;"  href="../profile/userprofile.php"><i class='bx bxs-user-circle icon' ></i> Profile</a></li>
					
					<li><form action="../login/logout-process.php" method="post">
						<button class="#"type="submit" style="background-color:#42b3c2;color:white; margin:10px;border-radius:10px; width:87%;"><img style="height: 13px; width:13px; border-radius: 0; padding-bottom:-1px;" src="img/emergency-exit.png">&nbsp;&nbsp;&nbsp;Logout</button></form></li>
				</ul>
			</div>
		</nav>
		<!-- NAVBAR -->
		<!-- Unique Features -->





		<!-- MAIN -->
      <div  class="unique-features" id="main1">
		  <main>
			<h1 class="title">Information and Services</h1>
			<ul class="breadcrumbs">
				<li><a  href="#">Information and Services</a></li>
				
			</ul>
			<div style="background-color:#42b3c2;" class="bodyHeader">
			
            </div>
			
			<div class="main-skills">
				
				<div onclick="request_paper()" style="padding-top:0px; padding-left:0px;padding-right:0px;" class="card">
					 <h3 class="rnrheader" style="width:100%; margin-left:0px; margin-top:0px;">Request Papers</h3>
					<img class="servimg" src="img/docimg.png" class="fas">
				 
				  
				  <p>Request Certificates and barangay permits.</p>
				 <p>
				<br>
				 •	Barangay Clearance
				 <br>
				 •	Barangay ID
				 <br>
				 •	Certificate of Residency
				 <br>
				 •	Certificate Letters
				 <br>
				 •	Barangay Business Clearance
				 <br>
				 •	Barangay Health Certificate
				 <br>
				 •	Barangay Blotter Report
				 <br>
				 •	Certificate of Indigency
				
				
				 </p>
				 
				</div>

				<div  onclick="community()" style="padding-top:0px; padding-left:0px;padding-right:0px;" class="card">
				<h3 class="rnrheader" style="width:100%; margin-left:0px; margin-top:0px;">Submit Report
				</h3>
				  <img  class="servimg2" src="img/report.png" class="fas">
				 
				  <p>Submit report about any relevant incidences in our barangay.</p>
				  <p>
				  <br>
				 •	Violation Report
				 <br>
				 •	Lost and Found
				 <br>
				 •	Concern Report
				 <br>
				 •	Environmental Problem Report
				 <br>
				 •	Blotter Report
				 <br>
				 <br> <br>
				  </p>
				 
				</div>
				
			  </div>
		
			  <div  class="main-skills">
				 <script>function chartspage() {window.location.href = '../Chart/weather.php';} </script>
				  
				<div  onclick="chartspage()" style="padding-top:0px; padding-left:0px;padding-right:0px;" class="card">
					 <h3 class="rnrheader" style="width:100%; margin-left:0px; margin-top:0px;">Weather Forecast</h3>
					<img class="servimg2" src="img/pie.png" class="fas">
				
				  <p>View Barangay real-time Weather condition.
					<p>
					<br> <br>
					 •	View Weekly Forecast
					 <br>
					 	 •	View current wind and temperature.
					 <br>
					 
					
					
					</p>
				  </p> <br> <br> 
				 
				</div>

<!--	<div onclick="feedback()" style="padding-top:0px; padding-left:0px;padding-right:0px;" class="card">
				<h3 class="rnrheader" style="width:100%; margin-left:0px; margin-top:0px;">Feedbacks
				</h3>
				  <img class="servimg" src="img/reportimg.png" class="fas">
				  <script>function feedback() {window.location.href = '../Community/userfeedback.php';} </script>
				  <p>Submit Feedbacks about the barangay and the platform's performance.</p>
				  <p>
				  <br>
				  	 • Help us Improve our Service
					 <br>
					 •	Share us you thoughts
					
				
					 <br><br>
				  </p>
				
				</div> -->
			
				
			  </div>
			  
			 

<!-- CHARTtttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttt-->

			

			  </main>
				
			</div>
<!-- CHARTtttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttt-->


<!--ABOUT US -->
      <main >   <div padding:20px;" class="unique-features" id="main2">
           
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

            
            </div> </main>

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

	<div style="height: 700px;" class="unique-features" id="main4">
		<main >
			<h1 class="title">Messaging</h1>
			<ul class="breadcrumbs">
                    <li><a href="#" onclick="toggleMainSections('main1')">Home</a></li>
					<li class="divider">/</li>
					<li><a href="#" class="active">Messaging</a></li>
                </ul>
			<div  style="background-color:#42b3c2;" class="bodyHeader">
            </div>

			<h3>Chat with Admin</h3>
		
			 

			<script>function user_chat() {window.location.href = 'user_chat.php';} </script>
			
	<!-- CHattttttttttttttttttttttttttt t  <div class="data">
				<div class="content-data">
				<div class="theme-section">
					<h2>Change Theme</h2>
					<label for="theme-select">Select Theme:</label>
					<select id="theme-select" onchange="changeTheme()">
						<option value="light">Light</option>
						<option value="dark">Dark</option>
					</select>
				</div>
		
				<div class="account-section">
					<h2>Delete Account</h2>
					<p class="label">Once you delete your account, all your data will be lost. Are you sure you want to proceed?</p>
					<button onclick="redirect()">Delete Account</button>
				</div>
				</div>
			</div>-->
	

		 </main>
	</div>

<!--Log History-->
<main style=" margin-top:0px;">
<div class="unique-features" id="main5">
	
		<h1 class="title">Barangay Feed</h1>
		<ul class="breadcrumbs">
                    <li><a href="#" onclick="toggleMainSections('main1')">Home</a></li>
					<li class="divider">/</li>
					<li><a href="#" class="active">Barangay Feed</a></li>
                </ul>

        <div class="body">
		<div>
        <select style="border-color: 1px solid black;" class="filter-dropdown" id="filterDropdown" onchange="filterPosts()">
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











            <div  style="background-color:#42b3c2;" class="bodyHeader">
            </div><!--<?php 
include('../Community/display_admin_post.php');
?> -->




		
    </div>
			
	
	 
</div> </main>



<!-- rulessssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssss -->
<script>
        function toggleDropdown(id) {
            var content = document.getElementById(id);
            if (content.style.display === "block") {
                content.style.display = "none";
            } else {
                content.style.display = "block";
            }
        }
    </script>




<!-- <div class="unique-features" id="main6">
	<main>
		<h1 class="title">Barangay Rules and Regulations</h1>
		<ul class="breadcrumbs">
                    <li><a href="#" onclick="toggleMainSections('main1')">Home</a></li>
					<li class="divider">/</li>
					<li><a href="#" class="active">Barangay Rules and Regulations</a></li>
                </ul>

        <div class="body">
		<div  style="background-color:#42b3c2;" class="bodyHeader">
		</div>




			<div class="post">
       
		<h1 class="rnrheader" class="rnr">&nbsp;&nbsp;&nbsp;Barangay Rules and Regulations</h1>

<div class="section rnr">
	<div style="background-color:#42b3c2;color:white;font-size:20px;" class="dropdown rnr" onclick="toggleDropdown('general')">General Rules and Regulations</div>
	<div style="background-color:#F0F8FF;color:black; font-size: 18px;" class="dropdown-content rnr" id="general">
		<h3 class="rnr">1. Peace and Order</h3>
		<ul class="rnr">
			<li class="rnr"><strong>Curfew Hours:</strong> A curfew is enforced for minors from 10:00 PM to 5:00 AM. Adults are also advised to minimize activities during these hours to maintain peace and order.</li>
			<li class="rnr"><strong>Noise Control:</strong> Please avoid making excessive noise, especially between 10:00 PM and 6:00 AM, to ensure a peaceful environment for all residents.</li>
		</ul>

		<h3 class="rnr">2. Cleanliness and Sanitation</h3>
		<ul class="rnr">
			<li class="rnr"><strong>Garbage Disposal:</strong> Segregate your waste into biodegradable, non-biodegradable, and recyclable materials. Follow the collection schedules: Biodegradable - Mondays and Thursdays; Non-biodegradable - Tuesdays and Fridays; Recyclables - Wednesdays.</li>
			<li class="rnr"><strong>Anti-Littering:</strong> Littering in public places is strictly prohibited. Use designated trash bins.</li>
			<li class="rnr"><strong>Cleanliness Drives:</strong> Participate in regular community clean-up drives and help maintain the cleanliness of our public areas.</li>
		</ul>

		<h3 class="rnr">3. Public Safety and Health</h3>
		<ul class="rnr">
			<li class="rnr"><strong>Fire Safety:</strong> Open burning of trash is prohibited. Ensure you have fire safety measures in place at home.</li>
			<li class="rnr"><strong>Health Protocols:</strong> Adhere to health protocols, especially during pandemics. Wear masks, practice social distancing, and follow vaccination guidelines.</li>
			<li class="rnr"><strong>Anti-Smoking:</strong> Smoking is prohibited in public areas. Please smoke only in designated smoking zones.</li>
		</ul>

		<h3 class="rnr">4. Building and Zoning</h3>
		<ul class="rnr">
			<li class="rnr"><strong>Building Permits:</strong> Obtain proper permits before constructing or renovating any buildings.</li>
			<li class="rnr"><strong>Zoning Laws:</strong> Comply with zoning regulations regarding residential, commercial, and industrial areas.</li>
		</ul>

		<h3 class="rnr">5. Animal Control</h3>
		<ul class="rnr">
			<li class="rnr"><strong>Leash Laws:</strong> Pets, especially dogs, must be on a leash when in public areas.</li>
			<li class="rnr"><strong>Vaccination and Licensing:</strong> Ensure your pets are vaccinated and registered with the barangay.</li>
		</ul>

		<h3 class="rnr">6. Traffic and Parking</h3>
		<ul class="rnr">
			<li class="rnr"><strong>Traffic Rules:</strong> Observe traffic rules, including one-way streets and speed limits, to ensure the safety of all road users.</li>
			<li class="rnr"><strong>Parking Regulations:</strong> Park only in designated areas. Illegal parking will be penalized.</li>
		</ul>

		<h3 class="rnr">7. Business and Permits</h3>
		<ul class="rnr">
			<li class="rnr"><strong>Business Permits:</strong> All businesses must obtain proper permits and licenses to operate within the barangay.</li>
			<li class="rnr"><strong>Market Regulations:</strong> Vendors and market operators must comply with barangay market regulations.</li>
		</ul>

		<h3 class="rnr">8. Community Activities and Events</h3>
		<ul class="rnr">
			<li class="rnr"><strong>Event Permits:</strong> Obtain permits for public events and gatherings.</li>
			<li class="rnr"><strong>Noise Permits:</strong> Ensure noise levels during events are within acceptable limits.</li>
		</ul>
	</div>
</div>

<div class="section rnr">
	<div style="background-color:#42b3c2;color:white;font-size:20px;" class="dropdown rnr" onclick="toggleDropdown('ordinances')">Specific Ordinances</div>
	<div style="background-color:#F0F8FF;color:black; font-size: 18px;" class="dropdown-content rnr" id="ordinances">
		<h3 class="rnr">1. Solid Waste Management Ordinance</h3>
		<ul class="rnr">
			<li class="rnr"><strong>Waste Segregation:</strong> Segregate waste into biodegradable, non-biodegradable, and recyclable materials. Follow the collection schedule to ensure proper disposal.</li>
		</ul>

		<h3 class="rnr">2. Barangay Clearance Requirement</h3>
		<ul class="rnr">
			<li class="rnr"><strong>Barangay Clearance:</strong> Obtain a barangay clearance for various transactions, such as job applications or business permits.</li>
		</ul>

		<h3 class="rnr">3. Anti-Drug Abuse Ordinance</h3>
		<ul class="rnr">
			<li class="rnr"><strong>Drug Prevention and Control:</strong> Participate in drug education programs and support barangay efforts in monitoring and preventing drug abuse.</li>
		</ul>

		<h3 class="rnr">4. Community Service</h3>
		<ul class="rnr">
			<li class="rnr"><strong>Participation:</strong> Engage in community service activities like clean-up drives, tree planting, and community watch to help improve our barangay.</li>
		</ul>
	</div>
</div>

<div class="section rnr">
	<div style="background-color:#42b3c2;color:white;font-size:20px;" class="dropdown rnr" onclick="toggleDropdown('enforcement')">Enforcement and Penalties</div>
	<div style="background-color:#F0F8FF;color:black; font-size: 18px;" class="dropdown-content rnr" id="enforcement">
		<p class="rnr">Violations of barangay rules and regulations can result in fines, community service, or legal action. Barangay officials, including the Barangay Captain and Barangay Tanods, are responsible for enforcing these rules.</p>
	</div>
</div>

<div class="section rnr">
	<div style="background-color:#42b3c2;color:white;font-size:20px;" class="dropdown rnr" onclick="toggleDropdown('assembly')">Role of the Barangay Assembly</div>
	<div style="background-color:#F0F8FF;color:black; font-size: 18px;" class="dropdown-content rnr" id="assembly">
		<p class="rnr">Residents are encouraged to participate in the Barangay Assembly, where you can voice your concerns and suggest new regulations or amendments to existing ones.</p>
	</div>
</div>

<div class="section rnr">
	<div style="background-color:#42b3c2;color:white;font-size:20px;" class="dropdown rnr" onclick="toggleDropdown('conclusion')">Conclusion</div>
	<div style="background-color:#F0F8FF;color:black; font-size: 18px;" class="dropdown-content rnr" id="conclusion">
		<p class="rnr">Adhering to these barangay rules and regulations is essential for maintaining a harmonious, safe, and clean community. Let’s work together to create a better environment for all residents.</p>
		<p class="rnr">For more information or to raise any concerns, please contact the Barangay Hall. Your cooperation and active participation are highly appreciated.</p>
</div>
        
            <!-- More comments can be added similarly -->
        </div>
    </div>
	<!-- new rnrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrr-->
	 
	 </main>
	 
</div> 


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

</section>


<script src="script.js"></script>
<script src="settings.js"></script>


</body>

</html>