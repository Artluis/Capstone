<?php
include 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $actionTaken = $_POST['action_taken'];
    $postId = $_POST['post_id'];

    try {
        $sql = "UPDATE posts SET action_taken = :actionTaken, action_taken_timestamp = NOW() WHERE id = :postId";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':actionTaken', $actionTaken, PDO::PARAM_STR);
        $stmt->bindParam(':postId', $postId, PDO::PARAM_INT);
        $stmt->execute();

        // Redirect or show a success message
        header("Location: adminincident.php"); // Redirect to your main page
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

$pdo = null;
?>
