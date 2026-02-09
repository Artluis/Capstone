<?php include '../login/conn.php';
session_start();
if(!isset($_SESSION["email"])){
    header("Location:../login/login.php");
}
function checkUserRole() {
    if (isset($_SESSION["usertype"])) {
       
        if ($_SESSION["usertype"] === "admin") {
 
        } else if ($_SESSION["usertype"] === "user"){
            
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
    <title>Rules and Regulations</title>
    <style>   

    header{
        background-image: url(coco.png); 
        background-size:cover;
        background-color: aliceblue;
        background-repeat: no-repeat;
        height: 90px;
        
    }
#reportheader {margin-top: -2px;margin-left: -30px;margin-right: -30px;
background-color: #42b3c2;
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
            padding:30px;
        padding-top: 0;
        display: flex;
            flex-direction: column;
            justify-content: center; /* Distribute space evenly */
    }
    
    .edit-button{
        color:white;
    }
    
    .edit-button:hover{
        background-color:#336c73;
        color:white;
    }


.edit-button{padding: 15px; background-color: #42b3c2;border: none;border-radius: 10px;}
    .dropdown {
            cursor: pointer;
            margin-bottom: 20px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
        .dropdown-content {
            display: none;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            
            font-family: Arial, sans-serif;
            margin: 20px;
            line-height: 1.2;
            font-size: 10px;
            text-align: left;
        }
        .popup {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 40%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }
        .popup-content {
           
            padding: 20px;
            border-radius: 5px;
            width: 50%;
        }
        .close-button {
            background-color: red;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 5px 10px;
            cursor: pointer;
        }
        textarea{
            resize:none;
            outline:none;
             height: 60px; /* Set the height of the textarea */
              font-family: "Poppins", sans-serif;
             font-size:13px;
            border: solid 1px black
            
 
        }
        textarea::-webkit-scrollbar{
    width:0px;
}
   
        
main{padding:10px;}

.bbutton {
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

  

</head>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rules = json_decode(file_get_contents('rules.json'), true);
    
    foreach ($rules as &$section) {
        if ($section['id'] == $_POST['id']) {
            $section['title'] = $_POST['title'];
            $section['content'] = $_POST['content'];
            break;
        }
    }
    
    file_put_contents('rules.json', json_encode($rules));
    header("Location: adminrnrpage.php");
    exit();
}

$rules = json_decode(file_get_contents('rules.json'), true);

function escapeForJS($string) {
    return str_replace(array("\r", "\n", "'"), array("\\r", "\\n", "\\'"), htmlspecialchars($string, ENT_QUOTES));
}
?>

<body>
    <header>
      
     
    </header>
<script>  
function userdashboard() { window.location.href = '../Dashboard/admin-side.php';}

</script>


    <main >

          
        <section style="background-color: white;" class="announcement-form">
        <h3 id="reportheader"><span style="float:left; margin-left:35px;"><button class="bbutton" style=" color:white;" onclick="userdashboard()" ><i class="fa-solid fa-angles-left"></i>Go Back</button></span>
        Barangay Rules and Regulations</h3>

      

      

        <?php foreach ($rules as $section): ?>
        <div class="section rnr">
            <div style="background-color:#42b3c2;color:white;font-size:20px;" class="dropdown rnr" onclick="toggleDropdown('<?php echo $section['id']; ?>')"><?php echo $section['title']; ?></div>
            <div style="color:black; font-size: 18px;" class="dropdown-content rnr" id="<?php echo $section['id']; ?>">
                <p class="rnr"><?php echo nl2br($section['content']); ?></p>
                <button class="edit-button" onclick="openEditPopup('<?php echo $section['id']; ?>', '<?php echo escapeForJS($section['title']); ?>', '<?php echo escapeForJS($section['content']); ?>')">Edit</button>
            </div>
        </div>
    <?php endforeach; ?>


      <script>
const textarea = document.querySelector("textarea");
textarea.addEventListener("keyup", e => {
    textarea.style.height = "60px";
    let scHeight = e.target.scrollHeight;
    textarea.style.height = `${scHeight}px`;
});
</script>
             

    <script>
        function toggleDropdown(id) {
            var content = document.getElementById(id);
            if (content.style.display === "none" || content.style.display === "") {
                content.style.display = "block";
            } else {
                content.style.display = "none";
            }
        }

        function openEditPopup(id, title, content) {
            document.getElementById('editId').value = id;
            document.getElementById('editTitle').value = title;
            document.getElementById('editContent').value = content;
            document.getElementById('editPopup').style.display = 'flex';
        }

        function closeEditPopup() {
            document.getElementById('editPopup').style.display = 'none';
        }
    </script>

 


<!-- <?php include('display.php'); ?> -->
        </section>
    </main>
    <div style="margin-top:12%;" class="popup" id="editPopup">
        <div style="background-color:#cffafd; width:60%;" class="popup-content">
            <form style="" action="adminrnrpage.php" method="post">
                <input type="hidden" name="id" id="editId">
                <label for="title">Title:</label>
                <input style="width:400px;" type="text" name="title" id="editTitle" required><br><br>
                
                <label for="content">Content:</label>
                <textarea style="height: 300px; overflow-y: scroll;  margin-right:20px; width:95%;" name="content" id="editContent" rows="10" required></textarea><br><br>
                
                <input type="submit" value="Update">
                <button  type="button" class="close-button" onclick="closeEditPopup()">Cancel</button>
            </form>
        </div>
    </div>




</body>

</html>
