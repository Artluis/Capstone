<?php
date_default_timezone_set('UTC');
include 'conn.php';
try {
    
    $sql = "SELECT * FROM adminpost ORDER BY timestamp DESC";
    $result = $pdo->query($sql);

    if ($result->rowCount() > 0) {
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            $postTime = strtotime($row["timestamp"]);
            $formattedTime = date("F j, Y, g:i a", $postTime);



            echo '<div class="post">';
            echo '<p class="poster-name">' . $row["name"] . ' - ' . $formattedTime . '</p>';
            echo '<p class="post-caption">' . $row["description"] . '</p>';
            echo '<div class="post-content">' . $row["post_type"] . '</div>';
           


            // Check if an image is attached
            if (!empty($row["image_path"])) {   
                echo '<div cl       ass="post-image-container">';
                echo '<img class="postimg" src="' . "../Community/".$row["image_path"] . '" alt="Posted Image">';
                echo '</div>';
            }

            
            echo '</div>';
        }
    } else {
        echo "0 results";
    }
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

$pdo = null;

function getLikesCount($pdo, $postId) {
    $sql = "SELECT COUNT(*) AS count FROM likes WHERE post_id = :postId";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':postId', $postId, PDO::PARAM_INT);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return $result['count'] ?? 0;
}
?>
