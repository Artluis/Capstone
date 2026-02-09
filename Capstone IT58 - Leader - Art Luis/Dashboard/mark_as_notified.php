

<?php
include '../login/conn.php';

try {
    // Update the 'notified' field to 1 for all reports that haven't been marked yet
    $sql = "UPDATE posts SET notified = 1 WHERE notified = 0";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    echo "Reports marked as notified";
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

$pdo = null;
?>
