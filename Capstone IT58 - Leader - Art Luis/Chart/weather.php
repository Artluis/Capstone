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
     <link
      rel="icon"
      type="image/png"
      sizes="192x192"
      href="/Logo2.jpg"
    />
    <title>Weather Forecast</title>
    <style>
        body{background-color: white;}
      
        .chartheader {margin-top:-2px ;margin-left:-2px;margin-right:-2px;margin-bottom: 5px;
            background-color: #42b3c2;
            border-top-right-radius: 7px;
            border-top-left-radius: 7px;
            color: black;
            padding: 10px;
            border-bottom: 2px solid #ddd;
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
         /* Space between the sections */
    padding: 20px; 
    padding-top: 0;
    justify-content: center;  /* Padding around the container */
}

.announcement-form {
    flex: 1 1 calc(50% - 20px); /* Each section takes up half of the container minus the gap */
    box-sizing: border-box;     /* Ensures padding and border are included in the width */
    background-color: aliceblue;  /* Light background color for sections */
    border: 1px solid #ddd;     /* Border around each section */
    padding: 0px 40px 40px 40px;
               /* Padding inside each section */
    border-radius: 5px;         /* Rounded corners for each section */
  
   margin-top: 42px;
   min-height:50px ;
   height: 610px;
  width: 690px;
}

/* Optional: Add responsiveness for smaller screens */
@media (max-width: 600px) {
    .announcement-form {
        flex: 1 1 100%;  /* Each section takes up the full width on small screens */
    }
}
#weatherdiv {width: 100%;
    font-family: Arial, sans-serif;
   
    color: black;
    margin: 0;
    padding: 0;
    display: flex;
    gap: 20px;
    align-items: start;
    height: 100vh;
}

.weather-section {
    width: 48%;
    padding: 20px;
    background-color: #42b3c2;
    border-radius: 10px;
    box-shadow: 4px 4px 4px 8px rgba(0, 0, 0, 0.3);
    margin-left: 0;
}
#weathertable {
    width: 48%;
    padding: 2px;
    background-color: #42b3c2;
    border-radius: 10px;
    box-shadow: 4px 4px 4px 8px rgba(0, 0, 0, 0.3);
    height: 77vh;
}
.current-weather {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.current-weather img {
    width: 50px;
}

.weather-details {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
}

.weather-details div {
    text-align: center;
}

.forecast {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
}

.forecast-day {
    text-align: center;
}

.forecast-day img {
    width: 40px;
}
table {border:3px solid #ddd; 
            width: 100%;
            padding: 20px;
            border-collapse: collapse;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 3px solid #ddd;
        }
        th {
            background-color:  #42b3c2;
         
        }

        header{
        background-image: url(coco.png); 
        background-size:cover;
        background-color:  #42b3c2;
        background-repeat: no-repeat;
        height: 90px;
        
    }      

    button {
  outline: none;
  border: none;
  background: transparent;
  cursor: pointer;
}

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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function applyFilter() {
            document.getElementById("filterForm").submit();
        }
    </script><script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div style="text-align:center;">  
    <header></header>    <script>
        function userdashboard() {
            window.location.href = '../Dashboard/user-side.php';
        }
    </script>
         
  
</div>

        

    <main style="margin-top:15px;">
       

               

    <!-- nexttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttttt-->
    <div id="weatherdiv">
    <div class="weather-section"><span style="float: left; margin: -15px -10px 0 0 ;"> <button class="back-btn" onclick="userdashboard()"><i class="fa-solid fa-angles-left"></i> Go back</button></span>
    
        <div class="current-weather">
            <div>
                <h2 style="border-bottom: 2px solid #ddd;" id="location"></h2>
                <p id="temperature"></p>
                <p id="description"></p>
            </div>
            <img id="icon" src="" alt="Weather Icon">
        </div>
        <div class="weather-details">
            <div>
                <h3>Precipitation</h3>
                <p id="precipitation"></p>
            </div>
            <div>
                <h3>Humidity</h3>
                <p id="humidity"></p>
            </div>
            <div>
                <h3>Wind</h3>
                <p id="wind"></p>
            </div>
        </div>
        <div class="forecast" id="forecast"></div>
    </div>

    <div id="weathertable"> 
    <h2 class="chartheader">Weather Data Table</h2>
    </div>

    <script>
        const apiKey = 'edbd4540829c4daea76115353243007'; // Replace with your WeatherAPI key
        const city = 'Guagua,Pampanga'; // Replace with your city

        async function getWeatherData() {
            const response = await fetch(`https://api.weatherapi.com/v1/current.json?key=${apiKey}&q=${city}`);
            const data = await response.json();
            displayCurrentWeather(data);
        }

        function displayCurrentWeather(data) {
            document.getElementById('location').textContent = `${data.location.name}, ${data.location.region}`;
            document.getElementById('temperature').textContent = `${Math.round(data.current.temp_c)}°C`;
            document.getElementById('description').textContent = data.current.condition.text;
            document.getElementById('icon').src = data.current.condition.icon;
            document.getElementById('precipitation').textContent = `${data.current.precip_mm} mm`;
            document.getElementById('humidity').textContent = `${data.current.humidity}%`;
            document.getElementById('wind').textContent = `${data.current.wind_kph} km/h`;

            // Create weather analytics table
            createWeatherTable(data);
        }

        function createWeatherTable(data) {
            const weatherTable = document.getElementById('weathertable');
            const table = document.createElement('table');

            const headerRow = document.createElement('tr');
            const headers = ['Metric', 'Value'];
            headers.forEach(headerText => {
                const header = document.createElement('th');
                header.textContent = headerText;
                headerRow.appendChild(header);
            });
            table.appendChild(headerRow);

            const metrics = {
                'Location': `${data.location.name}, ${data.location.region}`,
                'Temperature': `${Math.round(data.current.temp_c)}°C`,
                'Condition': data.current.condition.text,
                'Precipitation': `${data.current.precip_mm} mm`,
                'Humidity': `${data.current.humidity}%`,
                'Wind Speed': `${data.current.wind_kph} km/h`
            };

            for (const [metric, value] of Object.entries(metrics)) {
                const row = document.createElement('tr');
                const metricCell = document.createElement('td');
                metricCell.textContent = metric;
                row.appendChild(metricCell);
                const valueCell = document.createElement('td');
                valueCell.textContent = value;
                row.appendChild(valueCell);
                table.appendChild(row);
            }

            weatherTable.appendChild(table);
        }

        async function getForecastData() {
            const response = await fetch(`https://api.weatherapi.com/v1/forecast.json?key=${apiKey}&q=${city}&days=7`);
            const data = await response.json();
            displayForecast(data);
        }

        function displayForecast(data) {
            const forecastElement = document.getElementById('forecast');
            forecastElement.innerHTML = '';

            data.forecast.forecastday.forEach(day => {
                const date = new Date(day.date).toLocaleDateString('en-US', { weekday: 'short' });
                const icon = day.day.condition.icon;
                const temp = `${Math.round(day.day.avgtemp_c)}°C`;

                forecastElement.innerHTML += `
                    <div class="forecast-day">
                        <p>${date}</p>
                        <img src="${icon}" alt="Weather Icon">
                        <p>${temp}</p>
                    </div>
                `;
            });
        }

        getWeatherData();
        getForecastData();
    </script>
    </div>



    </main>
</body>
</html>