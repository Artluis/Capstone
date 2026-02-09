<?php include '../login/conn.php';
session_start();
if(!isset($_SESSION["email"])){
    header("Location:../login/login.php");
}
function checkUserRole() {
    if (isset($_SESSION["usertype"])) {

        if ($_SESSION["usertype"] === "admin") {
          
            return;

     
        } else if ($_SESSION["usertype"] === "user") {
            
          
            if (isset($_SESSION["activestatus"]) && $_SESSION["activestatus"] == 1) {
                return;
            } else {
                header("Location: ../login/activate_account.php");
                session_unset();
                exit();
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
    
     if (isset($_SESSION['show_feedback_modal']) && $_SESSION['show_feedback_modal']) {
    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            var modal = document.getElementById('feedbackModal');
            modal.style.display = 'block';
        });
    </script>";
    // Unset the session variable after showing the modal
    unset($_SESSION['show_feedback_modal']);
}
    
    
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css"> <!-- Confirm this path -->
     <link
      rel="icon"
      type="image/png"
      sizes="192x192"
      href="/Logo2.jpg"
    />
    <title>Community Thoughts</title>
    <style>
main{
    background: url(../logobg5.png);
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed; /* Makes the background fixed */
    /* Center the image */
    background-position: bottom;
height: 600px;

}

         .repo {
            font-family: Arial, sans-serif;
            margin: 0 30px 0 30px ;
            line-height: 1.4;
        }
        .repo h1 {
            text-align: center;
            color: #333;
        }
        .dropdown {
            cursor: pointer;
            margin-bottom: 10px;
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #f9f9f9;
            transition: background-color 0.3s;
        }
        .dropdown:hover {
            background-color: #f1f1f1;
        }
        .dropdown-content {   text-align: left;
            display: none;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #f1f1f1;
        }
        .post-btn {
            padding: 10px 20px;
            background-color: #333;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .submit-container {
            text-align: right;
            margin-top: 10px;

        }
        .reportheader {margin-top: 0;margin-left: 0px;margin-right: 0px;
background-color: #6DC5D1;
border-top-right-radius:7px; 
border-top-left-radius:7px; 
color: aliceblue;
padding:10px;
margin-top:0px;
}
header{
        background-image: url(coco.png); 
        background-size:cover;
        background-color: aliceblue;
        background-repeat: no-repeat;
        height: 90px;
    
    }
    button {
  outline: none;
  border: none;
  background: transparent;
  cursor: pointer;
}
.popup {
    display: none; /* Hidden by default */
    position: fixed;
    z-index: 1;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto; 
    background-color: rgb(0,0,0); 
    background-color: rgba(0,0,0,0.4); 
}

.popup-content {
    background-color: #fefefe;
    margin: 15% auto;
    padding: 20px;
    border: 1px solid #888;
    width: 80%; 
}

.close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
}

.close:hover,
.close:focus {
    color: black;
    text-decoration: none;
    cursor: pointer;
}
textarea {width: 64%;
                height: 40px;
                margin-left: 18%;
                margin-right: 18%; }
  .modal {
            display: none;
            position: fixed;
            z-index: 1;
            padding-top: 100px;
            left: 0;
            top: 0;
            width: 100%;
            height: 90%;
            overflow: auto;
            background-color: rgb(0,0,0);
            background-color: rgba(0,0,0,0.4);
        }
        .modal-content {
            background-color: #fefefe;
            margin: auto;
            padding: 10px;
            border: 1px solid #888;
            width: 80%;
        }
        .stars {
        display: flex;
        flex-direction: row-reverse; /* Ensures higher stars appear first visually */
        justify-content: flex-start;
        gap: 5px;
        margin-right:30px;
    }

    .stars input[type="radio"] {
        display: none; /* Hide the radio buttons */
    }

    .stars label {
        font-size: 24px;
        color: #ccc;
        cursor: pointer;
        transition: color 0.2s;
    }

    .stars input[type="radio"]:checked ~ label {
        color: gold;
    }

    .stars label:hover,
    .stars label:hover ~ label {
        color: gold;
    }

    #description {
        width: 60%;
        min-height: 100px;
        margin-top: 15px;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        resize: vertical;
    }

    .modal-content {
        padding: 20px;
        border-radius: 8px;
        background: #fff;
        max-width: 500px;
        margin: auto;
    }

    .sbutton {
        margin-top: 10px;
        padding: 10px 20px;
        background-color: #007bff;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    button:hover {
        background-color: #0056b3;
    }

.announcement-form{
    background-color:white;
    height:auto;
}

