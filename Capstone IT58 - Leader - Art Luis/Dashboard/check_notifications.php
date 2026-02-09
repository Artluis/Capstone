<?php
include '../login/conn.php';

// Query to check if there are any unnotified incident reports
$sql = "SELECT COUNT(*) AS unnotified_count FROM posts WHERE notified = 0";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);

// If there are unnotified reports, show the notification
if ($row['unnotified_count'] > 0) {
   echo '<div onclick="adminincident()" 
            style="background-color:#ff1744; padding:15px; width:500px; margin-left:25%; 
                   font-size:x-large; border-radius:20px; text-align:center; 
                   position:fixed; z-index:1000; box-shadow: 0 0 20px #ff1744, 0 0 30px #ff5252; 
                   animation: glowIncident 1.5s infinite alternate; cursor:pointer;" 
            id="notification" class="notification">
          New Incident Report Submitted!
      </div> <audio id="notificationSound" src="sound.mp3" preload="auto"></audio>';

echo '<style>
        @keyframes glowIncident {
            0% {
                box-shadow: 0 0 20px #ff1744, 0 0 30px #ff5252;
            }
            100% {
                box-shadow: 0 0 40px #ff1744, 0 0 60px #ff5252;
            }
        }
      </style>';
         
}
?>
