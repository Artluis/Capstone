<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Mental Health Check-in</title>
</head>
<body>
    <div class="container">
    <div onclick="history.back()" class="close-btn">&times;</div>
        <div id="question-container">
            <h2 id="question">Mental Health Check-in!</h2>
            <div id="options-container"></div>
            <button id="next-btn" onclick="nextQuestion()">Next</button>
        </div>
        <div id="result-container" style="display: none;">
            <h2 id="result-title">Your Mental Health Status:</h2>
            <p id="result"></p>
            <div id="advice-container">
                <h3>Based on Your Answers:</h3>
                <p id="feelings"></p>
                <p id="actions"></p>
                <p id="additional-info"></p>
            </div>
            <button id="back-btn" onclick="restartTest()">Restart Test</button>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>
