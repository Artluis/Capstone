<?php 
error_reporting(E_ALL);  // Report all PHP errors
ini_set('display_errors', 1);  // Display errors on screen
include 'conn.php'; // Include your database connection file

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id']) && isset($_POST['pickup_date'])) {
    $id = $_POST['id'];
    $pickup_date = $_POST['pickup_date'];

    // Prepare the SQL statement
    $stmt = $pdo->prepare("UPDATE document_requests SET pickup_date = :pickup_date WHERE id = :id");
    $stmt->bindParam(':pickup_date', $pickup_date);
    $stmt->bindParam(':id', $id);
    
    if ($stmt->execute()) {
        echo "<script>window.location.href='requestpaperadmin.php'; alert('Pickup date updated successfully!'); </script>";
    } else {
        echo "<script>alert('Failed to update pickup date.'); window.location.href='requestpaperadmin';</script>";
    }
}
?>