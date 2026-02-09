
<?php
include '../login/conn.php';
$idToDelete = $_GET['id'];
try {

    $sql = "DELETE FROM resident_list WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    

    $stmt->bindParam(':id', $idToDelete, PDO::PARAM_INT);
    

    if ($stmt->execute()) {

        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    } else {

        echo "Error: Deletion failed";
    }
} catch (PDOException $e) {

    echo "Error: " . $e->getMessage();
}
?>
