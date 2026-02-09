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
     <link
      rel="icon"
      type="image/png"
      sizes="192x192"
      href="/Logo2.jpg"
    />
    <title>Document Request</title>
    <style>
        .chartheader {margin-left: -32px;margin-right: -32px;  margin-top: -40px;
            background-color: #6DC5D1;
            border-top-right-radius: 7px;
            border-top-left-radius: 7px;
            color: white;
            padding: 7px;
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
        #details {
            width: 64%;
            margin-left: 18%;
            margin-right: 18%;
        }
        .notediv {
            text-align: left;
            height: 140px;
            width: 97%;
            background-color: aliceblue;
            margin-bottom: 0px;
            padding: 15px;
            display: flex;
            flex-direction: column;
            justify-content: space-around;
        }
        table {
            width: 50%;
            border-collapse: collapse;
            margin: 25px 0;
            font-size: 18px;
            text-align: left;
        }
        table th, table td {
            padding: 10px;
            border: 1px solid #ddd;
            font-size: smaller;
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
        input[type="submit"] {
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            background-color: #007bff;
            color: white;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        main {
    display: flex;
    flex-wrap: wrap;  /* Allows items to wrap onto multiple lines */
    gap: 20px;        /* Space between the sections */
    padding: 20px; 
    padding-top: 5px;
    justify-content: center;  /* Padding around the container */
}

.announcement-form {
    flex: 1 1 calc(50% - 20px); /* Each section takes up half of the container minus the gap */
    box-sizing: border-box;     /* Ensures padding and border are included in the width */
    background-color: white;  /* Light background color for sections */
    border: 1px solid #ddd;     /* Border around each section */
    padding: 0px 30px 10px 30px;
               /* Padding inside each section */
    border-radius: 5px;         /* Rounded corners for each section */
  
   margin-top: 42px;
   min-height:50px ;
   height: 450px;
  width: 560px;
}
h3{margin-bottom: 10px;}
/* Optional: Add responsiveness for smaller screens */
@media (max-width: 600px) {
    .announcement-form {
        flex: 1 1 100%;  /* Each section takes up the full width on small screens */
    }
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
    <script>
        function applyFilter() {
            document.getElementById("filterForm").submit();
        }
    </script><script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div style="text-align:center;">  
    <header></header>
 
</div>
    <script>
        function userdashboard() {
            window.location.href = 'chartspage.php';
        }
    </script>
     
    <main style="background-color: aliceblue;">
       

               

    <!-- nexttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttt-->
       
<div>
<section " class="announcement-form">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <?php
    // Database connection parameters
    $host = "34.143.199.190";
    $username = "root";
    $password = "capstonedb";
    $dbname = "it58";

    // Create connection
    $conn = mysqli_connect($host, $username, $password, $dbname);

    // Check connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Get the selected year and month from the form submission, default to the current year and month
    $selectedYear = isset($_POST['year']) ? $_POST['year'] : date('Y');
    $selectedMonth = isset($_POST['month']) ? $_POST['month'] : date('m');

    // SQL query to get the data filtered by the selected year and month
    $sql = "SELECT document_type, COUNT(*) AS count 
            FROM document_requests 
            WHERE YEAR(request_date) = '$selectedYear' AND MONTH(request_date) = '$selectedMonth'
            GROUP BY document_type";
    $result = mysqli_query($conn, $sql);

    $labels = [];
    $data = [];

    if (mysqli_num_rows($result) > 0) {
        // Fetch data
        while ($row = mysqli_fetch_assoc($result)) {
            $labels[] = $row["document_type"];
            $data[] = $row["count"];
        }
    }

    // Prepare data for the table
    $tableData = [];
    mysqli_data_seek($result, 0); // Reset result pointer
    while ($row = mysqli_fetch_assoc($result)) {
        $tableData[] = $row;
    }

    // Close the connection
    mysqli_close($conn);

    // Encode the chart data as JSON
    $chartData = json_encode([
        'labels' => $labels,
        'data' => $data
    ]);
    ?>

    <h3 class="chartheader"><span style="float:left; margin-left:35px;"><button style=" color:white;" onclick="userdashboard()" ><i class="fa-solid fa-angles-left"></i>Go Back</button></span> Document Requests Chart</h3>

    <!-- Form for selecting the month and year -->
    <form method="post" action="" class="filchart">
        <label for="year">Select Year:</label>
        <select id="year" name="year">
            <?php
            // Generate options for the last 5 years
            $currentYear = date('Y');
            for ($i = 0; $i < 5; $i++) {
                $year = $currentYear - $i;
                echo "<option value='$year'" . ($year == $selectedYear ? ' selected' : '') . ">$year</option>";
            }
            ?>
        </select>

        <label for="month">Select Month:</label>
        <select id="month" name="month">
            <?php
            // Generate options for all 12 months
            for ($i = 1; $i <= 12; $i++) {
                $month = str_pad($i, 2, '0', STR_PAD_LEFT); // Pad single digit months with a leading zero
                $monthName = date('F', mktime(0, 0, 0, $i, 10)); // Get month name
                echo "<option value='$month'" . ($month == $selectedMonth ? ' selected' : '') . ">$monthName</option>";
            }
            ?>
        </select>

        <input type="submit" value="Filter">
    </form>

    <canvas id="documentChart" width="700" height="500"></canvas>

    <!-- Table to display data -->
  
</section>

<script>
   const chartData = <?php echo $chartData; ?>;

// Colors for the chart
const backgroundColors = [
    'rgba(75, 192, 192, 0.2)',
    'rgba(153, 102, 255, 0.2)',
    'rgba(255, 159, 64, 0.2)',
    'rgba(255, 99, 132, 0.2)',
    'rgba(54, 162, 235, 0.2)',
    'rgba(255, 206, 86, 0.2)',
    'rgba(201, 203, 207, 0.2)',
    'rgba(255, 99, 71, 0.2)'
];

const borderColors = [
    'rgba(75, 192, 192, 1)',
    'rgba(153, 102, 255, 1)',
    'rgba(255, 159, 64, 1)',
    'rgba(255, 99, 132, 1)',
    'rgba(54, 162, 235, 1)',
    'rgba(255, 206, 86, 1)',
    'rgba(201, 203, 207, 1)',
    'rgba(255, 99, 71, 1)'
];

// Data for the chart
const datasets = chartData.labels.map((label, index) => ({
    label: label,
    data: chartData.labels.map((_, i) => i === index ? chartData.data[index] : 0),
    backgroundColor: backgroundColors[index % backgroundColors.length],
    borderColor: borderColors[index % borderColors.length],
    borderWidth: 1
}));

// Chart configuration
const configDocumentChart = {
    type: 'bar',
    data: {
        labels: chartData.labels,
        datasets: datasets
    },
    options: {
        scales: {
            xAxes: [{
                barThickness: 20
            }]
        },
        plugins: {
            legend: {
                display: false,
                position: 'top',
            },
            tooltip: {
                enabled: true,
                callbacks: {
                    label: function(context) {
                        return context.dataset.label + ': ' + context.raw;
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Number of Requests'
                }
            },
            x: {
                title: {
                    display: true,
                    text: 'Document Type'
                }
            }
        }
    }
};

// Create the document request chart
const documentChartCtx = document.getElementById('documentChart').getContext('2d');
new Chart(documentChartCtx, configDocumentChart);
</script>
        </div>
<div>
<section class="announcement-form">
<h3 class="chartheader">Document Requests Table</h3>

<?php
$selectedMonthName = DateTime::createFromFormat('!m', $selectedMonth)->format('F');
?>

    <?php echo '<h3><small>As of :</small> ' . htmlspecialchars($selectedMonthName) . '  &nbsp; ' . htmlspecialchars($selectedYear) . '</h3>';?>




    <table border="1" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>Document Type</th>
                <th>Number of Requests</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tableData as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['document_type']); ?></td>
                    <td><?php echo htmlspecialchars($row['count']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</section>


</div>


    </main>
</body>
</html>