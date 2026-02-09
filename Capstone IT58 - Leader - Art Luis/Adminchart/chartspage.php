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
            // Logic for user role
        } else if ($_SESSION["usertype"] === "user") {
            // Logic for admin role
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
    <title>Services</title>
     <link
      rel="icon"
      type="image/png"
      sizes="192x192"
      href="/Logo2.jpg"
    />
    <style>
        .rnrheader {  margin-top: -30px;margin-left: -42px;margin-right: -42px;
            background-color: #6DC5D1;
            border-top-right-radius: 7px;
            border-top-left-radius: 7px;
            color: white;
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
    background-color: white;  /* Light background color for sections */
    border: 1px solid #ddd;     /* Border around each section */
    padding: 0px 40px 40px 40px;
               /* Padding inside each section */
    border-radius: 5px;         /* Rounded corners for each section */
  
   margin-top: 30px;
   min-height:50px ;
   height:430px; 
   width: 280px;
}
.announcement-form:hover {
    
    background-color:#ffffffde;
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
    main{
    background: url(../logobg5.png);
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed; /* Makes the background fixed */
    /* Center the image */
    background-position: bottom;


}
    </style>


 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A==" crossorigin="anonymous" referrerpolicy="no-referrer"
      />


    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
     <script> function applyFilter() { document.getElementById("filterForm").submit(); } </script>
     <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>


<body>
<div style="text-align:center;">  
    <header></header>
 
   
</div>
   <button style="margin: 5px; position:absolute; margin-left:40%;" class="back-btn" onclick="userdashboard()"><i class="fa-solid fa-angles-left"></i> Go back to Main Dashboard</button>
<main> 
 
    <script>function userdashboard() { window.location.href = '../Dashboard/admin-side.php'; } </script>
    <script>function popupage() {window.location.href = 'populationpage.php';} </script>
    <script>function docupage() {window.location.href = 'documentpage.php';} </script>
    <script>function incipage() {window.location.href = 'incidentpage.php';} </script>
    <script>function weatherpage() {window.location.href = 'weather.php';} </script>

    <div>
 <section class="announcement-form" >
 <h5 class="rnrheader" style="  margin-top:0px;">Barangay Weather Forecast</h5>
                          
 <img class="servimg2" onclick="weatherpage()" src="img/weather.png" class="fas">
                        
                        <p>View current Barangay Weather.</p>
                        <font size = "-1"> Here you can view current weather updates for the specific Barangay. That offers detailed information on temperature.</font>
                       
</section>
    </div>



    <div>
            <section class="announcement-form">
                  
                         
                        <h5 class="rnrheader" style=" margin-top:0px;">Barangay Population Chart</h5>
                        <img class="servimg2" onclick="popupage()" src="img/popu.png" class="fas">
        
        
                    <p> View Barangay Statistics.</p>
                    <font size = "-1"> Provides visual representation of the population distribution within Barangay.That includes data such as ratios, gender, age and etc.</font>
           

           
            </section>
    </div>
    

    
    <div>
 <section class="announcement-form" >

<h5 class="rnrheader" style="  margin-top:0px;">Document Requests Chart
                        </h5>
                          <img onclick="docupage()"  class="servimg2" src="img/docu.png" class="fas">
                         
                          <p> View the numbers of requests.</p>
                          <font size = "-1"> Here you can view the chart about document requests with filters for different months and different types of documents . </font>
                          
                      
           
</section>
    </div>
           
                        
                  
                
    <div>
 <section class="announcement-form" >
    
                             <h5 class="rnrheader" style="  margin-top:0px;">Barangay Incident Charts</h5>
                            <img class="servimg2" onclick="incipage()" src="img/repo.png" class="fas">
                        
                          <p>View the incident numbers .</p>
                          <font size = "-1">Here you can see the incidents that are submitted by the reports of the residents . </font>
                        
           
</section>
    </div>
           
 
           
                         
                          
                   
                    
        
                    
                      
        
   

    <!-- nexttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttt-->
       








        </main>
    
</body>
</html>