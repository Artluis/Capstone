<?php
session_start();

 include '../login/conn.php';

if(!isset($_SESSION["email"])){
    header("Location:../login/login.php");
}
function checkUserRole() {
    if (isset($_SESSION["usertype"])) {
       
        if ($_SESSION["usertype"] === "admin") {
 
        } else {
            header("Location: ../login/login.php");
			session_unset();
        }
    } else {
        header("Location: ../login/login.php");
		session_unset();
        exit();
    }
}
checkUserRole();
$email = $_SESSION['email'];
    $sql ="SELECT * FROM users WHERE email ='$email'";
    $stmt = $pdo->query($sql);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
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
    <title>Announcement Posting</title>
    <style>.rnrheader  { 
		margin-top: -20px;margin-left: -20px;margin-right: -20px;
background-color: #42b3c2;
border-top-right-radius:7px; 
border-top-left-radius:7px; 
color: aliceblue;
padding:10px;
}
header{
        background-image: url(coco.png); 
        background-size:cover;
        background-color: aliceblue;
        background-repeat: no-repeat;
        height: 90px;
            }
            .announcement-form {
    margin-left: 15%;
    margin-right: 15%;
    font-size: large;
    padding: 20px;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.5);
    border-radius: 10px;
    background-color: #fff; /* Optional: Adds a white background for better contrast */
}

.announcement-form h2.rnrheader {
    text-align: center;
    font-size: 1.8em;
    margin-bottom: 20px;
    color: #333;
}

.announcement-form form {
    display: flex;
    flex-direction: column;
    gap: 5px; /* Adds space between form elements */
}

.announcement-form label {
    font-size: larger;
    font-weight: bold;
    margin-bottom: 5px;
}

.announcement-form input[type="text"],
.announcement-form select,
.announcement-form textarea {
    width: 100%;
    padding: 10px;
    margin-top: 0px;
    font-size: 1em;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box; /* Ensures padding is included in width */
}

.announcement-form textarea {
    resize:none;
    outline:none;
    height: 60px; /* Set the height of the textarea */
    font-family: "Poppins", sans-serif;
    font-size:13px;
   /* resize: vertical; /* Allows vertical resizing only */
}
textarea::-webkit-scrollbar{
    width:0px;
}

.file-input-container {
    display: flex;
    flex-direction: column;
    gap: 10px; /* Adds space between file input and preview container */
}

.file-input-container input[type="file"] {
    padding: 5px;
    font-size: 1em;
}

#file-preview-container {
    margin-top: 10px;
    width: 100%;
}

#image-preview {
    width: 100%;
    height: auto;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.announcement-form button[type="submit"] {
    background-color: #42b3c2;
    color: white;
    padding: 10px 15px;
    font-size: 1.2em;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    align-self: center;
    width: 200px;
}

.announcement-form button[type="submit"]:hover {
    background-color: #3699a7;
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
.customfile::-webkit-file-upload-button{
    background:#42b3c2;
    color:white;
    border:none;
    border-radius:4px;
    height:40px;
    width:15%;
    cursor:pointer;
}


</style>


 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A==" crossorigin="anonymous" referrerpolicy="no-referrer"
      />


    <script>
        // Function to preview the selected image before posting
        function previewImage() {
            const input = document.getElementById('image');
            const preview = document.getElementById('image-preview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function (e) {
                    const img = new Image();
                    img.src = e.target.result;

                    img.onload = function () {
                        const canvas = document.createElement('canvas');
                        const ctx = canvas.getContext('2d');

                        const maxWidth = 300; // Set the desired width
                        const maxHeight = 200; // Set the desired height

                        let newWidth, newHeight;

                        if (img.width > img.height) {
                            newWidth = maxWidth;
                            newHeight = (maxWidth / img.width) * img.height;
                        } else {
                            newHeight = maxHeight;
                            newWidth = (maxHeight / img.height) * img.width;
                        }

                        canvas.width = newWidth;
                        canvas.height = newHeight;

                        ctx.drawImage(img, 0, 0, newWidth, newHeight);

                        preview.innerHTML = '';
                        preview.appendChild(canvas);
                    };
                };

                reader.readAsDataURL(input.files[0]);
            } else {
                preview.innerHTML = '';
            }
        }

        // Function to show the full-size image in a modal
        function showImagePreview(imagePath) {
            // Get the modal and image elements
            const modal = document.getElementById('imageModal');
            const modalImage = document.getElementById('modalImage');

            // Set the image source to the selected imagePath
            modalImage.src = imagePath;

            // Display the modal
            modal.style.display = 'block';

            // Close the modal when clicked outside the image
            modal.addEventListener('click', function (event) {
                if (event.target === this) {
                    this.style.display = 'none';
                }
            });
        }
    </script>
</head>

<body  style="overflow-x:hidden;">
<div style="text-align:center;">  
    <header></header>

</div>
   
    
          
           
<script>
    function userdashboard() {
    // Redirect to your PHP script
	
    window.location.href = '../Dashboard/admin-side.php';
}
</script>
    <main >
        <section
         style="margin-left: 15%; margin-right: 15%; font-size: small; padding: 20px;box-shadow:0px 0px 10px rgba(0,0,0,.5); border-radius: 10px; background-color:#ffffff;"
          class="announcement-form">
            <h3 class="rnrheader"><span style="float:left; margin-left:35px;"><button style=" color:white;" onclick="userdashboard()" ><i class="fa-solid fa-angles-left"></i>Go Back</button></span> Post announcements</h3>
            
            <form id="announcement-form" action="postadmin.php" method="post" enctype="multipart/form-data" onsubmit="return confirmSubmission()">
 

<script>
    function confirmSubmission() {
        return confirm("Proceed to Post this Announcement?");
    }
</script>

              <div><?php
            if(isset($_SESSION['message'])){
                ?>
                <div id="alert"><?php echo $_SESSION['message']; 
                                  unset($_SESSION['message'])?></div>
                <?php
            }
            ?></div>
           <span><label style="float:left; font-size: larger;">From: </label> <input style="width: 85%;" type="text" name="name" value="<?php echo htmlspecialchars($row['fname'], ENT_QUOTES, 'UTF-8'); ?>" readonly></span>
              <label style="font-size:small;" for="action">Choose Type of Announcements</label>
        <select style="font-size:small;" id="post_type" name="post_type">
            <option value="Events">Events</option>
            <option value="Acknowledgement">Acknowledgement</option>
            <option value="Barangay Activities">Barangay Activities</option>
            <option value="Barangay Update">Barangay Update</option>
            <option value="Barangay Update">Tupad Program</option>
            <option value="Barangay Update">Vaccination Program</option>
            <option value="Barangay Update">Educational Program</option>
            <option value="Barangay Update">Outreach Program</option>
                
        </select>
                <textarea name="description" placeholder="Enter Description and relevant Information" required></textarea>
                
                <script>
const textarea = document.querySelector("textarea");
textarea.addEventListener("keyup", e => {
    textarea.style.height = "60px";
    let scHeight = e.target.scrollHeight;
    textarea.style.height = `${scHeight}px`;
});
</script>


                <!-- Modified file input with event listeners -->
                <div class="file-input-container">
                    <label for="image">Attach Image</label>
                    <input type="file" name="image" id="image" class="customfile" accept="image/*" onchange="previewImage()">
                    <div id="file-preview-container">
                        <div id="image-preview"></div>
                    </div>
                </div>
  <button  style="background-color:#42b3c2;color:white; " type="submit">Post Announcement</button>
            </form>
              
        </section>

        <section class="announcements">
      
      
      



        </section>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Admin Panel</p>
    </footer>
</body>

</html>
