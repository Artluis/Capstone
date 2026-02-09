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
    <title>Request</title>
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


#reportheader {margin-top: 0;margin-left: -0px;margin-right: -0px;
background-color: #6DC5D1;
border-top-right-radius:7px; 
border-top-left-radius:7px; 
color: aliceblue;
padding:15px;
}

    .container { margin: 0 auto;    
            padding: 10px;
            padding-top: 0;
        }
        select {
            width: 100%;
            padding: 10px;
            margin:0;
        }
        .announcement-form {margin-left: 18%;
            margin-right: 18%; 
        padding-top: 0;}



            textarea {width: 64%;
                height: 40px;
                margin-left: 18%;
                margin-right: 18%; }

        .notediv {text-align: left;
                height: 140px;
                width: 97%;
                background-color: aliceblue;
                margin-bottom: 0px;
                margin-top:0px;

            display: flex;
            flex-direction: column;
            justify-content: space-around; /* Distribute space evenly */
           
            padding: 15px;
             padding-top:0;}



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
p{padding: 5px 0 5px 0;
    margin: 5px 0 5px 0;


}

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
    
    

.starspan{float:left; margin-top:3px;}
        </style>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A==" crossorigin="anonymous" referrerpolicy="no-referrer"
 />
  

</head>

<body>
    <header>
       
    </header>
<script>
    function userdashboard() {
    // Redirect to your PHP script
	
    window.location.href = '../Dashboard/user-side.php';
}

</script>
    <main >
   
  
        <section style="background-color: #ffffffde; height:auto;" class="announcement-form">
        <h4 id="reportheader"><span style="float:left; margin-left:5px;"><button style=" color:white;" onclick="userdashboard()" ><i class="fa-solid fa-angles-left"></i>Go Back</button></span>Document Request Form</h4>
        <form action="requestpaperprocess.php" method="POST" onsubmit="return confirmSubmission();">
 

<script>
function confirmSubmission() {
    return confirm("Are you sure you want to submit this form?");
}
</script>

    <label style="font-size: 14px;" for="name">Name:</label>
    <input type="text" id="name" name="name" value="<?=$row['fname'] . ' ' . $row['lname']?>" readonly>&nbsp; &nbsp; &nbsp;

    <label style="font-size: 14px;" for="email">Email:</label>
    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" readonly><br><br>

    <div class="container">
        <select style="font-size: 14px;" id="document_type" name="document_type" required>
            <option value="">Select Document Type</option>
            <option value="Barangay Clearance">Barangay Clearance</option>
            <option value="Barangay ID">Barangay ID</option>
            <option value="Certificate of Residency">Certificate of Residency</option>
            <option value="Certification Letters">Certification Letters</option>
            <option value="Barangay Business Clearance">Barangay Business Clearance</option>
            <option value="Barangay Health Certificate">Barangay Health Certificate</option>
            <option value="Certificate of Indigency">Certificate of Indigency</option>
        </select>


 
