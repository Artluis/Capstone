<?php
include 'conn.php';
session_start();
try {
    
    // Get other form data
    $name = $_POST["name"];
    $description = $_POST["description"];
    $post_type = $_POST["post_type"];
    // Check if an image is uploaded
    if (!empty($_FILES["image"]["name"]) && $_FILES["image"]["error"] == 0) {
        // Handle image upload
        $targetDirectory = "uploads/";
        $targetFile = $targetDirectory . basename($_FILES["image"]["name"]);

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            // Store the image path in the database
            $imagePath = $targetFile;
        } else {
            $imagePath = "";
        }
    } else {
        $imagePath = "";
    }

    // Check if content or image is provided
    if (!empty($description) || !empty($imagePath)) {
        // Insert the post into the database
        $sql = "INSERT INTO adminpost (name, post_type, description, image_path, timestamp) VALUES (:name, :post_type, :description, :imagePath, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':post_type', $post_type, PDO::PARAM_STR);
        $stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $stmt->bindParam(':imagePath', $imagePath, PDO::PARAM_STR);

      if ($stmt->execute()) {
    echo "<script>
        alert('Announcement posted!');
        window.location.href = 'admin_dashboard.php';
    </script>";
    exit();
}
else {
            echo "Error: " . $stmt->errorInfo()[2];
        }
    } else {
        // Content or image is required
        echo "Content or image is required.";
    }
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$pdo = null;
?>
