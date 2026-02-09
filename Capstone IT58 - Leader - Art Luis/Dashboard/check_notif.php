
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../login/conn.php'; // Ensure this path is correct



$response = [];

// Check for incident reports
$incidentQuery = "SELECT COUNT(*) AS unnotified_incidents FROM posts WHERE notified = 0";
$stmt1 = $conn->prepare($incidentQuery);
$stmt1->execute();
$incidents = $stmt1->get_result()->fetch_assoc();
$response['incidents'] = $incidents['unnotified_incidents'];

// Check for document requests
$docQuery = "SELECT COUNT(*) AS unnotified_docs FROM document_requests WHERE notified = 0";
$stmt2 = $conn->prepare($docQuery);
$stmt2->execute();
$docs = $stmt2->get_result()->fetch_assoc();
$response['docs'] = $docs['unnotified_docs'];

// Return JSON response
echo json_encode($response);

$conn->close();
?>
