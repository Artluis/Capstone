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
    <title>Incident Reports</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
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
}

.pending-header {
    margin-top: -15px;margin-left: -12px;margin-right: -12px;
background-color: #42b3c2;
border-top-right-radius:7px; 
border-top-left-radius:7px; 
color: black;
padding:20px;
border: 3px solid red;

    }

    #incidentheader{
    margin-top: -15px;margin-left: 0px;margin-right: 0px;
background-color: #42b3c2;
border-top-left-radius: 10px;
border-top-right-radius: 10px;
color: black;
padding:10px;
font-size:16px;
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
        
        background-repeat: no-repeat;
        height: 110px;
            }
      

            button {
  outline: none;
  border: none;
  background: transparent;
  cursor: pointer;
}

.add-action-button {
        float: right;
        margin-left: 10px;
        padding: 5px 10px;
        border-radius: 10px;
        background-color: #4CAF50;
        color: white;
        border: none;
        cursor: pointer;
        background-color: red;
    }
    .modal {
        display: none; /* Hidden by default */
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
    }
    .modal-content {
        background-color: white;
        margin: 10% auto;
        padding: 20px;
        width: 300px;
        position: relative;
        text-align: center;
    }
    .close-button {
        position: absolute;
        top: 10px; right: 10px;
        font-size: 20px;
        cursor: pointer;
    }
    body{
    background: url(../logobg5.png);
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed; /* Makes the background fixed */
    /* Center the image */
   

}
    </style>
   
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A==" crossorigin="anonymous" referrerpolicy="no-referrer"
      />
</head>
<script> 
function userdashboard() { window.location.href = '../Dashboard/admin-side.php';}
function resolved() { window.location.href = 'adminincidentsolved.php';}
</script>
<body>
<div style="text-align:center;">  
    <header></header>
  
</div>

   

    <main>
        
        <section class="admin-panel">

        <div class="announcement-form" style="height:80px;">
        <h4  id="incidentheader">
               <span style="float:left;">
        <button style=" color:white;" onclick="userdashboard()" >
        <i class="fa-solid fa-angles-left">
        </i>Go Back</button></span>
        Residents' Reports
        
        <span style="float: right;"><button type="button" style=" color:white;" onclick="resolved()" >Resolved Reports <i class="fa-solid fa-angles-right"></i></button></span> 
        </h3>
    

       
   <form  method="GET" action="">
        <label style="font-size:smaller;" for="report_type">Report Type:</label>
        <select name="report_type" id="report_type">
            <option value="">All</option>
            <option value="Violations" <?= isset($_GET['report_type']) && $_GET['report_type'] == 'Violations' ? 'selected' : '' ?>>Violations</option>
            <option value="Lost and Found" <?= isset($_GET['report_type']) && $_GET['report_type'] == 'Lost and Found' ? 'selected' : '' ?>>Lost and Found</option>
            <option value="Concern" <?= isset($_GET['report_type']) && $_GET['report_type'] == 'Concern' ? 'selected' : '' ?>>Concern</option>
            <option value="Environmental Problem" <?= isset($_GET['report_type']) && $_GET['report_type'] == 'Environmental Problem' ? 'selected' : '' ?>>Environmental Problem</option>
            <option value="Blotter" <?= isset($_GET['report_type']) && $_GET['report_type'] == 'Blotter' ? 'selected' : '' ?>>Blotter</option>
        </select>

        <label  style="font-size:smaller;"  for="month">Month:</label>
        <input type="month" id="month" name="month" value="<?= isset($_GET['month']) ? $_GET['month'] : '' ?>">

        <input style="background-color:#42b3c2; border:none; border-radius:3px; padding:3px;" type="submit" value="Filter">
        
        
    </form>



    <div  id="modalForm" class="modal">
    <div class="modal-content">
        <span class="close-button" onclick="closeModal()">&times;</span>
      <form action="add_action_taken.php" method="POST" onsubmit="return confirmSubmission()">
  

<script>
    function confirmSubmission() {
        return confirm("Are you sure you want to submit this action?");
    }
</script>

            <h2>Add Action Taken</h2>
            <input type="hidden" id="postId" name="post_id">
            <label for="actionTaken">Action Taken:</label>
            <input type="text" id="actionTaken" name="action_taken" required>
            <button type="submit">Submit</button>
        </form>
    </div>
</div>

<!-- JavaScript for Modal Control and Passing post_id -->
<script>
    function openModal(postId) {
        document.getElementById("postId").value = postId;
        document.getElementById("modalForm").style.display = "block";
    }

    function closeModal() {
        document.getElementById("modalForm").style.display = "none";
    }
</script>



</div>
          <section  class="announcement-form">
       

          <?php
date_default_timezone_set('UTC');
include 'conn.php';

$reportTypeFilter = isset($_GET['report_type']) ? $_GET['report_type'] : '';
$monthFilter = isset($_GET['month']) ? $_GET['month'] : '';

try {
    $sql = "SELECT * FROM posts WHERE action_taken = 'Pending'"; // Filter only pending reports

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

    if (!empty($reportTypeFilter)) {
        $stmt->bindParam(':reportType', $reportTypeFilter, PDO::PARAM_STR);
    }

    if (!empty($monthFilter)) {
        $stmt->bindParam(':startDate', $startDate, PDO::PARAM_STR);
        $stmt->bindParam(':endDate', $endDate, PDO::PARAM_STR);
    }

    $stmt->execute();
    $result = $stmt;

    if ($result->rowCount() > 0) {
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            $postId = $row["id"];  // Assuming 'id' is the primary key
            $postTime = strtotime($row["timestamp"]);
            $formattedTime = date("F j, Y, g:i a", $postTime);
    
            echo '<div class="announcement">';
            echo '<h1 class="post-content pending-header">' . htmlspecialchars($row["report_type"]) . ' Post';
            echo '<button class="add-action-button" onclick="openModal(' . $postId . ')">+ Add Action</button>';
            echo '</h1>';
            echo '<p class="post-info">From: <strong>' . htmlspecialchars($row["name"]) . '</strong></p>';
            echo '<p class="post-content">' . htmlspecialchars($row["content"]) . '</p>';
            echo '<p class="post-time">' . $formattedTime . '</p>';
    
            // Check if an image is attached
            if (!empty($row["image_path"])) {
                echo '<div class="post-image-container">';
                echo '<img style="object-fit: cover;" src="' . htmlspecialchars($row["image_path"]) . '" alt="Posted Image">';
                echo '</div>';
            }
    
            echo '</div>';
        }
    } else {
        echo "0 results";
    }
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

$pdo = null;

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