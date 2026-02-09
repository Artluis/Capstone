<?php
include '../login/conn.php';
session_start();

if (!isset($_SESSION["email"])) {
    header("Location: ../login/login.php");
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

try {
    $sql = "SELECT * FROM profile WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['email' => $email]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("error:" . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Community/style.css">
    <title>Request</title>
    <style>
        .rnrheader {  margin-top: -30px;margin-left: -42px;margin-right: -42px;
            background-color: #6DC5D1;
            border-top-right-radius: 7px;
            border-top-left-radius: 7px;
            color: black;
            padding: 10px;
        }
        .container {
            margin: 0 auto;
            padding: 10px;
        }
        select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
        }
        .announcement-form {
            align-self: center;
            padding-top: 0;
        }
  
       
        .filchart {
            display: flex;
            gap: 10px;
            align-items: center;
            background-color: aliceblue;
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            
        }
        label {
            margin-right: 5px;
            font-size:x-small;
        }
        select {
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
      
        main {
    display: flex;
    flex-wrap: wrap;  /* Allows items to wrap onto multiple lines */
    gap: 20px;        /* Space between the sections */
    padding: 20px; 
    justify-content: center;  /* Padding around the container */
}

.announcement-form {
    flex: 1 1 calc(25% - 20px); /* Each section takes up half of the container minus the gap */
    box-sizing: border-box;     /* Ensures padding and border are included in the width */
    background-color: #f4f4f4;  /* Light background color for sections */
    border: 1px solid #ddd;     /* Border around each section */
    padding: 0px 40px 40px 40px;
               /* Padding inside each section */
    border-radius: 5px;         /* Rounded corners for each section */
  
   margin-top: 10px;
   min-height:50px ;
   height:430px; 
   width: 280px;
 
}
button:hover{font-weight: bold;background-color: #0056b3;}
button{background-color:#42b3c2;color:white;
border:none;
border-radius: 15px;
padding:15px;
}
/* Optional: Add responsiveness for smaller screens */
@media (max-width: 600px) {
    .announcement-form {
        flex: 1 1 100%;  /* Each section takes up the full width on small screens */
    }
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
	.card{height: 450px;}

    header{
        background-image: url(coco.png); 
        background-size:cover;
        background-color: aliceblue;
        background-repeat: no-repeat;
        height: 90px;
        
    }
 
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
     <script> function applyFilter() { document.getElementById("filterForm").submit(); } </script>
     <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>


<body>
  <div style="text-align:center;">  
    <header></header>
   <button style="margin: 5px;" class="back-btn" onclick="userdashboard()">Go back to Main Dashboard</button>
</div>
<main>
   
    <script>function userdashboard() { window.location.href = '../Dashboard/user-side.php'; } </script>
    <script>function popupage() {window.location.href = 'populationpage.php';} </script>
    <script>function docupage() {window.location.href = 'documentpage.php';} </script>
    <script>function incipage() {window.location.href = 'incidentpage.php';} </script>
    <script>function weatherpage() {window.location.href = 'weather.php';} </script>

    <div>
 <section class="announcement-form" >
 <h5 class="rnrheader" style="  margin-top:0px;">Barangay Weather Forecast</h5>
                          
 <img class="servimg2" onclick="weatherpage()" src="img/weather.png" class="fas">
                        
                        <p>View current Barangay Weather.</p>
                    <font size = "-1"> <p> Here you can view current weather updates for the specific barangay. That offers detailed information on temperature.</p></font>  
                       
</section>
    </div>



    <div>
            <section class="announcement-form">
                  
                         
                        <h5 class="rnrheader" style=" margin-top:0px;">Barangay Population Chart</h5>
                        <img class="servimg2" onclick="popupage()" src="img/popu.png" class="fas">
        
        
                    <p>View Barangay Statistics.</p>
                    <font size = "-1"> Provides visual representation of the population distribution within Barangay.That includes data such as ratios, gender, age and etc.</font>
           
            </section>
    </div>
    

    
    <div>
 <section class="announcement-form" >

<h5 class="rnrheader" style="  margin-top:0px;">Document Requests Chart
                        </h5>
                          <img onclick="docupage()"  class="servimg2" src="img/docu.png" class="fas">
                         
                          <p>Request Certificates and Barangay permits.</p>
                   
                          <font size = "-1"> It visualize the current status of document requests within an specific Barangay. </font>
                      
           
</section>
    </div>
           
                        
                  
                
    <div>
 <section class="announcement-form" >
    
                             <h5 class="rnrheader" style="  margin-top:0px;">Barangay Incident Charts</h5>
                            <img class="servimg2" onclick="incipage()" src="img/repo.png" class="fas">
                        
                          <p>Submit report about any relevant incidences in our barangay.</p>
                          <font size = "-1">Here you can file report and track the incidents within a specific Barangay. Including information of incident. </font>
                        
</section>
    </div>
           
 
           
                         
                          
                   
                    
        
                    
                      
        
   

    <!-- nexttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttt-->
       








        </main>
    
</body>
</html>