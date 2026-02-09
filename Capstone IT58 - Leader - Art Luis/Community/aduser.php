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
    $sql ="SELECT * FROM profile WHERE email ='$email'";
    $stmt = $pdo->query($sql);
    $row = $stmt->fetch(PDO::FETCH_ASSOC); 
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css"> <!-- Confirm this path -->
    <title>Admin Dashboard</title>
    <style>
       thead{background-color:#b4f6ff;}
       table {
            width: 95%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 5px;
            text-align: left;
            font-size:12px;
        }
        th {
            background-color: #f2f2f2;
        }
        .form-container {
            max-width: 600px;
            margin: 0 auto;
            padding:10px;
            border: none;
            border-radius: 5px;
            box-shadow: none;
        }
        .form-container h2 {
            margin-bottom: 20px;
        }
        .form-container label {
            display: block;
            margin: 10px 0 5px;
        }
        .form-container input, .form-container select {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .form-container input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        .form-container input[type="submit"]:hover {
            background-color: #45a049;
        }

        .form-container2 h2 {
            margin-bottom: 20px;
        }
        .form-container2 label {
            display: block;
            margin: 10px 0 5px;
        }
        .form-container2 input, .form-container2 select {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .form-container2 input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        .form-container2 input[type="submit"]:hover {
            background-color: #45a049;
        }
        /* Shared styles for both modals */
        .modal, .modal2 {
            display: none; 
            position: fixed; 
            z-index: 1; 
            left: 0;
            top: 0;
            width: 100%; 
            height: 100%; 
            overflow: auto; 
            background-color: rgb(0,0,0); 
            background-color: rgba(0,0,0,0.4); 
            padding-top: 60px; 
        }
        .modal-content {
            background-color: #fefefe;
            margin: 5% auto; 
            padding: 20px;
            border: 1px solid #888;
            width: 80%; 
            max-width: 800px;
            border-radius: 5px;
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }
        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }
        .rnrheader  { 
		margin-top: -20px;
        margin:-2px -7px 0 -7px ;
background-color: #42b3c2;
border-top-right-radius:7px; 
border-top-left-radius:7px; 
color: aliceblue;
padding:10px;
}


.filter-container {
            margin-bottom: 20px;
        }
        .filter-container label {
            margin-right: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        th {
            background-color: #f4f4f4;
        }
        header{
        background-image: url(coco.png); 
        background-size:cover;
        background-color: aliceblue;
        background-repeat: no-repeat;
        height: 90px;
        
    }  button {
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

.announcement-form{
    background-color:white;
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

<body  style="overflow-x:hidden;"> <header></header>
<div style="text-align:center;">  
   
  
</div>
   

          
           
<script>
    function userdashboard() {
    // Redirect to your PHP script
	
    window.location.href = '../Dashboard/admin-side.php';
}
</script>
    <main style="overflow-x:hidden;">
        
<section style=" padding:0 5px 0 5px; font-size: smaller;" class="announcement-form">






<h3 class="rnrheader"><span style="float:left; margin-left:35px;"><button style=" color:white;" onclick="userdashboard()" ><i class="fa-solid fa-angles-left"></i>Go Back</button></span> Manage Residents</h3>
 <div><?php
            if(isset($_SESSION['message'])){
                ?>
                <div id="alert"><?php echo $_SESSION['message']; 
                                  unset($_SESSION['message'])?></div>
                <?php
            }
            ?></div>
<label  for="civilStatusFilter">Filter by Civil Status:</label>
    <select id="civilStatusFilter" onchange="filterTable()">
        <option value="">All</option>
        <option value="Single">Single</option>
        <option value="Married">Married</option>
        <option value="Divorced">Divorced</option>
        <option value="Widowed">Widowed</option>
        <option value="Separated">Separated</option>
    </select>

    <label for="purokFilter">Filter by Purok:</label>
    <select id="purokFilter" onchange="filterTable()">
        <option value="">All</option>
        <option value="1">Purok 1</option>
        <option value="2">Purok 2</option>
        <option value="3">Purok 3</option>
        <option value="4">Purok 4</option>
        <option value="5">Purok 5</option>
        <option value="6">Purok 6</option>
    </select>

    <label for="genderFilter">Filter by Gender:</label>
    <select id="genderFilter" onchange="filterTable()">
        <option value="">All</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
        <option value="Other">Other</option>
    </select>

    <table style="width: 100%; font-size:x-small; margin-top:10px; " id="residentTable">
        <thead>
            <tr>
                <th>First Name</th>
                <th>Middle Name</th>
                <th>Last Name</th>
                <th style="width:100px;">Email</th>
                <th>Mobile No</th>
                <th  style="width:15px;"> Purok</th>
                <th>Occupation</th>
                <th>Civil Status</th>
                <th style="width:50px;">Religion</th>
                <th style="width:60px;">Birthdate</th>
                <th style="width:40px;">Gender</th>
                <th  style="width:40px;">Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
            $sql = "SELECT * FROM resident_list ORDER BY Purok ASC";
            $stmt = $pdo->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr class='resident-row' data-civilstatus='" . htmlspecialchars($row['civilstatus']) . "' data-purok='" . htmlspecialchars($row['Purok']) . "' data-gender='" . htmlspecialchars($row['gender']) . "'>
                        <td>{$row['fname']}</td>
                        <td>{$row['mname']}</td>
                        <td>{$row['lname']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['mobileno']}</td>
                        <td>{$row['Purok']}</td>
                        <td>{$row['occupation']}</td>
                        <td>{$row['civilstatus']}</td>
                        <td>{$row['relegion']}</td>
                        <td>{$row['birthdate']}</td>
                        <td>{$row['gender']}</td>
                        <td>{$row['role']}</td>
                        <td class='actions'>
                            <a href='#' class='edit' id='edit" . $row['id'] . "' onclick='editResident(" . $row['id'] . ")'>Edit</a>
                            <a href='delete_user.php?id=" . $row['id'] . "' class='trash' onclick='return confirmDeletion();'>Delete</a>
                        </td>
                      </tr>";
            }
        ?>
        </tbody>
    </table>
    <script>
        function confirmDeletion() {
            return confirm('Are you sure you want to delete this item?');
        }

        function filterTable() {
            const civilStatusFilter = document.getElementById('civilStatusFilter').value;
            const purokFilter = document.getElementById('purokFilter').value;
            const genderFilter = document.getElementById('genderFilter').value;
            const rows = document.querySelectorAll('.resident-row');

            rows.forEach(row => {
                const matchesCivilStatus = civilStatusFilter === '' || row.getAttribute('data-civilstatus') === civilStatusFilter;
                const matchesPurok = purokFilter === '' || row.getAttribute('data-purok') === purokFilter;
                const matchesGender = genderFilter === '' || row.getAttribute('data-gender') === genderFilter;

                if (matchesCivilStatus && matchesPurok && matchesGender) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>

         
<!-- new    <table >
                <thead  >
                    <tr >
                        <td>First Name</td>
                        <td>Middle Name</td>
                        <td>Last Name</td>
                        <td>Email</td>
                        <td>Contact No.</td>
                        <td>Purok</td>
                        <td>Occupation</td>
                        <td>Civil Status</td>
                        <td>Religion</td>
                        <td>Birthdate</td>
                        <td>Gender</td>
                        <td>Role</td>
                        <td>Action</td>
                    </tr>
                </thead>
                <tbody>
                    <?php
                
                $sql = "SELECT * FROM resident_list ORDER BY Purok ASC";
$stmt = $pdo->query($sql);


while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
  
    echo "<tr>
            <td>{$row['fname']}</td>
            <td>{$row['mname']}</td>
            <td>{$row['lname']}</td>
            <td>{$row['email']}</td>
            <td>{$row['mobileno']}</td>
            <td>{$row['Purok']}</td>
            <td>{$row['occupation']}</td>
            <td>{$row['civilstatus']}</td>
            <td>{$row['relegion']}</td>
            <td>{$row['birthdate']}</td>
            <td>{$row['gender']}</td>
            <td>{$row['role']}</td>
            <td class='actions'>
            <a href='#' class='edit' id='edit" . $row['id'] . "' onclick='editResident(" . $row['id'] . ")'>Edit</a>
               <a href='delete_user.php?id=" . $row['id'] . "' class='trash' onclick=\"return confirmDeletion();\">Delete</a>
                <script>
        function confirmDeletion() {
            return confirm('Are you sure you want to delete this item?');
        }
    </script>
            </td>
          </tr>"
          
          
          
          
          
          
          
          ;
}
?>
            </table>tableeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeee   -->

 


            <div class="form-container" >
   <br> <button id="openModalBtn" style="background-color:#42b3c2;color:white; margin-bottom:0px; border-radius:10px; padding:15px; border:none;" >Add Resident</button>
    
    <!-- The Modal -->
    <div id="myModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Add New Resident</h2>
            <form action="add_user_form.php" method="POST">
            <input type="hidden" name="id" id="id" value="" >
                <label for="fname">First Name:</label>
                <input type="text" id="fname" name="fname" required>

                <label for="mname">Middle Name:</label>
                <input type="text" id="mname" name="mname" required>
    
                <label for="lname">Last Name:</label>
                <input type="text" id="lname" name="lname" required>
    
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
    
                <label for="mobileno">Mobile Number:</label>
                <input type="text" id="mobileno" name="mobileno" required>
    
                <label for="Purok">Purok:</label>
                <select id="Purok" name="Purok" required>
                 <option value="">Select Purok</option>
                 <option value="1">Purok 1</option>
                 <option value="2">Purok 2</option>
                 <option value="3">Purok 3</option>
                 <option value="4">Purok 4</option>
                 <option value="5">Purok 5</option>
                 <option value="6">Purok 6</option>
                </select>
    
                <label for="occupation">Occupation:</label>
                <input type="text" id="occupation" name="occupation" required>
    
                <label for="civilstatus">Civil Status:</label>
                <select id="civilstatus" name="civilstatus" required>
                <option value="">Select Civil Status</option>
                <option value="Single">Single</option>
                <option value="Married">Married</option>
                <option value="Divorced">Divorced</option>
                <option value="Widowed">Widowed</option>
                <option value="Separated">Separated</option>
</select>
    
<label for="relegion">Religion:</label>
<select id="relegion" name="relegion" required>
    <option value="Islam">Islam</option>
    <option value="Catholic">Catholic</option>
    <option value="Jehovahs-Witness">Jehovah's Witness</option>
    <option value="Protestant">Protestant</option>
    <option value="Iglesia ni Cristo">Iglesia ni Cristo</option>
</select>


    
                <label for="birthdate">Birthdate:</label>
                <input type="date" id="birthdate" name="birthdate" required>
    
                <label for="gender">Gender:</label>
                <select id="gender" name="gender" required>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
    
    

                <label for="role">Household Role:</label>
                <select id="role" name="role" required>
                <option value="">Select Household Role</option>
                <option value="Head">Head</option>
                <option value="Spouse">Spouse</option>
                </select>
    
                <input type="submit" value="Add Resident">
            </form>
        </div>
    </div>
</div>
        </div>
    
        <div class="form-container2">
        <div id="myModaledit" class="modal2">
                    <div class="modal-content">
                        <span class="close" onclick="closeModal('myModaledit')">&times;</span>
                        <h2>Edit Resident</h2>
                        <form action="edit_user_form.php" method="POST" id="editUserForm">
                            <input type="hidden" name="id" id="id1" value="">
                <label for="fname">First Name:</label>
                <input type="text" id="fname1" name="fname" required>

                <label for="mname">Middle Name:</label>
                <input type="text" id="mname1" name="mname" required>
    
                <label for="lname">Last Name:</label>
                <input type="text" id="lname1" name="lname" required>
    
                <label for="email">Email:</label>
                <input type="email" id="email1" name="email" required>
    
                <label for="mobileno">Mobile Number:</label>
                <input type="text" id="mobileno1" name="mobileno" required>
    
                <label for="Purok">Purok:</label>
                <select id="Purok1" name="Purok" required>
                 <option value="">Select Purok</option>
                 <option value="1">Purok 1</option>
                 <option value="2">Purok 2</option>
                 <option value="3">Purok 3</option>
                 <option value="4">Purok 4</option>
                 <option value="5">Purok 5</option>
                 <option value="6">Purok 6</option>
                </select>
    
                <label for="occupation">Occupation:</label>
                <input type="text" id="occupation1" name="occupation" required>
    
                <label for="civilstatus">Civil Status:</label>
                <select id="civilstatus1" name="civilstatus" required>
                <option value="">Select Civil Status</option>
                <option value="Single">Single</option>
                <option value="Married">Married</option>
                <option value="Divorced">Divorced</option>
                <option value="Widowed">Widowed</option>
                <option value="Separated">Separated</option>
</select>
    
                <label for="relegion">Religion:</label>
                <input type="text" id="relegion1" name="relegion" required>
    
                <label for="birthdate">Birthdate:</label>
                <input type="date" id="birthdate1" name="birthdate" required>
    
                <label for="gender">Gender:</label>
                <select id="gender1" name="gender" placeholder=required>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
    
    

                <label for="role">Household Role:</label>
                <select id="role1" name="role" required>
                <option value="">Select Household Role</option>
                <option value="Head">Head</option>
                <option value="Spouse">Spouse</option>
                </select>
    
                <input type="submit" value="Edit Resident">
            </form>
        </div>
    </div>
</div>


<script>
        // Get the modal
        var modal = document.getElementById("myModal");

        // Get the button that opens the modal
        var btn = document.getElementById("openModalBtn");

        // Get the <span> element that closes the modal
        var span = document.getElementsByClassName("close")[0];

        // When the user clicks the button, open the modal 
        btn.onclick = function() {
            modal.style.display = "block";
        }

        // When the user clicks on <span> (x), close the modal
        
        span.onclick = function () {
            modal.style.display = "none";
        }

        // When the user clicks anywhere outside of the modal, close it
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }

        function closeModal() {
            document.getElementById('myModaledit').style.display = 'none';}

            
         


        function editResident(id) {
    // Use AJAX to fetch the product details from the server
    fetch(`get_user.php?id=${id}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Failed to fetch product data');
            }
            return response.json();
        })
        .then(data => {
            // Populate the form fields with the fetched data
            document.getElementById('id1').value = data.id;
            document.getElementById('fname1').value = data.fname;
            document.getElementById('mname1').value = data.mname;
            document.getElementById('lname1').value = data.lname;
            document.getElementById('email1').value = data.email;
            document.getElementById('gender1').value = data.gender;
            document.getElementById('occupation1').value = data.occupation;
            document.getElementById('civilstatus1').value = data.civilstatus;
            document.getElementById('Purok1').value = data.Purok;
            document.getElementById('role1').value = data.role;
            document.getElementById('mobileno1').value = data.mobileno;
            document.getElementById('relegion1').value = data.relegion;
            document.getElementById('birthdate1').value = data.birthdate;
            
            var modal2 = document.getElementById("myModaledit");
            modal2.style.display = "block";

            function closeEditModal() {
            document.getElementById('myModaledit').style.display = 'none';
        
        }

            window.onclick = function(event) {
            if (event.target == modal2) {
                modal2.style.display = "none";
            }
        }


        })
        .catch(error => {
            console.error('Error fetching product data:', error);
            // Display an error message to the user
            alert('Failed to fetch product data. Please try again later.');
        });
}
    </script>   
 

</section>
        <section class="announcements">
      
           <!--  <?php include('display.php'); ?> -->
        </section>
    </main>



        
       

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Admin Panel</p>
    </footer>
</body>

</html>
