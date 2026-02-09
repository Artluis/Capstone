<?php
include '../login/conn.php';

// Query to check if any new reports exist
$sql = "SELECT COUNT(*) AS new_reports FROM posts WHERE notified = 0";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row['new_reports'] > 0) {
    echo 'new_report'; // Send this response if a new report exists
} else {
    echo 'no_report';
}
?>
