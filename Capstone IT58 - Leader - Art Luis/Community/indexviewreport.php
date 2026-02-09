<?php
include '../login/conn.php';
session_start();

// Check if the user is logged in
if(!isset($_SESSION["email"])) {
    header("Location: ../login/login.php");
    exit();
}

// Function to check the user's role
function checkUserRole() {
    if (isset($_SESSION["usertype"])) {
        if ($_SESSION["usertype"] === "user") {
            // User is a regular user, allow access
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

// Get the user's email from the session
$userEmail = $_SESSION["email"];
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
    <title>My Reports</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
body{
    background: url(../logobg5.png);
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed; /* Makes the background fixed */
    /* Center the image */
   


}


      .announcement-form {
    background-color: #ffffffde;
    border: 1px solid #ddd;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    margin: 15px auto;
    max-width: 550px;
    height: 400px;
    padding: 0px;
}

/* User info section */
.post-info {
    display: flex;
    align-items: center;
    margin-bottom: 10px;
}

.post-info .user-name {
    font-weight: bold;
    color: #1d2129;
    margin-right: 10px;
}

.post-info .timestamp {
    color: #606770;
    font-size: 14px;
}

/* Post content */
.post-content {
    font-size: 16px;
    color: #1d2129;
    margin-bottom: 10px;
}

/* Image container */
.post-image-container {
    margin: 10px 0;
    border-radius: 8px;
    overflow: hidden;
    max-width: 60%;
}

.post-image-container img {
    width: 60%;
    height: auto;
    display: block;
}

.normal-header  { 
    margin-top: -15px;margin-left: -12px;margin-right: -12px;
background-color: #42b3c2;
border-top-right-radius:7px; 
border-top-left-radius:7px; 
color: black;
padding:20px;
margin-bottom: 20px;
}

.pending-header {
    margin-top: -15px;margin-left: -12px;margin-right: -12px;
background-color: red;
border-top-right-radius:7px; 
border-top-left-radius:7px; 
color: black;
padding:20px;

    }

.button-container {
            display: flex;
            justify-content: center; /* Centers buttons horizontally within the container */
            gap: 10px; /* Adds space between buttons */
        }
        .btn {padding: 5px;background-color: #b4f6ff; border-color: #b4f6ff; border-radius: 5px;margin-left: 5px; color: black;}

        
        header{
            
        background-image: url(coco.png); 
        background-size:cover;
        background-color: aliceblue;
        background-repeat: no-repeat;
        height: 110px;
            }
      
            #incidentheader{
 
background-color: #42b3c2;
border-radius: 10px;
color: black;
padding:20px;
}
    button {
  outline: none;
  border: none;
  background: transparent;
  cursor: pointer;
}       
    </style>
  


</head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A==" crossorigin="anonymous" referrerpolicy="no-referrer"
/>
<script> function userdashboard() { window.location.href = 'index.php';}</script>
<body>
<div style="text-align:center;">  
    <header></header>
  
</div>

   

    <main>

    
        <section class="admin-panel">

   

          <section style="background-color:  #ffffffde;" class="announcement-form">
       <div style=" width:570px; border-radius: 10px;" class="normal-header">
       <span style="float:left;">
        <button style="  color:white;" onclick="userdashboard()" >
        <i class="fa-solid fa-angles-left">
        </i>Go Back</button></span>

       <form style=" font-size: 13px;" method="GET" action="">
            <label for="report_type">Report Type:</label>
            <select style="width: 110px;" name="report_type" id="report_type">
                <option value="">All</option>
                <option value="Violations" <?= isset($_GET['report_type']) && $_GET['report_type'] == 'Violations' ? 'selected' : '' ?>>Violations</option>
                <option value="Lost and Found" <?= isset($_GET['report_type']) && $_GET['report_type'] == 'Lost and Found' ? 'selected' : '' ?>>Lost and Found</option>
                <option value="Concern" <?= isset($_GET['report_type']) && $_GET['report_type'] == 'Concern' ? 'selected' : '' ?>>Concern</option>
                <option value="Environmental Problem" <?= isset($_GET['report_type']) && $_GET['report_type'] == 'Environmental Problem' ? 'selected' : '' ?>>Environmental Problem</option>
                <option value="Blotter" <?= isset($_GET['report_type']) && $_GET['report_type'] == 'Blotter' ? 'selected' : '' ?>>Blotter</option>
            </select>
            <label for="month">Month:</label>
            <input style="width: 110px;" type="month" id="month" name="month" value="<?= isset($_GET['month']) ? $_GET['month'] : '' ?>">
            <input type="submit" value="Filter">
        </form>
   </div>

          <?php
date_default_timezone_set('UTC');
include 'conn.php';
$userEmail = $_SESSION["email"];
$reportTypeFilter = isset($_GET['report_type']) ? $_GET['report_type'] : '';
$monthFilter = isset($_GET['month']) ? $_GET['month'] : '';

try {
    // Select only posts by the current user and exclude "Pending" action reports
    $sql = "SELECT * FROM posts WHERE email = :userEmail";

    // Add additional filters if present
    if (!empty($reportTypeFilter)) {
        $sql .= " AND report_type = :reportType";
    }

    if (!empty($monthFilter)) {
        $startDate = $monthFilter . '-01';
        $endDate = date("Y-m-t", strtotime($startDate)); // Get the last day of the month
        $sql .= " AND timestamp >= :startDate AND timestamp <= :endDate";
    }

    $sql .= " ORDER BY timestamp DESC";
    $stmt = $pdo->prepare($sql);

    // Bind parameters for the user's email and any filters
    $stmt->bindParam(':userEmail', $userEmail, PDO::PARAM_STR);

    if (!empty($reportTypeFilter)) {
        $stmt->bindParam(':reportType', $reportTypeFilter, PDO::PARAM_STR);
    }

    if (!empty($monthFilter)) {
        $stmt->bindParam(':startDate', $startDate, PDO::PARAM_STR);
        $stmt->bindParam(':endDate', $endDate, PDO::PARAM_STR);
    }

    $stmt->execute();
    $result = $stmt;

    // Display posts by the user
    if ($result->rowCount() > 0){ 
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            $postTime = strtotime($row["timestamp"]);
            $formattedTime = date("F j, Y, g:i a", $postTime);

            echo '<div class="announcement">';
            echo '<h1 class="post-content normal-header">' . htmlspecialchars($row["report_type"]) . '&nbsp;Post <span style="float:right;">' . $formattedTime . '</span></h1>';
            echo '<p class="post-info">From :&nbsp <strong>' . htmlspecialchars($row["name"]). '</strong></p>';
            echo '<p class="post-content">' . htmlspecialchars($row["content"]) . '</p>';

            // Check if an image is attached
            if (!empty($row["image_path"])) {
                echo '<div class="post-image-container">';
                echo '<img style="object-fit: cover;" src="' . htmlspecialchars($row["image_path"]) . '" alt="Posted Image">';
                echo '</div>';
            }
            echo '<h2 class="post-content">Action Taken</h2>';
            echo '<h5 class="post-content">' . htmlspecialchars($row["action_taken"]) . '</h5>';
            echo '</div>';
        }
    } else {
        echo "0 results";
    }
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

$pdo = null;

// Function to get likes count
function getLikesCount($pdo, $postId) {
    $sql = "SELECT COUNT(*) AS count FROM likes WHERE post_id = :postId";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':postId', $postId, PDO::PARAM_INT);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return $result['count'] ?? 0;
}
?>


        </section>
     </section>
        <!--  <?php include('display.php'); ?> -->


    

        













    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Admin Panel</p>
    </footer>
</body>

</html>
<?php
$conn->close();
?>