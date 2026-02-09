<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../login/conn.php'; // Ensure the correct path to conn.php

try {
    // Update all unnotified document requests to notified (1)
    $sql = "UPDATE document_requests SET notified = 1 WHERE notified = 0";
    $stmt = $pdo->prepare($sql); // Use $pdo instead of $conn
    $stmt->execute();

    echo "Document requests marked as notified.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

// Close the PDO connection (optional, since PDO closes on script termination)
$pdo = null;
?>
