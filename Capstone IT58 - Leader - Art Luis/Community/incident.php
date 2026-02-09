<?php
// db_config.php remains the same
error_reporting(E_ALL);
ini_set('display_errors', 1);
function getAvailableYears() {
    global $pdo;
    $sql = "SELECT DISTINCT YEAR(timestamp) as year FROM posts ORDER BY year DESC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

function getIncidentData($year1, $month1) {
    global $pdo;
    $sql = "SELECT report_type, COUNT(*) as count 
            FROM posts 
            WHERE YEAR(timestamp) = :year1 AND MONTH(timestamp) = :month1 
            GROUP BY report_type";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['year1' => $year1, 'month1' => $month1]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$action = $_GET['action'] ?? '';

if ($action === 'years') {
    $years = getAvailableYears();
    header('Content-Type: application/json');
    echo json_encode($years);
} else {
    $year1 = $_GET['year1'] ?? date('Y');
    $month1 = $_GET['month1'] ?? date('m');
    $data = getIncidentData($year1, $month1);
    header('Content-Type: application/json');
    echo json_encode($data);
}
?>