.starspan{float:left; margin-top:3px;}




    </style>

    <script>
        // Function to preview the selected image before posting
        function previewImage() {
            const input = document.getElementById('image');
            const preview = document.getElementById('image-preview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function (e) {
                    const img = new Image();
                    img.src = e.target.result;

                    img.onload = function () {
                        const canvas = document.createElement('canvas');
                        const ctx = canvas.getContext('2d');

                        const maxWidth = 300; // Set the desired width
                        const maxHeight = 200; // Set the desired height

                        let newWidth, newHeight;

                        if (img.width > img.height) {
                            newWidth = maxWidth;
                            newHeight = (maxWidth / img.width) * img.height;
                        } else {
                            newHeight = maxHeight;
                            newWidth = (maxHeight / img.height) * img.width;
                        }

                        canvas.width = newWidth;
                        canvas.height = newHeight;

                        ctx.drawImage(img, 0, 0, newWidth, newHeight);

                        preview.innerHTML = '';
                        preview.appendChild(canvas);
                    };
                };

                reader.readAsDataURL(input.files[0]);
            } else {
                preview.innerHTML = '';
            }
        }

        // Function to show the full-size image in a modal
        function showImagePreview(imagePath) {
            // Get the modal and image elements
            const modal = document.getElementById('imageModal');
            const modalImage = document.getElementById('modalImage');

            // Set the image source to the selected imagePath
            modalImage.src = imagePath;

            // Display the modal
            modal.style.display = 'block';

            // Close the modal when clicked outside the image
            modal.addEventListener('click', function (event) {
                if (event.target === this) {
                    this.style.display = 'none';
                }
            });
        }

    </script>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A==" crossorigin="anonymous" referrerpolicy="no-referrer"
 />
</head>

<body>
    <header>
       
    </header>
<script>
    function userdashboard() { window.location.href = '../Dashboard/user-side.php'; }
    function userreports() { window.location.href = 'indexviewreport.php'; }
</script>
    <main>  
        
 
<!-- report detailssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssss-->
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
 
 


<div id="popup" class="popup">
        <div class="popup-content">
            <span class="close" onclick="closePopup()">&times;</span>

    <section style="margin-left:15%; margin-right:15%;" class="announcement-form">
    <h3 class="reportheader" class="repo" style="font-weight:bold;font-size:20px;">
       Guide for Submitting Reports on the Barangay Portal</h3>

<div class="section repo">
    <div class="dropdown repo" onclick="toggleDropdown('violation')" style="background-color:#6DC5D1;color:white;font-size:20px;">Violation Report</div>
    <div class="dropdown-content repo" id="violation" style="background-color:#F0F8FF;color:black; font-size: 18px; ">
        <p style="text-align:center; font-weight:bold;"><strong">Provide Details:</strong></p>
        <ul>
            <li><strong>Description:</strong> Provide a detailed description of the violation, including what happened, when it happened, and where it occurred.</li>
            <li><strong>Involved Parties:</strong> List the names of any individuals involved, if known.</li>
            <li><strong>Evidence:</strong> Attach any photos, videos, or documents that support your report.</li>
        </ul>
    </div>
</div>

<div class="section repo">
    <div class="dropdown repo" onclick="toggleDropdown('lost_found')" style="background-color:#6DC5D1;color:white;font-size:20px;">Lost and Found Report</div>
    <div class="dropdown-content repo" id="lost_found" style="background-color:#F0F8FF;color:black; font-size: 18px;">
        <p style="text-align:center; font-weight:bold;"><strong>Provide Details:</strong></p>
        <ul>
            <li><strong>Item Description:</strong> Describe the lost or found item, including any distinctive features.</li>
            <li><strong>Date and Location:</strong> Specify when and where the item was lost or found.</li>
            <li><strong>Contact Information:</strong> Provide your contact details for follow-up.</li>
            <li><strong>Evidence:</strong> Attach any photos of the lost or found item, if available.</li>
        </ul>
    </div>
</div>

<div class="section repo">
    <div class="dropdown repo" onclick="toggleDropdown('concern')" style="background-color:#6DC5D1;color:white;font-size:20px;">Concern Report</div>
    <div class="dropdown-content repo" id="concern"style="background-color:#F0F8FF;color:black;font-size: 18px;">
        <p style="text-align:center; font-weight:bold;"><strong>Provide Details:</strong></p>
        <ul>
            <li><strong>Description:</strong> Provide a detailed description of your concern.</li>
            <li><strong>Location:</strong> Specify where the issue is located, if applicable.</li>
            <li><strong>Evidence:</strong> Attach any photos or documents that support your concern.</li>
        </ul>
    </div>
