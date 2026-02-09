
<?php
 $host = '34.143.199.190'; 
 $dbname = 'it58';   
 $username = 'root';       
 $password = 'capstonedb';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("error:" . $e->getMessage());
}



?>








