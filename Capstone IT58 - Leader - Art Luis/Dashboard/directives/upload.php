<?php
include 'conn.php';

if (isset($_POST['submit'])) {
    $file = $_FILES['file'];

    $fileName = $file['name'];
    $fileTmpName = $file['tmp_name'];
    $fileSize = $file['size'];
    $fileError = $file['error'];
    $fileType = $file['type'];

    // Restrict file formats
    $allowed = ['pdf', 'doc', 'docx'];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (in_array($fileExt, $allowed)) {
        if ($fileError === 0) {
            if ($fileSize < 30000000) { // Limit to 5MB
                $fileDestination = 'uploads/' . $fileName;

                // Check if file with the same name exists, if so, rename it
                $i = 1;
                while (file_exists($fileDestination)) {
                    $fileBaseName = pathinfo($fileName, PATHINFO_FILENAME);
                    $fileDestination = 'uploads/' . $fileBaseName . "($i)." . $fileExt;
                    $i++;
                }
                
                move_uploaded_file($fileTmpName, $fileDestination);
                
                // Insert file info into the database
                $stmt = $pdo->prepare("INSERT INTO uploads (file_name) VALUES (:file_name)");
                $stmt->execute(['file_name' => $fileName]);

                header("Location: uploadfile.php?uploadsuccess");
            } else {
                echo "Your file is too large!";
            }
        } else {
            echo "There was an error uploading your file!";
        }
    } else {
        echo "You cannot upload files of this type!";
    }
}
?>
