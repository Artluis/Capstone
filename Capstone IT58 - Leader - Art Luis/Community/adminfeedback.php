<?php
include '../login/conn.php';
session_start();

if(!isset($_SESSION["email"])) {
    header("Location: ../login/login.php");
}

function checkUserRole() {
    if (isset($_SESSION["usertype"])) {
        if ($_SESSION["usertype"] === "admin") {
            // User is an admin, allow access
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

// Database connection
$servername = "34.143.199.190";
$username = "root";
$password = "capstonedb";
$dbname = "it58";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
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
    <title>User Feedbacks</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
      
        .rnrheader  { 
		margin-top: -2px;margin-left: -12px;margin-right: -12px;
background-color: #42b3c2;
border-top-right-radius:7px; 
border-top-left-radius:7px; 
color: aliceblue;
padding:5px;
}
 
        .btn {padding: 5px;background-color: #b4f6ff; border-color: #b4f6ff; border-radius: 5px;margin-left: 5px; color: black;}
        main {
    display: flex;
    flex-wrap: wrap;  /* Allows items to wrap onto multiple lines */
    gap: 10px;        /* Space between the sections */
    padding: 5px; 
    padding-top: 5px;
    justify-content: center;  /* Padding around the container */
    height: 100%;
    
}

.announcement-form {
    flex: 1 1 calc(50% - 20px); /* Each section takes up half of the container minus the gap */
    box-sizing: border-box;     /* Ensures padding and border are included in the width */
    background-color: white;  /* Light background color for sections */
    border: 1px solid #ddd;     /* Border around each section */
    padding: 0px 10px 10px 10px;
               /* Padding inside each section */
    border-radius: 5px;         /* Rounded corners for each section */
   margin-top: 10px;
   min-height:50px ;
 
  
}
table {
    width: 100%;
    border-collapse: collapse;
    margin: 10px 0;
    font-size: 12px;
    text-align: left;
    border-radius: 5px;
   
  
}

/* Table Header */
table th {
    background-color: aliceblue;
    color: black;
    padding: 5px;
}

/* Table Rows */
table td {
    padding: 5px;
    border-bottom: 1px solid #ddd;
    width:16%;
    overflow: hidden;
}

/* Hover Effect for Rows */
table tr:hover {
    background-color: #f5f5f5;
}

/* Alternate Row Colors */
table tr:nth-child(even) {
    background-color: #f9f9f9;
}

/* Form Styles */


/* Form Labels and Selects */
form label, form select {
    margin-right: 7px;
    font-size: 12px;
}

/* Form Button */
form button {
    padding: 5px 8px;
    font-size: 12px;
    background-color: #42b3c2;
    color: white;
    border: none;
    cursor: pointer;
    border-radius: 5px;
}

form button:hover {
    background-color: #42b3a9;
}
.tdtd{width: 90px;}



.chart-container {
            width: 500px;
           
            margin: 0 auto;
        }
        .chart-title {
            text-align: center;
            margin-bottom: 20px;
        }

        header{
        background-image: url(coco.png); 
        background-size:cover;
        background-color: aliceblue;
        background-repeat: no-repeat;
        height: 110px;
            }
   button {
  outline: none;
  border: none;
  background: transparent;
  cursor: pointer;
}
h3{font-size: 18px;}

body{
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

</head>

<body >
<div style="text-align:center;">  
    <header></header>
  
</div>

   
          
           
<script>
    function userdashboard() { window.location.href = '../Dashboard/admin-side.php';}

</script>

<?php

// Variables for filter criteria
$selectedStarType = isset($_GET['star_type']) ? $_GET['star_type'] : 'information_star';
$selectedStarValue = isset($_GET['star_value']) ? $_GET['star_value'] : '';
$selectedMonth = isset($_GET['month']) ? $_GET['month'] : '';

// SQL query with filters
$sql = "SELECT * FROM user_feedback WHERE 1=1";

if ($selectedStarValue !== '') {
    $sql .= " AND $selectedStarType = $selectedStarValue";
}

if ($selectedMonth !== '') {
    $sql .= " AND MONTH(timestamp) = $selectedMonth";
}

// Ensure only the newest entry is selected
$sql .= " ORDER BY timestamp DESC";

$result = $conn->query($sql);

?>




    <main>
    <div>
    <section id="documentRequestsTable" class="announcement-form" style=" position: sticky;  top:20px; padding:0;">

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

 

  <script>
    document.addEventListener('DOMContentLoaded', (event) => {
        fetch('adminfeedbackfetch.php')
            .then(response => response.json())
            .then(data => {
                const labels = ['Service Access', 'System Performance', 'Navigation', 'User Interface', 'Overall Satisfac.'];
                const chartData = [
                    data.information_star,
                    data.userinterface_star,
                    data.navigation_star,
                    data.content_star,
                    data.overallsatisfaction_star
                ];
                const colors = ['#4caf50', '#8bc34a', '#cddc39', '#ffeb3b', '#ffc107'];

                const ctx = document.getElementById('starRatingChart').getContext('2d');
                const starRatingChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Average Rating',
                            data: chartData,
                            backgroundColor: colors
                        }]
                    },
                    options: {
                        indexAxis: 'y', // Makes the bar chart horizontal
                        scales: {
                            x: {
                                beginAtZero: true,
                                max: 5,
                                ticks: {
                                    callback: function(value) {
                                        return value;
                                    }
                                }
                            }
                        },
                        plugins: { legend: {
                display: false,
                position: 'top',
            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        let label = context.dataset.label || '';
                                        if (label) {
                                            label += ': ';
                                        }
                                        label += context.raw.toFixed(1);
                                        return label;
                                    }
                                }
                            }
                        }
                    }
                });
            });
    });
