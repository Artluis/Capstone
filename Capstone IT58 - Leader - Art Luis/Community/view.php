<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>View Announcements</title>
</head>
<body>

<div class="container">
    <h1>View Announcements</h1>

    <!-- Display section for announcements -->
    <div class="announcements">
        <?php include('display.php'); ?>
    </div>

    <!-- Back to Dashboard Link -->
    <div class="back-link">
        <a href="index.html">Back to Dashboard</a>
    </div>

    <!-- JavaScript for Like Button -->
    <script src="like.js"></script>
</div>

</body>
</html>