</div>

<div class="section repo">
    <div class="dropdown repo" onclick="toggleDropdown('environmental')" style="background-color:#6DC5D1;color:white;font-size:20px;">Environmental Problem Report</div>
    <div class="dropdown-content repo" id="environmental"style="background-color:#F0F8FF;color:black;font-size: 18px;">
        <p style="text-align:center; font-weight:bold;"><strong>Provide Details:</strong></p>
        <ul>
            <li><strong>Description:</strong> Provide a detailed description of the environmental problem.</li>
            <li><strong>Location:</strong> Specify where the problem is occurring.</li>
            <li><strong>Evidence:</strong> Attach any photos, videos, or documents that illustrate the problem.</li>
        </ul>
    </div>
</div>

<div class="section repo">
    <div class="dropdown repo" onclick="toggleDropdown('blotter')" style="background-color:#6DC5D1;color:white;font-size:20px;">Blotter Report</div>
    <div class="dropdown-content repo" id="blotter"style="background-color:#F0F8FF;color:black;font-size: 18px;">
        <p style="text-align:center; font-weight:bold;"><strong>Provide Details:</strong></p>
        <ul>
            <li><strong>Description:</strong> Provide a detailed description of the incident, including what happened, when it happened, and where it occurred.</li>
            <li><strong>Involved Parties:</strong> List the names of any individuals involved, if known.</li>
            <li><strong>Evidence:</strong> Attach any photos, videos, or documents that support your report.</li>
            <li><strong>Witnesses:</strong> Provide the names and contact information of any witnesses, if applicable.</li>
        </ul>
    </div>
</div>

<p class="repo" style="font-size: 14px;">Thank you for using the Barangay Portal to report issues and help maintain the safety and well-being of our community. Your cooperation is greatly appreciated.</p>
    
</section></div></div>


<section  style="margin-left: 15%; margin-right: 15%; font-size: large; box-shadow:0px 0px 10px rgba(0,0,0,.5); border-radius: 10px;" class="announcement-form">
    <h4 class="reportheader" style="text-align: center; font-weight: bold;">


    <span style="float:left; margin-left:35px;">
    <button style=" color:white;" onclick="userdashboard()" ><i class="fa-solid fa-angles-left"></i>Go Back</button>
    </span>
    Reporting Form
    <span style="float:right; margin-left:35px;">
    <button style=" color:white; border-radius:10px; " id="guideButton">Reports Guide <i class="fa-solid fa-circle-info"></i></button><strong>|</strong><button onclick="userreports()" style="color:white;">View My Reports <i class="fa-solid fa-book"></i> </button>
</span></h4>
   
   
   
   <script>document.getElementById("guideButton").onclick = function() {
    document.getElementById("popup").style.display = "block";
}

function closePopup() {
    document.getElementById("popup").style.display = "none";
}

function toggleDropdown(id) {
    const content = document.getElementById(id);
    content.style.display = content.style.display === "block" ? "none" : "block";
}
</script>
 

<form style="margin: 10px;" id="announcement-form" action="insert.php" method="post" enctype="multipart/form-data" onsubmit="return confirmSubmission();">
  
  

