<?php
date_default_timezone_set('UTC');
include 'conn.php';

$reportTypeFilter = isset($_GET['report_type']) ? $_GET['report_type'] : '';
$monthFilter = isset($_GET['month']) ? $_GET['month'] : '';

try {
    $sql = "SELECT * FROM posts WHERE 1=1";

    if (!empty($reportTypeFilter)) {
        $sql .= " AND report_type = :reportType";
    }

    if (!empty($monthFilter)) {
        $startDate = $monthFilter . '-01';
        $endDate = date("Y-m-t", strtotime($startDate)); // Get the last day of the month
        $sql .= " AND timestamp >= :startDate AND timestamp <= :endDate";
    }

    $sql .= " ORDER BY timestamp DESC";
    $stmt = $pdo->prepare($sql);

    if (!empty($reportTypeFilter)) {
        $stmt->bindParam(':reportType', $reportTypeFilter, PDO::PARAM_STR);
    }

    if (!empty($monthFilter)) {
        $stmt->bindParam(':startDate', $startDate, PDO::PARAM_STR);
        $stmt->bindParam(':endDate', $endDate, PDO::PARAM_STR);
    }

    $stmt->execute();
    $result = $stmt;

    if ($result->rowCount() > 0) {
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            $postTime = strtotime($row["timestamp"]);
            $formattedTime = date("F j, Y, g:i a", $postTime);

            echo '<div class="announcement">';
            echo '<p class="post-info">' . htmlspecialchars($row["name"]) . ' - ' . $formattedTime . '</p>';
            echo '<p class="post-content">' . htmlspecialchars($row["content"]) . '</p>';
            echo '<p class="post-content">' . htmlspecialchars($row["report_type"]) . '</p>';
            // Check if an image is attached
            if (!empty($row["image_path"])) {
                echo '<div class="post-image-container">';
                echo '<img src="' . htmlspecialchars($row["image_path"]) . '" alt="Posted Image">';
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