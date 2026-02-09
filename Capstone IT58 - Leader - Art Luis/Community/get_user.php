<?php

include '../login/conn.php';


if (isset($_GET['id'])) {
   
    $residentid = intval($_GET['id']);

   
    $sql = "SELECT * FROM resident_list WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$residentid]);
    

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

 
    if ($row) {
       
        echo json_encode($row);
    } else {
       
        echo json_encode(['error' => 'Product not found']);
    }
} else {
  
    echo json_encode(['error' => 'Product ID is missing']);
}

?>