<script>
function confirmSubmission() {
    return confirm("Are you sure you want to submit this announcement?");
}
</script>

    <div style="margin-bottom: 20px;">
        <label style="font-weight: 400; font-size:16px;">From: </label>
        <input style="font-size:16px;border-style: none;" type="text" name="name" value="<?=$row['fname'] . " " . $row['lname']?>" readonly>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <label style="font-weight: 400; font-size:16px;">Email: </label>
        <input style="font-size:16px;border-style: none;" type="text" name="email" value="<?=$row['email']?>" readonly>
    </div>

    <div style="margin-bottom: 20px;">
        <span>
            <select id="report_type" name="report_type" style="width: 65%; padding: 10px; margin-top: 5px;">
                <option value="">Choose Type of Report</option>
                <option value="Violations">Violations</option>
                <option value="Lost and Found">Lost and Found</option>
                <option value="Concern">Concern</option>
                <option value="Environmental Problem">Environmental Problem</option>
                <option value="Blotter">Blotter</option>
            </select>&nbsp;&nbsp;&nbsp;
        </span>   
    </div>

    <!-- Container for dynamic form fields -->
    <div id="frm" style="margin-bottom: 20px;"></div>

    <div style="margin-bottom: 20px; text-align:center;">
        <label for="image" style="font-size:16px;">Attach File</label>
        <input type="file" name="image" id="image" accept="image/*" style="width: 100%; padding: 10px; margin-top: 5px;" onchange="previewImage()">
        <div id="file-preview-container" style="margin-top: 10px;">
            <div id="image-preview"></div>
            <br><br><br>
        </div>
     <span>
        <div style="text-align: right;">
            <button class="post-btn" type="submit" style="margin-right: 20px; margin-top:-40px; margin-bottom: 40px; background-color: #6DC5D1; color: white; font-size: 20px; border: none; border-radius: 5px; cursor: pointer;">Submit</button>
        </div>
    </span></div>

   
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const frmElement = document.getElementById('frm'); 
    const reportTypeElement = document.getElementById('report_type');

    reportTypeElement.addEventListener('change', function() {
        const reportType = reportTypeElement.value;
        let frm = '';

        switch (reportType) {
            case 'Violations':
                frm = `
                    <textarea id="details1" name="details1" rows="4" cols="50" placeholder="Enter Violation Details"></textarea><br>
                    <textarea id="details2" name="details2" rows="4" cols="50" placeholder="Enter Witness Information"></textarea><br>
                    <textarea id="details3" name="details3" rows="4" cols="50" placeholder="Additional Notes (if any)"></textarea><br>
                `;
                break;

            case 'Lost and Found':
                frm = `
                    <textarea id="details1" name="details1" rows="4" cols="50" placeholder="Enter Description of Lost Item"></textarea><br>
                    <textarea id="details2" name="details2" rows="4" cols="50" placeholder="Last Known Location"></textarea><br>
                `;
                break;

            case 'Concern':
                frm = `
                    <textarea id="details1" name="details1" rows="4" cols="50" placeholder="Enter Your Concern"></textarea><br>
                    <textarea id="details2" name="details2" rows="4" cols="50" placeholder="Additional Information (if any)"></textarea><br>
                `;
                break;

            case 'Environmental Problem':
                frm = `
                    <textarea id="details1" name="details1" rows="4" cols="50" placeholder="Describe Environmental Issue"></textarea><br>
                    <textarea id="details2" name="details2" rows="4" cols="50" placeholder="Specify Location of Issue"></textarea><br>
                    <textarea id="details3" name="details3" rows="4" cols="50" placeholder="Proposed Solution or Actions Taken"></textarea><br>
                `;
                break;

            case 'Blotter':
                frm = `
                    <textarea id="details1" name="details1" rows="4" cols="50" placeholder="Incident Details (Date, Time, Location)"></textarea><br>
                    <textarea id="details2" name="details2" rows="4" cols="50" placeholder="Names and Contacts of Involved Parties"></textarea><br>
                    <textarea id="details3" name="details3" rows="4" cols="50" placeholder="Witness Statements (if any)"></textarea><br>
                    <textarea id="details4" name="details4" rows="4" cols="50" placeholder="Additional Information"></textarea><br>
                `;
                break;

            default:
                frm = ''; // Clear form if no valid report type selected
        }

        // Update the HTML content for the form fields dynamically
        frmElement.innerHTML = frm;
    });
});
</script>


<!-- Feedback Modal -->
<div id="feedbackModal" class="modal">
    <div class="modal-content">
        <h2>Rate Your Experience</h2>
        <form id="feedbackForm" method="POST" action="submit_feedback.php">
            <input type="text" id="name" name="name" value="<?=$row['fname'] . ' ' . $row['lname']?>" readonly>
            <input type="hidden" name="email" value="<?php echo $email; ?>">
