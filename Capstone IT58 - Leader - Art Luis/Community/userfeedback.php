<?php 
include '../login/conn.php';
session_start();

// Check if the user is logged in
if(!isset($_SESSION["email"])){
    header("Location:../login/login.php");
    exit();
}

// Check the user role
function checkUserRole() {
    if (isset($_SESSION["usertype"])) {
        if ($_SESSION["usertype"] === "user") {
            // Do nothing for normal users
        } else if ($_SESSION["usertype"] === "admin"){
            // Admin-specific logic can go here
        }
    } else {
        header("Location: ../login/login.php");
        session_unset();
        exit();
    }
}

checkUserRole();

$email = $_SESSION['email'];

// Fetch user data from the profile table
$sql = "SELECT * FROM profile WHERE email = :email";
$stmt = $pdo->prepare($sql);
$stmt->execute(['email' => $email]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row) {
    $_SESSION['username'] = $row['username'];  // Assuming the column name for username is 'username'
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css"> <!-- Confirm this path -->
    <title>Request</title>
    <style>   
body{
    background: url(../logobg5.png);
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed; /* Makes the background fixed */
    /* Center the image */
    background-position: bottom;
height: 600px;

}
main{   
    
    display: flex;
    justify-content: center;
padding-top: 0;}

        .feedback-form {
            
          
        }
        form{ background-color:  #ffffffde;
              padding: 20px;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
          
            height: 100%;
        }
        .feedback-form h2 {
            margin-top: 0;
        }
        .feedback-form textarea, .feedback-form select {
            width: 85%;
            padding: 10px;
         
            margin-top: 20px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            resize: vertical;
        }
        .feedback-form .bbbutton {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 25%;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }
        .feedback-form .bbbutton:hover {
            background-color: rgba(173, 216, 230, 0.5);
            transform: scale(1.05);
        }

#reportheader {margin-top: 0 ;margin-left:0px;margin-right: 0px;
background-color: #6DC5D1;
border-top-right-radius:7px; 
border-top-left-radius:7px; 
color: black;
padding:20px;
}

    .container { margin: 0 auto;    
            padding: 10px;
           
        }
      
        


        .star-rating {
            background-color:  #ffffffde;
            direction: rtl;
            display: inline-flex;
            font-size: 2em;
            gap: 10px;
           
        }

        .star-rating input[type="radio"] {
            display: none;
        }

        .star-rating label {
            color: darkgray;
            cursor: pointer;
            transition: color 0.3s;
        }

        .star-rating input[type="radio"]:checked ~ label,
        .star-rating label:hover,
        .star-rating label:hover ~ label {
            color: #ffc700;
        }

        .star-rating input[type="radio"]:focus ~ label {
            color: #ffa500;
        }

        header{
        background-image: url(coco.png); 
        background-size:cover;
        background-color: aliceblue;
        background-repeat: no-repeat;
        height: 90px;
        margin-bottom:20px;
        
    }
.bbutton {
  outline: none;
  border: none;
  background: transparent;
  cursor: pointer;
}
        </style>


 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A==" crossorigin="anonymous" referrerpolicy="no-referrer"
      />
  

