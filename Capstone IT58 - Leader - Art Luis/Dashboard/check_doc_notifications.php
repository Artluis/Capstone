<?php
include __DIR__ . '/../login/conn.php'; // Adjust path if necessary

try {
    // Query to check for unnotified document requests
    $sql = "SELECT COUNT(*) AS unnotified_count FROM document_requests WHERE notified = 0";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    // If there are unnotified requests, echo the notification
    if ($row['unnotified_count'] > 0) {
      echo '<div id="doc-notification" 
            style="background-color:#00e676; padding:10px; width:50px; height:50px; 
                   border-radius:50%; position:fixed; top:7px; right:90px; z-index:1000; 
                   cursor:pointer; box-shadow: 0 0 15px 5px #00ff7f; animation: glow 1.5s infinite alternate;" 
            onclick="docreq()">
            <img style="height:20px; width:20px; margin:5px 0 0 5px ;" src="contract.png" class="sz">
        </div>';

echo '<style>
        @keyframes glow {
            0% {
                box-shadow: 0 0 5px #00ff7f, 0 0 10px #00ff7f;
            }
            100% {
                box-shadow: 0 0 20px #00ff7f, 0 0 30px #00ff7f;
            }
        }
      </style>';

    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
