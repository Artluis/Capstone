<?php
session_start();
$host = '34.143.199.190'; 
$dbname = 'it58';   
$username = 'root';       
$password = 'capstonedb';

// Connect to the database (optional)
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}

// Check if admin is logged in
if (!isset($_SESSION['email']) || $_SESSION['usertype'] != 'admin') {
    header('Location: login.php');
    exit();
}

// Fetch the current admin's email
$admin_email = $_SESSION['email'];

// Fetch users
$stmt = $pdo->prepare("SELECT fname, lname, email FROM users WHERE email != :admin_email");
$stmt->execute(['admin_email' => $admin_email]);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle new message submission via AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = $_POST['message'];
    $user_email = $_POST['user_email'];

    if (!empty($message)) {
        // Read existing messages
        $messages = json_decode(file_get_contents('messages.json'), true);

        // Append new message
        $messages['messages'][] = [
            'sender_email' => $admin_email,
            'receiver_email' => $user_email,
            'message' => $message,
            'timestamp' => date('Y-m-d H:i:s'),
            'status' => 'unread'
        ];

        // Save updated messages back to JSON file
        file_put_contents('messages.json', json_encode($messages, JSON_PRETTY_PRINT));
    }
    exit(); // End the PHP script for AJAX
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Chat</title>
     <link
      rel="icon"
      type="image/png"
      sizes="192x192"
      href="/Logo2.jpg"
    />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
      body {
    font-family: Arial, sans-serif;
 
    margin: 0;
    padding: 0;
}


#adminchatdiv {
    max-width: 800px;
    margin: 50px auto;
    background-color: #FFFFFF;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    margin-top: 10px;
}

h5 {
    background: #42b3c3;
    color: #ffffff;
    padding: 10px;
    margin: 0;
}

.chat-wrapper {
    display: flex;
}

#user-list {
    width: 200px; /* Fixed width for user list */
    padding: 10px;
    border-right: 1px solid #dddddd;
  
    height: 400px; /* Match chat box height */
    overflow-y: auto;
}

#user-list ul {
    list-style: none;
    padding: 0;
}

#user-list li {
    margin: 5px 0;
    background-color: #42b3c3;
    text-align: center;
    padding: 5px;
    border-radius: 3px;
}
#user-list li:hover{
    background-color: #94e9f0;
}
#user-list a {
    text-decoration: none;
    color: black;
}

#chat-box {
    flex: 1; /* Take up remaining space */
    padding: 15px;
    height: 400px; /* Match user list height */
    overflow-y: auto;
   
}

.message {
    margin-bottom: 15px;
    clear: both;
}

.admin {
    text-align: right;
}

.user {
    text-align: left;
}

.bubble {
    display: inline-block;
    padding: 10px 15px;
    border-radius: 20px;
    max-width: 70%;
    position: relative;
}

.bubble.admin {
    background-color: #94e9f0;
    color: #0f5132;
    border-top-right-radius: 0;
    margin-left: auto;
}

.bubble.user {
    background-color: #cfe2ff;
    color: #1c3f95;
    border-top-left-radius: 0;
    margin-right: auto;
}

#chat-form {
    display: flex;
    padding: 10px;
   
}

#message {
    flex: 1;
    padding: 10px;
    border: 1px solid #dddddd;
    border-radius: 20px;
    margin-right: 10px;
}

#chat-form button {
    padding: 10px 15px;
    background: #4267B2;
    color: #ffffff;
    border: none;
    border-radius: 20px;
    cursor: pointer;
    transition: background 0.3s;
}

#chat-form button:hover {
    background: #365899;
}

#chat-box .bubble:after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 10px;
    border-width: 10px;
    border-style: solid;
    border-color: transparent transparent #d1e7dd transparent;
    display: none; /* Hide the arrow by default */
    background-color: #ffffffde;
}

.admin .bubble:after {
    left: auto;
    right: 10px;
    border-color: transparent transparent #cfe2ff transparent;
}

        header{
        background-image: url(coco.png); 
        background-size:cover;
        background-color: aliceblue;
        background-repeat: no-repeat;
        height: 110px;
        
    }
    #reportheader {margin-top: -2px;margin-left: 0px;margin-right: 0px;
