<?php
session_start();

include '../login/conn.php';

if(!isset($_SESSION["email"])){
    header("Location:../login/login.php");
}
function checkUserRole() {
    if (isset($_SESSION["usertype"])) {
        if ($_SESSION["usertype"] === "admin") {
 
        } else {
            header("Location: ../login/login.php");
			session_unset();
        }
    } else {
        header("Location: ../login/login.php");
		session_unset();
        exit();
    }
}
checkUserRole();

include('conn.php');

try {
    
    $sql = "SELECT * FROM adminpost ORDER BY timestamp DESC";
    $result = $pdo->query($sql);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css"> <!-- Confirm this path -->
    <title>Admin View Posts</title>
</head>

<body>
    <header>
        <h1>Admin View Posts</h1>
        <a href="admin_dashboard.php">Back to Dashboard</a>
    </header>

    <main>
        <section class="announcements">
            <?php
            if ($result->rowCount() > 0) {
                while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                    $postTime = strtotime($row["timestamp"]);
                    $formattedTime = date("F j, Y, g:i a", $postTime);

                    echo '<div class="announcement">';
                    echo '<p class="post-info">' . $row["name"] . ' - ' . $formattedTime . '</p>';
                    echo '<p class="post-content">' . $row["description"] . '</p>';
                    echo '<p class="post-content">' . $row["post_type"] . '</p>';

                    // Check if an image is attached
                    if (!empty($row["image_path"])) {
                        echo '<div class="post-image-container">';
                        echo '<img src="' . $row["image_path"] . '" alt="Posted Image">';
                        echo '</div>';
                    }

                
                    echo '</div>';
                }
            } else {
                echo "0 results";
            }
            ?>
        </section>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Admin View Posts</p>
    </footer>

    <script defer src="like.js"></script>
</body>

</html>
