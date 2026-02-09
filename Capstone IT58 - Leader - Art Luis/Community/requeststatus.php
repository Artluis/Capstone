<?php
// Update status based on item ID
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Database connection
    $host = "34.143.199.190";
    $username = "root";
    $password = "capstonedb";
    $dbname = "it58";

    $conn = new mysqli($host, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $id = $_POST['id']; // Retrieve ID from the form submission

    // Check if the item has a pickup date
    $checkSql = "SELECT pickup_date FROM document_requests WHERE id = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("i", $id);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows > 0) {
        $row = $checkResult->fetch_assoc();

        // Check if pickup_date is null or empty
        if (empty($row['pickup_date'])) {
            echo "<script>alert('Set pickup date first'); window.location.href='requestpaperadmin.php';</script>";
            $checkStmt->close();
            $conn->close();
            exit();
        }
    }

    $checkStmt->close();

    // SQL to update status
    $sql = "UPDATE document_requests SET reqstatus = 1 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id); // Bind ID as an integer

    if ($stmt->execute()) {
        echo "<script>alert('Status updated successfully'); window.location.href='requestpaperadmin.php';</script>";
    } else {
        echo "<script>alert('Error updating status: " . $conn->error . "'); window.location.href='requestpaperadmin.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
