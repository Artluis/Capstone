<?php
error_reporting(E_ALL);  // Report all PHP errors
ini_set('display_errors', 1);  // Display errors on screen
include '../login/conn.php';
session_start();

if(!isset($_SESSION["email"])) {
    header("Location: ../login/login.php");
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

// Fetch all document requests
$sql = "SELECT id, name, email, document_type, details, request_date, pickup_date FROM document_requests";
$result = $conn->query($sql);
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
    
    <title>Document Request</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
        thead{background-color:#b4f6ff;}
        .rqs {
            box-shadow: 0px 0px 10px rgba(0,0,0,.5);
        border-radius: 8px;}
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #b4f6ff;
        }
        .rnrheader  { 
		margin-top: -20px;margin-left: -20px;margin-right: -20px;
background-color: #42b3c2;
border-top-right-radius:7px; 
border-top-left-radius:7px; 
color: aliceblue;
padding:15px;
}
.button-container {
            display: flex;
            justify-content: center; /* Centers buttons horizontally within the container */
            gap: 10px; /* Adds space between buttons */
        }
        .btn {padding: 5px;background-color: #b4f6ff; border-color: #b4f6ff; border-radius: 5px;margin-left: 5px; color: black;}

        from{display: inline;}

        #documentRequestsTable {
            display: none;}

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


}
.rqsd{background-color:white;
    border-radius:10px;
}

    </style>
   

 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A==" crossorigin="anonymous" referrerpolicy="no-referrer"
      />



</head>

<body>
<div style="text-align:center;">  
    <header></header>

</div>

    <main>
        <section class="admin-panel">
          
           
<script>
    function userdashboard() {
   
	
    window.location.href = '../Dashboard/admin-side.php';
}
</script>
    <main style="background-color: white; font-size: smaller;" class="rqs" id="docreq">
        

        <section class="announcements">
      
        <h3 class="rnrheader"><span style="float:left; margin-left:35px;"><button style=" color:white;" onclick="userdashboard()" ><i class="fa-solid fa-angles-left"></i>Go Back</button></span> Document Requests <span style="float:right; "><button type="button" class="btn" 
        style="background-color:#42b3c2; border:none; color:white; margin-top:-6px;" id="showButton" 
        onclick="showTable()">Show Completed Requests<i class="fa-solid fa-angles-right"></i></button></span></h3>
    <table>
        <thead >
            <tr >
                <th>ID</th>
                <th>Name</th>
                <th >Email</th>
                <th>Document Type</th>
                <th>Details</th>
                <th>Request Date</th>
                <th>Pickup Date</th>
                <th style="padding-right:10px;">Action</th>
            </tr>
        </thead>
        <?php
// Database connection
$servername = "34.143.199.190";
$username = "root";
$password = "capstonedb";
$dbname = "it58";
$conn = new mysqli($servername, $username, $password, $dbname);
// Query to select rows where status is not equal to 1
$sql = "SELECT * FROM document_requests WHERE reqstatus != 1 ORDER BY request_date DESC";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $rowemail = htmlspecialchars($row['email']); // Escape email for safety
        $rowId = htmlspecialchars($row['id']); // Unique identifier for the row
        echo "<tr>";
        echo "<td>" . $rowId . "</td>";
        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
        echo "<td>" . htmlspecialchars($row['document_type']) . "</td>";
        echo "<td>" . htmlspecialchars($row['details']) . "</td>";
        echo "<td>" . htmlspecialchars($row['request_date']) . "</td>";
        echo "<td>" . ($row['pickup_date'] ? htmlspecialchars($row['pickup_date']) : 'Not Set') . "</td>";
        echo "<td>";
        echo "<div class='button-container'>";

        // Form to set pickup date
        echo "<form action='process_request.php' method='POST' style='display: inline;'>";
        echo "<input type='hidden' name='id' value='" . $rowId . "'>";
        echo " <input type='datetime-local' id='pickupDateTime' name='pickup_date' required>";
        echo "<input class='btn btn-info' type='submit' value='Set Pickup Date and Time'> ";
        echo "</form>";

        // Button to show user info
        echo "<button class='btn btn-info' onclick=\"showUserInfo('$rowemail')\">Show Info</button>";

        // Form to update status with confirmation
       echo "<form id='update-status-form-" . $rowId . "' action='requeststatus.php' method='POST' style='display: inline; margin-left: 5px;'>";
