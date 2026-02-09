<?php

include 'conn.php'; // Include your database connection file

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['email'])) {
    $email = $_POST['email'];

    // Prepare the SQL statement
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    // Fetch the user information
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        echo "<p><strong>First Name:</strong> " . htmlspecialchars($user['fname']) . "</p>";
        echo "<p><strong>Last Name:</strong> " . htmlspecialchars($user['lname']) . "</p>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($user['email']) . "</p>";
        echo "<p><strong>Mobile No:</strong> " . htmlspecialchars($user['mobileno']) . "</p>";
        echo "<p><strong>Address:</strong> " . htmlspecialchars($user['address']) . "</p>";
        echo "<p><strong>Occupation:</strong> " . htmlspecialchars($user['occupation']) . "</p>";
        echo "<p><strong>Civil Status:</strong> " . htmlspecialchars($user['civilstatus']) . "</p>";
        echo "<p><strong>Religion:</strong> " . htmlspecialchars($user['relegion']) . "</p>";
        echo "<p><strong>Birthdate:</strong> " . htmlspecialchars($user['birthdate']) . "</p>";
        echo "<p><strong>Gender:</strong> " . htmlspecialchars($user['gender']) . "</p>";
        echo "<p><strong>Status:</strong> " . htmlspecialchars($user['status']) . "</p>";
      
    } else {
        echo "<p>User information not found.</p>";
    }
}
?>