</head>
<?php
// Database connection parameters
$host = "34.143.199.190";
$username = "root";
$password = "capstonedb";
$dbname = "it58";

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_SESSION['email'];
    $user = $_SESSION['username'];
    $description = htmlspecialchars($_POST['description']);
    $information_star = intval($_POST['information_star']);
    $userinterface_star = intval($_POST['userinterface_star']);
    $navigation_star = intval($_POST['navigation_star']);
    $content_star = intval($_POST['content_star']);
    $overallsatisfaction_star = intval($_POST['overallsatisfaction_star']);

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO user_feedback (user, email, description, information_star, userinterface_star, navigation_star, content_star, overallsatisfaction_star) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiisii", $user, $email, $description, $information_star, $userinterface_star, $navigation_star, $content_star, $overallsatisfaction_star);

    // Execute the statement
    if ($stmt->execute()) {
        echo "<script>
                alert('Feedback Submitted Successfully!!');
              </script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>

<body>
<div  style="text-align:center;">  
    <header></header>
 
</div>
    
    <script>function userdashboard() { window.location.href = '../Dashboard/user-side.php'; }</script>

   
    
    <main >
        <section  class="announcement-form">
          <div class="feedback-form">

  <h3 id="reportheader"><span style="float:left; margin-left:35px;"> 
               
                    <button class="bbutton" style=" color:white;" onclick="userdashboard()" ><i class="fa-solid fa-angles-left"></i>Go Back</button></span> User Feedback</h3>

               <form method="post" action="" onsubmit="return confirmFeedback();">


<script>
function confirmFeedback() {
    return confirm("Are you sure you want to submit your feedback?");
}
</script>
                    <label for="user">Username: </label>
                    <input type="text" id="user" name="user" value="<?=$row['username'];?>" ><br><br>
                    <label for="email">Email: </label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_SESSION['email']); ?>" readonly><br><br>
                   

                    <div style="background-color: #ffffffe3;" class="star-rating">
                      
                        <input type="radio" id="information_star5" name="information_star" value="5" required />
                        <label for="information_star5">&#9733;</label>
                        <input type="radio" id="information_star4" name="information_star" value="4" required />
                        <label for="information_star4">&#9733;</label>
                        <input type="radio" id="information_star3" name="information_star" value="3" required />
                        <label for="information_star3">&#9733;</label>
                        <input type="radio" id="information_star2" name="information_star" value="2" required />
                        <label for="information_star2">&#9733;</label>
                        <input type="radio" id="information_star1" name="information_star" value="1" required />
                        <label for="information_star1">&#9733;</label>
                        <label for="information_star">:Information</label>
                    </div><br>

                    <div class="star-rating">
                        
                        <input type="radio" id="userinterface_star5" name="userinterface_star" value="5" required />
                        <label for="userinterface_star5">&#9733;</label>
                        <input type="radio" id="userinterface_star4" name="userinterface_star" value="4" required />
                        <label for="userinterface_star4">&#9733;</label>
                        <input type="radio" id="userinterface_star3" name="userinterface_star" value="3" required />
                        <label for="userinterface_star3">&#9733;</label>
                        <input type="radio" id="userinterface_star2" name="userinterface_star" value="2" required />
                        <label for="userinterface_star2">&#9733;</label>
                        <input type="radio" id="userinterface_star1" name="userinterface_star" value="1" required />
                        <label for="userinterface_star1">&#9733;</label>
                        <label for="userinterface_star">:User Interface</label>
                    </div><br>

                    <div class="star-rating">
                       
                        <input type="radio" id="navigation_star5" name="navigation_star" value="5" required />
                        <label for="navigation_star5">&#9733;</label>
                        <input type="radio" id="navigation_star4" name="navigation_star" value="4" required />
                        <label for="navigation_star4">&#9733;</label>
                        <input type="radio" id="navigation_star3" name="navigation_star" value="3" required />
                        <label for="navigation_star3">&#9733;</label>
                        <input type="radio" id="navigation_star2" name="navigation_star" value="2" required />
                        <label for="navigation_star2">&#9733;</label>
                        <input type="radio" id="navigation_star1" name="navigation_star" value="1" required />
                        <label for="navigation_star1">&#9733;</label>
                        <label for="navigation_star">:Navigation</label>
                    </div><br>

                    <div class="star-rating">
                      
                        <input type="radio" id="content_star5" name="content_star" value="5" required />
                        <label for="content_star5">&#9733;</label>
                        <input type="radio" id="content_star4" name="content_star" value="4" required />
                        <label for="content_star4">&#9733;</label>
                        <input type="radio" id="content_star3" name="content_star" value="3" required />
                        <label for="content_star3">&#9733;</label>
                        <input type="radio" id="content_star2" name="content_star" value="2" required />
                        <label for="content_star2">&#9733;</label>
                        <input type="radio" id="content_star1" name="content_star" value="1" required />
                        <label for="content_star1">&#9733;</label>
                        <label for="content_star">:Content</label>
                    </div><br>

                    <div class="star-rating">
                        
                        <input type="radio" id="overallsatisfaction_star5" name="overallsatisfaction_star" value="5" required />
                        <label for="overallsatisfaction_star5">&#9733;</label>
                        <input type="radio" id="overallsatisfaction_star4" name="overallsatisfaction_star" value="4" required />
                        <label for="overallsatisfaction_star4">&#9733;</label>
                        <input type="radio" id="overallsatisfaction_star3" name="overallsatisfaction_star" value="3" required />
                        <label for="overallsatisfaction_star3">&#9733;</label>
                        <input type="radio" id="overallsatisfaction_star2" name="overallsatisfaction_star" value="2" required />
                        <label for="overallsatisfaction_star2">&#9733;</label>
                        <input type="radio" id="overallsatisfaction_star1" name="overallsatisfaction_star" value="1" required />
                        <label for="overallsatisfaction_star1">&#9733;</label>
                        <label for="overallsatisfaction_star">:Overall Satisfaction</label>
                    </div><br><br>
                    <label for="description">Your Feedback:</label><br>
                    <textarea style="width:500px; height:50px;" id="description" name="description" rows="4" required></textarea><br><br>
                    <button class="bbbutton" type="submit">Submit</button>
                </form>
    </div>


        
         
        </section>
    </main>

  <!-- <?php include('display.php'); ?> -->
  
</body>

</html>
