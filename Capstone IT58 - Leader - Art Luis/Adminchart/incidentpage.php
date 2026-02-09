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
    <title>Incident Report Chart</title>
    <style>
        .chartheader {margin-left: -12px;margin-right: -12px;  margin-top: -10px;
            background-color: #6DC5D1;
            border-top-right-radius: 7px;
            border-top-left-radius: 7px;
            color: white;
            padding: 5px;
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
            margin: 10px 0;
            font-size: 13px;
            text-align: left;
        }
        table th, table td {
            padding: 12px;
            border: 1px solid #ddd;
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
    justify-content: center;  /* Padding around the container */
}
h3{margin-bottom: 10px;}
.announcement-form {
    flex: 1 1 calc(50% - 20px); /* Each section takes up half of the container minus the gap */
    box-sizing: border-box;     /* Ensures padding and border are included in the width */
    background-color: white;  /* Light background color for sections */
    border: 1px solid #ddd;     /* Border around each section */
    padding: 0px 10px 40px 10px;
               /* Padding inside each section */
    border-radius: 5px;         /* Rounded corners for each section */
  
   margin-top: 5px;
   min-height:50px ;
   height: 465px;
  width: 560px;
}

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
   
    <main>
       

               

    <!-- nexttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttt-->
       
<div>
<section class="announcement-form">
<h3 class="chartheader"><span style="float:left; margin-left:35px;"><button style=" color:white;" onclick="userdashboard()" ><i class="fa-solid fa-angles-left"></i>Go Back</button></span> Incident Report Line Chart</h3>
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

    // Get the selected date range and report type from the form submission
    $startDate = isset($_POST['start_date']) ? $_POST['start_date'] : date('Y-m-d', strtotime('-30 days'));
    $endDate = isset($_POST['end_date']) ? $_POST['end_date'] : date('Y-m-d');
    $selectedType = isset($_POST['report_type']) ? $_POST['report_type'] : '';

    // SQL query to get the data filtered by the selected date range and report type
    $sql = "SELECT report_type, DATE(timestamp) AS date, COUNT(*) AS count 
            FROM posts 
            WHERE DATE(timestamp) BETWEEN '$startDate' AND '$endDate'
            GROUP BY report_type, DATE(timestamp)";
    $result = mysqli_query($conn, $sql);

    $reportTypes = [];
    $dates = [];
    $data = [];

    if (mysqli_num_rows($result) > 0) {
        // Fetch data
        while ($row = mysqli_fetch_assoc($result)) {
            $reportType = $row['report_type'];
            $date = $row['date'];
            $count = $row['count'];

            if (!isset($reportTypes[$reportType])) {
                $reportTypes[$reportType] = [];
            }
            $reportTypes[$reportType][$date] = $count;

            if (!in_array($date, $dates)) {
                $dates[] = $date;
            }
        }
    }

    // Sort dates
    sort($dates);

    // Prepare data for the chart
    $datasets = [];
    if ($selectedType && isset($reportTypes[$selectedType])) {
        $datasets[] = [
            'label' => $selectedType,
            'data' => array_map(function($date) use ($reportTypes, $selectedType) {
                return isset($reportTypes[$selectedType][$date]) ? $reportTypes[$selectedType][$date] : 0;
            }, $dates),
            'borderColor' => '#ff5733', // Example color, can be changed
            'fill' => false
        ];
    }

    // Get list of report types for the dropdown
    $reportTypeOptions = array_keys($reportTypes);

    // Close the connection
    mysqli_close($conn);

    // Encode the chart data as JSON
    $chartData = json_encode([
        'labels' => $dates,
        'datasets' => $datasets
    ]);
    ?>

    <!-- Form for selecting date range and report type -->
    <form method="post" action="">
        <label for="start_date">Start Date:</label>
        <input type="date" id="start_date" name="start_date" value="<?php echo htmlspecialchars($startDate); ?>">
        <label for="end_date">End Date:</label>
        <input type="date" id="end_date" name="end_date" value="<?php echo htmlspecialchars($endDate); ?>">
        <label for="report_type">Select Report Type:</label>
        <select id="report_type" name="report_type">
            <option value="">--Select Report Type--</option>
            <?php foreach ($reportTypeOptions as $type): ?>
                <option value="<?php echo htmlspecialchars($type); ?>" <?php echo ($type === $selectedType ? 'selected' : ''); ?>>
                    <?php echo htmlspecialchars($type); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input type="submit" value="Filter">
    </form>

    <!-- Canvas for the chart -->
    <canvas id="lineChart" width="800" height="400"></canvas>

    <!-- Summary Table -->
   

    <script>
        const chartData = <?php echo $chartData; ?>;

        const configLineChart = {
    type: 'line',
    data: {
        labels: chartData.labels,
        datasets: chartData.datasets
    },
    options: {
        scales: {
            x: {
                title: {
                    display: true,
                    text: 'Date'
                }
            },
            y: {
                title: {
                    display: true,
                    text: 'Number of Reports'
                }
            }
        },
        plugins: {
            legend: {
                display: true,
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
        elements: {
            point: {
                radius: 8, // Increase this value to make the points bigger
                hoverRadius: 10, 
            }
        }
    }
};

        // Create the line chart
        const lineChartCtx = document.getElementById('lineChart').getContext('2d');
        new Chart(lineChartCtx, configLineChart);
    </script>

</section>
</div>



<div>
<section  class="announcement-form">
<h3 class="chartheader">Incident Report Table</h3>
<p>Date Range:<?php
// Assuming $startDate and $endDate are in 'Y-m-d' format (e.g., '2024-07-30')

// Create DateTime objects from the start and end dates
$start = new DateTime($startDate);
$end = new DateTime($endDate);

// Format the dates to include the full month name
$startFormatted = $start->format('F j, Y'); // e.g., July 30, 2024
$endFormatted = $end->format('F j, Y'); // e.g., July 30, 2024

echo '<h3 style="margin:0; padding:0;">' . htmlspecialchars($startFormatted) . ' &nbsp; &nbsp; <small>to</small>  &nbsp; &nbsp;' . htmlspecialchars($endFormatted) . '</h3>';
?></p>
        <table style="width:500px;">
            <thead>
                <tr>
                    <th>Report Type</th>
                    <th>Total Count</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($reportTypes as $type => $reportCounts) {
                    $totalCount = array_sum($reportCounts);
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($type) . "</td>";
                    echo "<td>" . htmlspecialchars($totalCount) . "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </section>
</div>


    </main>
</body>
</html>