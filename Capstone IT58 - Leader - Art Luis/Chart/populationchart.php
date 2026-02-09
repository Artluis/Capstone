<?php
 $host = "34.143.199.190";
 $username = "root";
 $password = "capstonedb";
 $dbname = "it58";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$filter = $_GET['filter'] ?? '';
$query = "";

if ($filter == 'gender') {
    $query = "SELECT gender AS category, COUNT(*) AS count FROM resident_list GROUP BY gender";
} elseif ($filter == 'relegion') {
    $query = "SELECT relegion AS category, COUNT(*) AS count FROM resident_list GROUP BY relegion";
} elseif ($filter == 'civilstatus') {
    $query = "SELECT civilstatus AS category, COUNT(*) AS count FROM resident_list GROUP BY civilstatus";
} elseif ($filter == 'Purok') {
    $query = "SELECT Purok AS category, COUNT(*) AS count FROM resident_list GROUP BY Purok";
}

$result = $conn->query($query);

$data = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data);

$conn->close();
?>