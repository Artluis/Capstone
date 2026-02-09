<?php
include 'conn.php';
session_start();

if (!isset($_SESSION["email"])) {
    header("Location: ../login/login.php");
    exit();
}

// Ensure the logged-in user is of type "user" and not "admin"
function checkUserRole() {
    if (isset($_SESSION["usertype"])) {
        if ($_SESSION["usertype"] !== "user") {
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



// Fetch all public files
$query = $pdo->query("SELECT * FROM uploads WHERE is_public = 1");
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
    <title>Directives</title>
    <style>
        #reportheader {
            margin:0px -20px 0px -20px;
            background-color: #6DC5D1;
            border-top-right-radius: 7px;
            border-top-left-radius: 7px;
            color: aliceblue;
            padding: 20px;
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
            margin-left: 18%;
            margin-right: 18%;
            padding-top: 0;
            background-color: #ffffffde;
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
            padding: 5px;
            display: flex;
            flex-direction: column;
            justify-content: space-around;
            padding: 15px;
        }

        .uploaded-files {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        .uploaded-file {
    margin: 10px;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    width: 200px; /* Fixed width to maintain consistency */
    height: 200px; /* Fixed height to ensure all images fit well */
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    box-sizing: border-box; /* Include padding and border in the element's total width and height */
    overflow: hidden; /* Prevent overflow of content */
}

/* Style for the image inside each uploaded file */
/* Container for each uploaded file */
.uploaded-file {
    margin: 10px;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    width: 200px; /* Fixed width to maintain consistency */
    height: 200px; /* Fixed height to ensure all images fit well */
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    box-sizing: border-box; /* Include padding and border in the element's total width and height */
    overflow: hidden; /* Prevent overflow of content */
}

/* Style for the image inside each uploaded file */
.uploaded-file img {
    width: 100%; /* Fit image to container width */
    height: auto; /* Maintain aspect ratio */
    max-height: 150px; /* Limit the height to prevent stretching */
    object-fit: cover; /* Ensure the image covers the area without distortion */
    border-radius: 5px;
    aspect-ratio: 1/1; /* Maintain a square aspect ratio */
    margin: 0 auto; /* Center the image within the container */
    display: block; /* Ensures the image behaves consistently inside the container */
    padding: 5px; /* Add padding to prevent overlap with the border */
    box-sizing: border-box; /* Include padding within the element's total dimensions */
}

/* Style for the anchor to remove default link styling */
.uploaded-file a {
    text-decoration: none;
    color: inherit; /* Keep the default color */
}


        .uploaded-file .file-name {
            font-weight: bold;
            margin-top: 10px;
        }


        .lightbox {
    display: none; /* Hidden by default */
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.8); /* Semi-transparent background */
    justify-content: center;
    align-items: center;
    z-index: 1000; /* Ensure it appears above other content */
}

/* Lightbox image styling */
.lightbox-content {
    max-width: 90%; /* Ensure the image doesn't exceed the viewport width */
    max-height: 90%; /* Ensure the image doesn't exceed the viewport height */
    border-radius: 8px;
}

/* Close button styling */
.close {
    position: absolute;
    top: 20px;
    right: 30px;
    color: #fff;
    font-size: 30px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

/* Close button hover effect */
.close:hover {
    color: #bbb;
}
.default-icon {
    width: 100%; /* Fit to the container width */
    height: auto; /* Maintain aspect ratio */
    max-height: 150px; /* Limit the height */
    object-fit: contain; /* Contain the icon within the container */
    border-radius: 5px;
    padding: 5px;
    box-sizing: border-box; /* Include padding in dimensions */
}

/* Style for clickable file links */
.clickable-file {
    text-decoration: none;
    color: inherit; /* Maintain default color */
}

header{
        background-image: url(coco.png); 
        background-size:cover;
        background-color: aliceblue;
        background-repeat: no-repeat;
        height: 80px;
        
    }

    main{
    background: url(../../logobg5.png);
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed; /* Makes the background fixed */
    /* Center the image */
    background-position: bottom;

}button {
  outline: none;
  border: none;
  background: transparent;
  cursor: pointer;
}
    </style>


 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A==" crossorigin="anonymous" referrerpolicy="no-referrer"
      />



    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <header>
       
    </header>
    
    
    <script>
        function admindashboard() {
            // Redirect to your PHP script
            window.location.href = '../user-side.php';
        }
    </script>

    <main style="background-color: aliceblue;">
        <section class="announcement-form">
            <h3 id="reportheader"><span style="float:left; margin-left:35px;"><button style=" color:white;" onclick="admindashboard()" ><i class="fa-solid fa-angles-left"></i>Go Back</button></span>
            Directives files from DILG</h3>

           










         

             <div style="background-color: #ffffffde;" class="container">
                <h2>Public Files for Download</h2>

                <!-- Display public files -->
                <div style="background-color: #ffffffde;" class="file-grid">
                    <?php while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
                        $fileName = $row['file_name'];
                        $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                        // Determine icon based on file type
                        if ($fileType == 'pdf') {
                            $icon = "assets/icons/pdf-icon.png";
                        } elseif (in_array($fileType, ['doc', 'docx'])) {
                            $icon = "assets/icons/word-icon.png";
                        } else {
                            $icon = "assets/icons/default-file-icon.png";
                        }

                        // File path for download
                        $filePath = $fileName; // Admin stores full path in DB
                    ?>
                    <div class="file-card">
                        <img src="<?php echo $icon; ?>" alt="File Icon">
                        <!-- File name is clickable and forces download -->
                        <a href="<?php echo $filePath; ?>" download="<?php echo basename($filePath); ?>">
                            <?php echo basename($filePath); ?>
                        </a>
                    </div>
                    <?php } ?>
</div>

</div>
</div>













            </div>
   
 
            <!-- <?php include('display.php'); ?> -->
        </section>
    </main>

    
</body>

</html>