echo "<input type='hidden' name='id' value='" . $rowId . "'>"; // Use id here
echo "<button type='button' class='btn btn-warning' onclick=\"confirmStatusUpdate('" . $rowId . "')\">Move to Done</button>";
echo "</form>";

        echo "</div>";
        echo "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='8'>No document requests found</td></tr>";
}


?>
  <script>
        // Get the current date and time
        let now = new Date();

        // Format the current date and time to 'YYYY-MM-DDTHH:MM' format for datetime-local input
        let currentDateTime = now.toISOString().slice(0,16);

        // Set the min attribute of the input to today's date and time
        document.getElementById("pickupDateTime").setAttribute('min', currentDateTime);
    </script>

<script>
function confirmStatusUpdate(rowId) {
    if (confirm("Are you sure you want to move this request to done?")) {
        var form = document.getElementById('update-status-form-' + rowId);
        if (form) {
            form.submit(); // Submit the form with ID to update status
        } else {
            console.error('Form not found for ID: ' + rowId);
        }
    }
}

</script>
    </table>






        </section>
    </main>

<section>
<div class="container">
       

    <!-- User Info Modal -->
    <div class="modal" id="userInfoModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">User Information</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body" id="userInfoContent">
                    <!-- User information will be displayed here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
   
            <div class="modal fade" id="userInfoModal" tabindex="-1" role="dialog" aria-labelledby="userInfoModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="userInfoModalLabel">User Information</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="userInfoContent">
                    <!-- User information will be displayed here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script>
        function showUserInfo(email) {
            $.ajax({
                url: 'requestadminpaperfetch.php',
                type: 'POST',
                data: { email: email },
                success: function(response) {
                    $('#userInfoContent').html(response);
                    $('#userInfoModal').modal('show');
                }
            });
        }
    </script>
          
        </section>
        
        
 <main class="rqsd" >
     <section id="documentRequestsTable" class="announcements">
     <?php
        // Fetch data where reqstatus = 1
   
        $sql = "SELECT * FROM document_requests WHERE reqstatus = 1 ORDER BY pickup_date DESC";

        $stmt = $pdo->query($sql);
        ?>
     
     
         <h3 class="rnrheader"><span style="float:left; margin-left:35px;"><button style=" color:white;" onclick="userdashboard()" ><i class="fa-solid fa-angles-left"></i>Go Back</button></span>Completed Document Requests
         <span style="float:right;" ><button style="background-color:#42b3c2; border:none; color:white; margin-top:-6px;" class="btn" id="hideButton" onclick="hideTable()" style="display: none;">Hide Completed Requests<i class="fa-solid fa-angles-right"></i></button></span>
         </h3>  <thead></thead>
        <table border="1" >
     
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Document Type</th>
                    <th>Details</th>
                    <th>Request Date</th>
                    <th>Pickup Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($stmt->rowCount() > 0) {
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['document_type']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['details']) . "</td>";
                        echo "<td>" . $row['request_date'] . "</td>";
                        echo "<td>" 
    . ($row['pickup_date'] ? $row['pickup_date'] : 'Not Set') 
    . "<button class='btn btn-info' onclick=\"showUserInfo('" . $row['email'] . "')\">Show Info</button>"
    . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>No document requests found</td></tr>";
                }
                ?>
            </tbody>
        </table>
     
        <script>
            function showTable() {
                document.getElementById('documentRequestsTable').style.display = 'block';
                document.getElementById('showButton').style.display = 'none';
                document.getElementById('docreq').style.display = 'none';
                document.getElementById('hideButton').style.display = 'inline';
                document.getElementsByClassName('rqsd')[0].style.boxShadow = '0px 0px 10px rgba(0,0,0,.5)';

            }
     
            function hideTable() {
                document.getElementById('documentRequestsTable').style.display = 'none';
                document.getElementById('showButton').style.display = 'inline';
                document.getElementById('docreq').style.display = 'block';
                document.getElementById('hideButton').style.display = 'none';
                document.getElementsByClassName('rqsd')[0].style.boxShadow = 'none';
    
            }
        </script>
        <!-- <a href="admin_view_posts.php">View Posts</a> -->
        
     
     
     
     </section>
 </main>














    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Admin Panel</p>
    </footer>
</body>

</html>
<?php
$conn->close();
?>