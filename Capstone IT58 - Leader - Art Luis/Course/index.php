<?php include '../login/conn.php';
session_start();
if(!isset($_SESSION["email"])){
    header("Location:../login/login.php");
	exit();
}
	function checkUserRole() {
    if (isset($_SESSION["usertype"])) {
       
        if ($_SESSION["usertype"] === "user") {
			
        } 
        else if($_SESSION["usertype"] === "admin"){

        }
        else {
            header("Location: ../login/login.php");
			session_unset();
			exit();
        }
    } else {
        header("Location: ../login/login.php");
		session_unset();
        exit();	
    }
}
checkUserRole();
$email = $_SESSION['email'];
    $sql ="SELECT * FROM profile WHERE email ='$email'";
    $stmt = $pdo->query($sql);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>SHS Personality Quiz</title>
</head>
<body>
    <div class="container">
    <div onclick="history.back()" class="close-btn">&times;</div>
        <div id="question-container">
            <h2 id="question">SHS Personality Quiz</h2>
            <p id="quiz-intro">Still unsure about what to take in Senior High? Take this SHS Personality Quiz to know more about the possible Senior High School paths that you can take based on your personality!</p>
            <label for="name">Enter Your Name:</label>
            <input type="text" id="name" placeholder="Your Name" autocomplete="off">
            <button id="start-btn" onclick="startQuiz()">Start Quiz</button>
        </div>
        <div id="options-container"></div>
        <button id="next-btn" onclick="nextQuestion()">Next</button>
        <div id="result-container" style="display: none;">
            <h2 id="result-title">Your SHS Track and Strand:</h2>
            <p id="result"></p>
            <button id="back-btn" onclick="restartQuiz()">Restart Quiz</button>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>