</script>



  <div  class="chart-container">
    <h3 class="chart-title rnrheader" style="margin-left:-0px;margin-right:-0px;"><span style="float:left; margin-left:35px;"><button style=" color:white;" onclick="userdashboard()" ><i class="fa-solid fa-angles-left"></i>Go Back</button></span>
    Star Ratings</h3>
    <canvas  id="starRatingChart"></canvas>
</div>

     
     
    </section>
    
  

</div>

        <div>
            <section style="width: 700px;" class="announcement-form">
            <h5 class="rnrheader">User Feedback</h5>
            <form method="get" action="">
    <label for="star_type">Select Category:</label>
    <select style="width: 120px;" name="star_type" id="star_type">
        <option value="information_star" <?php if($selectedStarType == 'information_star') echo 'selected'; ?>>Service Access</option>
        <option value="userinterface_star" <?php if($selectedStarType == 'userinterface_star') echo 'selected'; ?>>System Performance </option>
        <option value="navigation_star" <?php if($selectedStarType == 'navigation_star') echo 'selected'; ?>>Navigation</option>
        <option value="content_star" <?php if($selectedStarType == 'content_star') echo 'selected'; ?>>User Interface</option>
        <option value="overallsatisfaction_star" <?php if($selectedStarType == 'overallsatisfaction_star') echo 'selected'; ?>>Overall Satisfaction</option>
    </select>

    <label for="star_value">Filter by Star:</label>
    <select name="star_value" id="star_value">
        <option value="">All</option>
        <option value="1" <?php if($selectedStarValue == '1') echo 'selected'; ?>>1</option>
        <option value="2" <?php if($selectedStarValue == '2') echo 'selected'; ?>>2</option>
        <option value="3" <?php if($selectedStarValue == '3') echo 'selected'; ?>>3</option>
        <option value="4" <?php if($selectedStarValue == '4') echo 'selected'; ?>>4</option>
        <option value="5" <?php if($selectedStarValue == '5') echo 'selected'; ?>>5</option>
    </select>

    <label for="month">Filter by Month:</label>
    <select style="width: 80px;" name="month" id="month">
        <option value="">All</option>
        <option value="1" <?php if($selectedMonth == '1') echo 'selected'; ?>>January</option>
        <option value="2" <?php if($selectedMonth == '2') echo 'selected'; ?>>February</option>
        <option value="3" <?php if($selectedMonth == '3') echo 'selected'; ?>>March</option>
        <option value="4" <?php if($selectedMonth == '4') echo 'selected'; ?>>April</option>
        <option value="5" <?php if($selectedMonth == '5') echo 'selected'; ?>>May</option>
        <option value="6" <?php if($selectedMonth == '6') echo 'selected'; ?>>June</option>
        <option value="7" <?php if($selectedMonth == '7') echo 'selected'; ?>>July</option>
        <option value="8" <?php if($selectedMonth == '8') echo 'selected'; ?>>August</option>
        <option value="9" <?php if($selectedMonth == '9') echo 'selected'; ?>>September</option>
        <option value="10" <?php if($selectedMonth == '10') echo 'selected'; ?>>October</option>
        <option value="11" <?php if($selectedMonth == '11') echo 'selected'; ?>>November</option>
        <option value="12" <?php if($selectedMonth == '12') echo 'selected'; ?>>December</option>
    </select>

    <button type="submit">Filter</button>
</form>

<table border="1">
    <tr>
        <th>ID</th>
        <th>User</th>
        <th>Email</th>
        <th>Description</th>
        <th><?php 
            // Display the selected category name
            switch ($selectedStarType) {
                case 'information_star':
                    echo "Service Access Star";
                    break;
                case 'userinterface_star':
                    echo "System Performance Star";
                    break;
                case 'navigation_star':
                    echo "Navigation Star";
                    break;
                case 'content_star':
                    echo "User Interface Star";
                    break;
                case 'overallsatisfaction_star':
                    echo "Overall Satisfaction Star";
                    break;
            }
        ?></th>
        <th>Timestamp</th>
    </tr>

    <?php
    if ($result->num_rows > 0) {
        // Output data of each row
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["id"] . "</td>";
            echo "<td>" . $row["user"] . "</td>";
            echo "<td>" . $row["email"] . "</td>";
            echo "<td class='tdtd' >" . $row["description"] . "</td>";
            echo "<td>" . $row[$selectedStarType] . "</td>";
            echo "<td>" . $row["timestamp"] . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No results found</td></tr>";
    }
    $conn->close();
    ?>
</table>
            </section>
        </div>






    </main>


      


     

    <footer style="float:bottom;">
        <p>&copy; <?php echo date("Y"); ?> Admin Panel</p>
    </footer>
</body>

</html>
