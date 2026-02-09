<?php
include '../login/conn.php';
session_start();

// Check if the user is logged in
if (!isset($_SESSION["email"])) {
    header("Location: ../login/login.php");
    exit();
}

function checkUserRole() {
    if (isset($_SESSION["usertype"])) {
        if ($_SESSION["usertype"] === "admin") {
            // Logic for admin role
        } elseif ($_SESSION["usertype"] === "user") {
            // Logic for user role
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
    <title>Population Chart</title>
    <style>
        .chartheader {margin-left: -12px;margin-right: -12px;  margin-top: -15px;
            background-color: #6DC5D1;
            border-top-right-radius: 7px;
            border-top-left-radius: 7px;
            color: aliceblue;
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
            padding: 5px;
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
    padding-top:5px; 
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
 margin-left: 10px;margin-right:10px;
   margin-top: 20px;
   min-height:50px ;
   height: 470px;
  width: 550px;
 
}
canvas{margin-left:80px ;margin-right:80px ;}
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
    <!-- populationnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnn-->
    <section class="announcement-form">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <h3 class="chartheader"><span style="float:left; margin-left:35px;"><button style=" color:white;" onclick="userdashboard()" ><i class="fa-solid fa-angles-left"></i>Go Back</button></span> Population Pie Chart</h3>
        <div>
            <button onclick="fetchChartData('gender')">Gender</button>
            <button onclick="fetchChartData('relegion')">Religion</button>
            <button onclick="fetchChartData('civilstatus')">Civil Status</button>
            <button onclick="fetchChartData('Purok')">Purok</button>
        </div>
        <canvas id="populationChart" width="400" height="400"></canvas>
        <div id="analysis" style="margin-top: 20px; font-size: 16px;"></div>
        
        <script>
            let chart;

            function fetchAllData() {
                const filters = ['gender', 'relegion', 'civilstatus', 'Purok'];
                Promise.all(filters.map(filter => fetch(`populationchart.php?filter=${filter}`).then(response => response.json())))
                    .then(allData => {
                        const combinedData = {};
                        filters.forEach((filter, index) => {
                            combinedData[filter] = allData[index];
                        });
                        updateAnalysisTable(combinedData);
                    });
            }

            function fetchChartData(filter) {
                fetch(`populationchart.php?filter=${filter}`)
                    .then(response => response.json())
                    .then(data => {
                        updateChart(data);
                    });
            }

            function updateChart(data) {
                const labels = data.map(item => item.category);
                const counts = data.map(item => Number(item.count));

                const ctx = document.getElementById('populationChart').getContext('2d');

                if (chart) {
                    chart.destroy();
                }

                chart = new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: '# of Residents',
                            data: counts,
                            backgroundColor: [
                                'rgba(255, 99, 132, 0.2)',
                                'rgba(54, 162, 235, 0.2)',
                                'rgba(255, 206, 86, 0.2)',
                                'rgba(75, 192, 192, 0.2)',
                                'rgba(153, 102, 255, 0.2)',
                                'rgba(255, 159, 64, 0.2)'
                            ],
                            borderColor: [
                                'rgba(255, 99, 132, 1)',
                                'rgba(54, 162, 235, 1)',
                                'rgba(255, 206, 86, 1)',
                                'rgba(75, 192, 192, 1)',
                                'rgba(153, 102, 255, 1)',
                                'rgba(255, 159, 64, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true
                    }
                });
            }

            function updateAnalysisTable(combinedData) {
                const analysisTable = document.getElementById('analysisTable');
                let tableContent = '';

                for (let filter in combinedData) {
                    let data = combinedData[filter];
                    let total = data.reduce((sum, item) => sum + Number(item.count), 0);

                    if (filter === 'gender') {
                        let male = data.find(item => item.category === 'Male');
                        let female = data.find(item => item.category === 'Female');
                        let malePercentage = ((Number(male.count) / total) * 100).toFixed(2);
                        let femalePercentage = ((Number(female.count) / total) * 100).toFixed(2);
                        tableContent += `<tr><td>Gender</td><td>Population Distribution: The barangay has a gender distribution with males comprising ${malePercentage}% and females ${femalePercentage}% of the total population.</td></tr>`;
                    } else if (filter === 'civilstatus') {
                        let analysis = `Civil Status Breakdown: `;
                        data.forEach(item => {
                            let percentage = ((Number(item.count) / total) * 100).toFixed(2);
                            analysis += `${item.category} (${percentage}%), `;
                        });
                        tableContent += `<tr><td>Civil Status</td><td>${analysis.slice(0, -2)}.</td></tr>`; // Remove trailing comma and space, then add period
                    } else if (filter === 'relegion') {
                        let analysis = `Religious Affiliation: `;
                        data.forEach(item => {
                            let percentage = ((Number(item.count) / total) * 100).toFixed(2);
                            analysis += `${item.category} (${percentage}%), `;
                        });
                        tableContent += `<tr><td>Religion</td><td>${analysis.slice(0, -2)}.</td></tr>`; // Remove trailing comma and space, then add period
                    } else if (filter === 'Purok') {
                        let analysis = `Purok Population Distribution: `;
                        data.forEach(item => {
                            analysis += `P.${item.category} has ${Number(item.count)} residents, `;
                        });
                        tableContent += `<tr><td>Purok</td><td>${analysis.slice(0, -2)}.</td></tr>`; // Remove trailing comma and space, then add period
                    }
                }

                analysisTable.innerHTML = tableContent;
            }

            window.onload = () => {
                fetchAllData();
                fetchChartData('gender'); // Default chart data
            };
        </script>
    </section>
</div>
<div>
    <section class="announcement-form">
        <h3 class="chartheader">Analytical Statements</h3>
        <table id="analysisTable" border="1" style="width: 100%; margin-top: 20px;">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Analysis</th>
                </tr>
            </thead>
            <tbody>
                <!-- Analysis rows will be appended here -->
            </tbody>
        </table>
    </section>
</div>

    </main>
</body>
</html>