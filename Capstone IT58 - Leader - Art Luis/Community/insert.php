<?php
include 'conn.php';
session_start();

try {
    // Retrieve the user's email from the session
    if (!isset($_SESSION['email'])) {
        die("User not logged in.");
    }
    $email = $_SESSION['email'];

    // Get other form data
    $name = $_POST["name"];
    $details1 = $_POST['details1'] ?? '';
    $details2 = $_POST['details2'] ?? '';
    $details3 = $_POST['details3'] ?? '';
    $details4 = $_POST['details4'] ?? '';
    $content = trim($details1 . "\n" . $details2 . "\n" . $details3 . "\n" . $details4);

    $report_type = $_POST["report_type"];

    // Handle image upload
    if (!empty($_FILES["image"]["name"]) && $_FILES["image"]["error"] == 0) {
        $targetDirectory = "uploads/";
        $targetFile = $targetDirectory . basename($_FILES["image"]["name"]);

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $imagePath = $targetFile;
        } else {
            $imagePath = "";
        }
    } else {
        $imagePath = "";
    }

    // Check if content or image is provided
    if (!empty($content) || !empty($imagePath)) {
        // Insert the post into the database, including email and timestamp
    $sql = "INSERT INTO posts (name, email, report_type, content, image_path, timestamp, notified) VALUES (:name, :email, :report_type, :content, :imagePath, NOW(), 0)";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':report_type', $report_type, PDO::PARAM_STR);
        $stmt->bindParam(':content', $content, PDO::PARAM_STR);
        $stmt->bindParam(':imagePath', $imagePath, PDO::PARAM_STR);
 $_SESSION['show_feedback_modal'] = true;
       if ($stmt->execute()) {
    echo "<script>
        alert('Submitted successfully');
        window.location.href = 'index.php';
    </script>";
    exit();
}
 else {
            echo "Error: " . $stmt->errorInfo()[2];
        }
    } else {
        echo "Content or image is required.";
    }
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$pdo = null;
?>