background-color: #42b3c2;
border-top-right-radius:7px; 
border-top-left-radius:7px; 
color: aliceblue;
padding:10px;
text-align: center;
margin-bottom:0;
}
button {
  outline: none;
  border: none;
  background: transparent;
  cursor: pointer;
}
body{
    background: url(../logobg5.png);
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed; /* Makes the background fixed */
    /* Center the image */
    background-position: bottom;

}  
.notification-badge {
    background-color: red;
    color: white;
    padding: 2px 5px;
    border-radius: 50%;
    font-size: 10px;
    position: absolute;
    top: 0;
    right: 0;
    transform: translate(50%, -50%);
}
    </style>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A==" crossorigin="anonymous" referrerpolicy="no-referrer"
      />
      
</head>
<header>

</header>
<body>
  
<script>function fromachat() {window.location.href = 'admin-side.php';} </script>
<div id="adminchatdiv">
        <h5 style="text-align:center; border-bottom:1px solid black;"><span style="float: left;"><button type="button" style=" color:white;" onclick="fromachat()" >
            <i class="fa-solid fa-angles-left"></i>Go Back</button></span> Admin Chat Panel</h5>
        <div class="chat-wrapper">
            <div  id="user-list">
                <h3 style="background-color:#42b3c3; margin:-10px -10px 0 -10px ; padding: 10px 0 10px 0; text-align:center;">Chat list:</h3>
               <ul>
    <?php foreach ($users as $user): ?>
        <li style="position: relative;">
            <a href="admin_chat.php?user=<?php echo $user['email']; ?>" onclick="clearBadge('<?php echo $user['email']; ?>')">
                <?php echo $user['fname'] . ' ' . $user['lname']; ?>
            </a>
            <span id="badge-<?php echo $user['email']; ?>" class="notification-badge" style="display: none;"> <i class="fas fa-envelope"></i></span>
        </li>
    <?php endforeach; ?>
</ul>
            </div>
            <div id="chat-box"></div>
        </div>
        <form id="chat-form">
            <input type="text" id="message" name="message" placeholder="Type your message..." required>
            <button type="submit">Send</button>
        </form>
    </div>

  <script>



        var userEmail = '<?php echo isset($_GET['user']) ? $_GET['user'] : ''; ?>';

  // Function to display the badge for a specific user
function showBadge(email) {
    document.getElementById(`badge-${email}`).style.display = 'block';
}

// Function to hide the badge when admin clicks to view the chat
// Function to hide the badge when admin clicks to view the chat
function clearBadge(email) {
    document.getElementById(`badge-${email}`).style.display = 'none';
    
    // Send an AJAX request to mark messages as read for this user
    $.post('mark_messages_read.php', { user_email: email }, function(response) {
        if (response.status === 'success') {
            console.log("Messages marked as read for " + email);
        } else {
            console.error("Failed to mark messages as read:", response.message);
        }
    }, "json");
}


// Fetch messages and update badges
function fetchMessages() {
    $.getJSON('messages.json', function(data) {
        const chatBox = $('#chat-box');
        
        // Capture the scroll position before updating messages
        const isScrolledToBottom = chatBox.scrollTop() + chatBox.innerHeight() >= chatBox[0].scrollHeight - 10;

        // Clear the chat box before adding new messages
        chatBox.empty();
        
        const currentChatUser = userEmail; // The user currently being chatted with by the admin

        // Track which users have sent unread messages
        const unreadMessages = {};

        data.messages.forEach(function(msg) {
            // Display messages in chat box if they belong to the selected user
            if (msg.receiver_email === currentChatUser || msg.sender_email === currentChatUser) {
                var bubbleClass = msg.sender_email === currentChatUser ? 'user' : 'admin';
                chatBox.append('<div class="message ' + bubbleClass + '"><div class="bubble ' + bubbleClass + '">' + msg.message + ' <br><small><em>(' + msg.timestamp + ')</em></small></div></div>');
            }

            // Check if there's a new message for the admin and mark it as unread
            if (msg.receiver_email === '<?php echo $admin_email; ?>' && msg.status === 'unread') {
                unreadMessages[msg.sender_email] = true;
            }
        });

        // Show badges for users with unread messages
        Object.keys(unreadMessages).forEach(email => {
            if (email !== currentChatUser) { // Only show badge if the message is from a different user
                showBadge(email);
            }
        });

        // If the user was scrolled to the bottom, keep them at the bottom
        if (isScrolledToBottom) {
            chatBox.scrollTop(chatBox[0].scrollHeight);
        }
    });
}


$(document).ready(function() {
    setInterval(fetchMessages, 2000);

    $('#chat-form').submit(function(e) {
        e.preventDefault();
        var message = $('#message').val();
        $.post('admin_chat.php', { message: message, user_email: userEmail }, function() {
            $('#message').val('');
            fetchMessages();
        });
    });
});

</script>
</body>
</html>