<br>
           <span class="starspan"><label>Overall Satisfaction:</label></span> 
            <div class="stars">
                <input type="radio" name="overallsatisfaction_star" value="5" id="overall-1"><label for="overall-1">&#9733;</label>
                <input type="radio" name="overallsatisfaction_star" value="4" id="overall-2"><label for="overall-2">&#9733;</label>
                <input type="radio" name="overallsatisfaction_star" value="3" id="overall-3"><label for="overall-3">&#9733;</label>
                <input type="radio" name="overallsatisfaction_star" value="2" id="overall-4"><label for="overall-4">&#9733;</label>
                <input type="radio" name="overallsatisfaction_star" value="1" id="overall-5"><label for="overall-5">&#9733;</label>
            </div>

            <span class="starspan"> <label>Navigation:</label></span>
            <div class="stars">
                <input type="radio" name="navigation_star" value="5" id="nav-1"><label for="nav-1">&#9733;</label>
                <input type="radio" name="navigation_star" value="4" id="nav-2"><label for="nav-2">&#9733;</label>
                <input type="radio" name="navigation_star" value="3" id="nav-3"><label for="nav-3">&#9733;</label>
                <input type="radio" name="navigation_star" value="2" id="nav-4"><label for="nav-4">&#9733;</label>
                <input type="radio" name="navigation_star" value="1" id="nav-5"><label for="nav-5">&#9733;</label>
            </div>

            <span class="starspan"> <label>System Performance:</label></span>
            <div class="stars">
                <input type="radio" name="userinterface_star" value="5" id="ui-1"><label for="ui-1">&#9733;</label>
                <input type="radio" name="userinterface_star" value="4" id="ui-2"><label for="ui-2">&#9733;</label>
                <input type="radio" name="userinterface_star" value="3" id="ui-3"><label for="ui-3">&#9733;</label>
                <input type="radio" name="userinterface_star" value="2" id="ui-4"><label for="ui-4">&#9733;</label>
                <input type="radio" name="userinterface_star" value="1" id="ui-5"><label for="ui-5">&#9733;</label>
            </div>

            <span class="starspan"> <label>Service Access:</label></span>
            <div class="stars">
                <input type="radio" name="information_star" value="5" id="info-1"><label for="info-1">&#9733;</label>
                <input type="radio" name="information_star" value="4" id="info-2"><label for="info-2">&#9733;</label>
                <input type="radio" name="information_star" value="3" id="info-3"><label for="info-3">&#9733;</label>
                <input type="radio" name="information_star" value="2" id="info-4"><label for="info-4">&#9733;</label>
                <input type="radio" name="information_star" value="1" id="info-5"><label for="info-5">&#9733;</label>
            </div>

 <span class="starspan"> <label>User Interface:</label></span>
            <div class="stars">
                <input type="radio" name="content_star" value="5" id="con-1"><label for="con-1">&#9733;</label>
                <input type="radio" name="content_star" value="4" id="con-2"><label for="con-2">&#9733;</label>
                <input type="radio" name="content_star" value="3" id="con-3"><label for="con-3">&#9733;</label>
                <input type="radio" name="content_star" value="2" id="con-4"><label for="con-4">&#9733;</label>
                <input type="radio" name="content_star" value="1" id="con-5"><label for="con-5">&#9733;</label>
            </div>

            <br>
               <label for="description">Additional Feedback:</label>
            <textarea id="description" name="description" placeholder="Enter your feedback here..."></textarea>
            <br>
            <button class="sbutton" type="submit">Submit Feedback</button>
        </form>
    </div>
</div>
<script>
    // Redirect after feedback submission
    document.getElementById('feedbackForm').addEventListener('submit', function(e) {
        e.preventDefault();
        var form = this;

        // Perform AJAX request to submit feedback
        var xhr = new XMLHttpRequest();
        xhr.open("POST", form.action, true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onload = function() {
            if (xhr.status === 200) {
                alert('Thank you for your feedback!');
                window.location.href = 'index.php'; // Redirect after submission
            }
        };
        xhr.send(new URLSearchParams(new FormData(form)).toString());
    });
</script>




</section>

        <section class="announcements">
      
           <!-- <?php include('display.php'); ?>  -->
        </section>


<!--

        <section>
        <div>
        <select class="filter-dropdown" id="filterDropdown" onchange="filterPosts()">
            <option value="">Show All</option>
            <option value="Violations">Violations</option>
            <option value="Lost and Found">Lost and Found</option>
            <option value="Concern">Concern</option>
            <option value="Environmental Problem">Environmental Problem</option>
            <option value="Blotter">Blotter</option>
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
            
            $sql = "SELECT * FROM posts ORDER BY timestamp DESC";
            $result = $pdo->query($sql);

            if ($result->rowCount() > 0) {
                while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                    $postTime = strtotime($row["timestamp"]);
                    $formattedTime = date("F j, Y, g:i a", $postTime);

                    echo '<div class="announcement" data-category="' . htmlspecialchars($row["report_type"]) . '">';
                    echo '<p class="post-info">' . htmlspecialchars($row["name"]) . ' - ' . $formattedTime . '</p>';
                    echo '<p class="post-content">' . htmlspecialchars($row["content"]) . '</p>';
                    echo '<p class="post-content">' . htmlspecialchars($row["report_type"]) . '</p>';
                    // Check if an image is attached
                    if (!empty($row["image_path"])) {
                        echo '<div class="post-image-container">';
                        echo '<img src="' . htmlspecialchars($row["image_path"]) . '" alt="Posted Image">';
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
            const posts = document.querySelectorAll('.announcement');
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
        </section>        
-->


    </main>


    <script defer src="like.js"></script>
</body>

</html>