<h5 class="notediv" id="note"></h5>
       
        <div id="frm" ></div>
    </div>

    <div id="frm"></div> <!-- Container for dynamic form fields -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    const frmElement = document.getElementById('frm');
    const noteElement = document.getElementById('note');
    const documentTypeElement = document.getElementById('document_type');

    documentTypeElement.addEventListener('change', function() {
        const documentType = documentTypeElement.value;
        let note = '';
        let frm = '';

        switch (documentType) {
            case 'Barangay Clearance':
                note = `
                    <p>Bring the following:</p>
                    <li>Valid ID (e.g., government-issued ID like passport, driver's license, or voter's ID)</li>
                    <li>Barangay ID (if available)</li>
                     <li>Permits if needed based on Purpose of Clearance(e.g., employment, business permit, etc.)</li>
                `;
                frm = `
                    <textarea id="details1" name="details1" rows="4" cols="50" placeholder="Enter Valid ID Number"></textarea><br>
                    <textarea id="details2" name="details2" rows="4" cols="50" placeholder="Enter Purpose of clearance"></textarea><br>
                    <textarea id="details4" name="details4" rows="4" cols="50" placeholder="Additional information (if any)"></textarea><br>
                `;
                break;

            case 'Barangay ID':
                note = `
                <p>Bring the following:</p>
                 <li>Birth Certificate</li>
                <li>Proof of residency (e.g., utility bill or certification from barangay captain)</li>`;
                frm = `
                    <textarea id="details1" name="details1" rows="4" cols="50" placeholder="Enter Complete Address"></textarea><br>
                    <textarea id="details2" name="details2" rows="4" cols="50" placeholder="Additional information (if any)"></textarea><br>
                `;
                break;

            case 'Certificate of Residency':
                note = `
                <p>Bring the following:</p>
                    <li>Valid ID</li>
                    <li>Birth Certificate</li>
                    <li>Proof of residency (e.g., utility bill or certification from barangay captain)</li>
                `;
                frm = `
                    <textarea id="details1" name="details1" rows="4" cols="50" placeholder="Enter Valid ID Number"></textarea><br>
                    <textarea id="details2" name="details2" rows="4" cols="50" placeholder="Enter Complete Address "></textarea><br>
                    <textarea id="details3" name="details3" rows="4" cols="50" placeholder="Additional information (if any)"></textarea><br>
                `;
                break;

                case 'Certification Letters':
    note = `
    <p>Bring the following:</p>
     <li>Birth Certificate</li>
    <li>Valid ID</li>`;

    frm = `
        <textarea id="details1" name="details1" rows="4" cols="50" placeholder="Reason for certification"></textarea><br>   
        <textarea id="details3" name="details3" rows="4" cols="50" placeholder="Additional information"></textarea><br>

    `;
    break;

case 'Barangay Business Clearance':
    note = `
        <p>Bring the following:</p>
        <li>Valid ID</li>
        <li>Tax Identification Number (TIN)</li>
        <li>Barangay Clearance</li>
    `;
    frm = `
        <textarea id="details1" name="details1" rows="4" cols="50" placeholder="Enter Valid ID Number"></textarea><br>
        <textarea id="details2" name="details2" rows="4" cols="50" placeholder="Enter Location of business"></textarea><br>
        <textarea id="details3" name="details3" rows="4" cols="50" placeholder="Enter Tax Identification Number (TIN)"></textarea><br>
        <textarea id="details4" name="details4" rows="4" cols="50" placeholder="Enter Business Name"></textarea><br>
    `;
    break;

case 'Barangay Health Certificate':
    note = `
    <p>Bring the following:</p>
        <li>Birth Certificate</li>
        <li>Health Card(If any)</li>
        <li>Medical examination results/record</li>
    `;
    frm = `
        <textarea id="details2" name="details2" rows="4" cols="50" placeholder="Enter Purpose of health certificate"></textarea><br>
        <textarea id="details3" name="details3" rows="4" cols="50" placeholder="Enter Medical Issues (If any)"></textarea><br>
        <textarea id="details4" name="details4" rows="4" cols="50" placeholder="Additional information (If any)"></textarea><br>
    `;
    break;




            case 'Certificate of Indigency':
                note = `
                <p>Bring the following:</p>
                    <li>ID or Valid ID (if any)</li>
                    <li>Birth Certificate</li>
                `;
                frm = `
                    <textarea id="details3" name="details3" rows="4" cols="50" placeholder="Purpose for certificate"></textarea><br>

                `;
                break;

            default:
                note = '';
                frm = '';
        }

        // Update the HTML content for the note and form fields
        noteElement.innerHTML = note;
        frmElement.innerHTML = frm;
    });
});
</script>

   


    <input style="padding: 8px; border-radius: 10px; background-color:#6DC5D1 ; color: white; font-size:18; font-weight:500;border-color:#6DC5D1;"
           type="submit" value="Submit Request">
</form>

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
                window.location.href = 'requestpaper.php'; // Redirect after submission
            }
        };
        xhr.send(new URLSearchParams(new FormData(form)).toString());
    });
</script>





           <!-- <?php include('display.php'); ?> -->
        </section>
    </main>


    <script defer src="like.js"></script>
</body>

</html>
