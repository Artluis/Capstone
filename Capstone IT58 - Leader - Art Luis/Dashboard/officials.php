<?php include '../login/conn.php';
session_start();
if(!isset($_SESSION["email"])){
    header("Location:../login/login.php");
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

    $sql ="SELECT * FROM profile WHERE email ='$email'";
    $stmt = $pdo->query($sql);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Community/style.css"> <!-- Confirm this path -->
     <link
      rel="icon"
      type="image/png"
      sizes="192x192"
      href="/Logo2.jpg"
    />
    <title>Officials Chart</title>
    <style>   

    header{
        background-image: url(coco.png); 
        background-size:cover;
        background-color: aliceblue;
        background-repeat: no-repeat;
        height: 90px;
        
    }

#reportheader {margin-top: -5px;margin-left: -0px;margin-right: -0px;
background-color: #6DC5D1;
border-top-right-radius:7px; 
border-top-left-radius:7px; 
color: aliceblue;
padding:10px;
}

    .container { margin: 0 auto;    
            padding: 10px;
        }
        select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
        }
        .announcement-form {margin-left: 18%;
            background-color: rgba(0, 0, 0,  0.2);
            margin-right: 18%; 
        padding-top: 0;
        display: flex;
            flex-direction: column;
            justify-content: center; /* Distribute space evenly */
    }




      

            .officials {
            display: flex;
            flex-wrap: wrap;
           
        }
        .official {
    border: 2px solid #6DC5D1; /* Border color */
    border-radius: 15px; /* Rounded corners */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Shadow effect */
    margin: 17px;
    padding: 10px;
    width: 200px;
    text-align: center;
    transition: transform 0.2s; /* Smooth transition for hover effect */
    background-color:aliceblue;
}

.official:hover {
    transform: scale(1.05); /* Slightly enlarge on hover */
}
        .official img {
    width: 150px;  /* Set the fixed width */
    height: 180px; /* Set the fixed height */
    object-fit: cover; /* Ensures the image covers the entire area without distortion */
}
        .edit-button {
            margin-top: 10px;
            padding: 5px 10px;
            cursor: pointer;
            background-color: #6DC5D1;
            color: white;
            border: none;
            border-radius: 5px;
        }
        .popup {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }
        .popup-content {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            width: 300px;
        }
        .close-button {
            background-color: #6DC5D1;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 5px 10px;
            cursor: pointer;
        }
        .custom::-webkit-file-upload-button{
    background:#42b3c2;
    color:white;
    border:none;
    border-radius:4px;
    height:40px;
    width:35%;
    cursor:pointer;
        
        
main{padding:10px;}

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
   

}  
        </style>


 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A==" crossorigin="anonymous" referrerpolicy="no-referrer"
      />

  

</head>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $officials = json_decode(file_get_contents('officials.json'), true);
    
    foreach ($officials as &$official) {
        if ($official['position'] == $_POST['position']) {
            $official['name'] = $_POST['name'];
            if (!empty($_FILES['image']['name'])) {
                $target_dir = "uploads/";
                $target_file = $target_dir . basename($_FILES["image"]["name"]);
                move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
                $official['image'] = $target_file;
            }
            break;
        }
    }
    
    file_put_contents('officials.json', json_encode($officials));
    header("Location: officials.php");
    exit();
}

$officials = json_decode(file_get_contents('officials.json'), true);
?>
<body style=" background: url(../logobg5.png);  background-size: cover;    background-repeat: no-repeat;
    background-attachment: fixed; ">
    <header>
      
     
    </header>
<script>  
function userdashboard() { window.location.href = '../Dashboard/admin-side.php';}

</script>
    <main >
    
        <section style="background-color: #ffffffde;" class="announcement-form">
        <h3 id="reportheader"><span style="float:left; margin-left:35px;"><button style=" background-color:#6DC5D1; border:none; color:white;" onclick="userdashboard()" ><i class="fa-solid fa-angles-left"></i>Go Back</button></span>
        Barangay Officials</h3>

      

        <div class="officials">
        <?php foreach ($officials as $official): ?>
            <div class="official">
                <img src="<?php echo $official['image']; ?>" alt="<?php echo $official['name']; ?>">
                <h3><?php echo $official['name']; ?></h3>
                <p><?php echo $official['position']; ?></p>
                <button class="edit-button" onclick="openEditPopup('<?php echo $official['position']; ?>', '<?php echo $official['name']; ?>')">Edit</button>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="popup" id="editPopup">
        <div class="popup-content">
            <form action="officials.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="position" id="editPosition">
                <label for="name">Name:</label>
                <input type="text" name="name" id="editName" required><br><br>
                
                <label for="image">Image:</label>
                <input class="custom" type="file" name="image" id="image"><br><br> <!--custom  -->
                
                <input type="submit" value="Update">
                <button type="button" class="close-button" onclick="closeEditPopup()">Cancel</button>
            </form>
        </div>
    </div>

    <script>
        function openEditPopup(position, name) {
            document.getElementById('editPosition').value = position;
            document.getElementById('editName').value = name;
            document.getElementById('editPopup').style.display = 'flex';
        }

        function closeEditPopup() {
            document.getElementById('editPopup').style.display = 'none';
        }
    </script>



<!-- <?php include('display.php'); ?> -->
        </section>
    </main>





    <script defer src="like.js"></script>
</body>

</html>
