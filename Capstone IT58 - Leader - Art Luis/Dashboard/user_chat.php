<?php
session_start();

// Ensure the resident is logged in
if (!isset($_SESSION['email']) || $_SESSION['usertype'] != 'user') {
    header('Location: login.php');
    exit();
}

$resident_email = $_SESSION['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = $_POST['message'];

    if (!empty($message)) {
        // Load existing messages
        $messages = json_decode(file_get_contents('messages.json'), true);

        // Append the new message
        $messages['messages'][] = [
            'sender_email' => $resident_email,
            'receiver_email' => 'regalaart312@gmail.com', // Replace with admin email
            'message' => $message,
            'timestamp' => date('Y-m-d H:i:s'),
            'status' => 'unread' // Mark as unread for the admin
        ];

        // Save updated messages
        file_put_contents('messages.json', json_encode($messages, JSON_PRETTY_PRINT));

        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Message cannot be empty']);
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
     <link
      rel="icon"
      type="image/png"
      sizes="192x192"
      href="/Logo2.jpg"
    />
    <title>User Chat</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script><script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
    <style>
         body {
        font-family: Arial, sans-serif;
        
        margin: 0;
        padding: 0;
    }
 header{
        background-image: url(coco.png); 
        background-size:cover;
        background-color: aliceblue;
        background-repeat: no-repeat;
        height: 110px;
        
    }
#chat-container {
    max-width: 600px;
    margin: 30px auto;
    background-color: #ffffff;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

h5 {
    background-color: #42b3c2;
    color: #ffffff;
    padding: 10px;
    margin: 0;
    font-size: 16px;
    font-weight: bold;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

h5 button {
    background: none;
    border: none;
    color: #ffffff;
    font-size: 16px;
    cursor: pointer;
    transition: color 0.3s ease;
}

h5 button:hover {
    color: #e0e0e0;
}

#chat-box {
    height: 350px;
    padding: 15px;
    overflow-y: auto;
    background-color: #f9f9f9;
    border-top: 1px solid #e0e0e0;
    border-bottom: 1px solid #e0e0e0;
    display: flex;
    flex-direction: column;
    gap: 10px;
    position:relative;
    padding-bottom:60px;
}

.message {
    display: flex;
    clear: both;
}

.message.resident {
    justify-content: flex-end;
}

.message.admin {
    justify-content: flex-start;
}

.bubble {
    max-width: 70%;
    padding: 10px 15px;
    font-size: 14px;
    border-radius: 20px;
    word-wrap: break-word;
    display: inline-block;
    position: relative;
}

.bubble.resident {
    background-color: #42b3c2;
    color: #ffffff;
    border-top-right-radius: 0;
    text-align: left;
}

.bubble.admin {
    background-color: #cfe2ff;
    color: #495057;
    border-top-left-radius: 0;
    text-align: left;
}

.bubble {
    display: inline-block;
    padding: 8px 12px;
    border-radius: 20px;
    max-width: 70%;
    position: relative;
    margin-bottom: 10px; /* Adjust for spacing between messages */
}

.bubble.resident {
    background-color: #42b3c2;
    color: #fff;
    text-align: right;
    margin-left: auto;
}

.bubble.admin {
    background-color:#cfe2ff;
    color: #333;
    text-align: left;
    margin-right: auto;
}


#chat-form {
    display: flex;
    padding: 15px;
    background-color: #ffffff;
    border-top: 1px solid #e0e0e0;
}

#message {
    flex: 1;
    padding: 10px;
    border: 1px solid #cccccc;
    border-radius: 20px;
    font-size: 14px;
    margin-right: 10px;
    outline: none;
    transition: border-color 0.3s ease;
}

#message:focus {
    border-color: #42b3c2;
}

#chat-form button {
    padding: 10px 20px;
    background-color: #42b3c2;
    color: #ffffff;
    border: none;
    border-radius: 20px;
    font-size: 14px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

#chat-form button:hover {
    background-color: #3b9ca8;
}

/* Custom scrollbar for chat */
#chat-box::-webkit-scrollbar {
    width: 6px;
}

#chat-box::-webkit-scrollbar-thumb {
    background-color: #cccccc;
    border-radius: 10px;
}

#chat-box::-webkit-scrollbar-thumb:hover {
    background-color: #42b3c2;
}
    #reportheader {margin-top: -2px;margin-left: -30px;margin-right: -30px;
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



}




    </style>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A==" crossorigin="anonymous" referrerpolicy="no-referrer"
     />
</head>
<header>

</header>
<body>
  
<script>function fromuchat() {window.location.href = 'user-side.php';} </script>
<main>
    
    <div id="chat-container">
    <h5 style="text-align:center; padding-right:40%;"><span style="float: left;"><button type="button" style=" color:white;" onclick="fromuchat()" ><i class="fa-solid fa-angles-left"></i>Go Back</button></span> Chat with Admin</h5>
            <div id="chat-box"></div>
            <form id="chat-form">
                <input type="text" id="message" name="message" placeholder="Type your message..." required>
                <button type="submit">Send</button>
            </form>
        </div>
  <script>
    let isScrollingUp = false;

    function fetchMessages() {
        $.getJSON('messages.json', function (data) {
            const chatBox = $('#chat-box');
            const isAtBottom = chatBox.scrollTop() + chatBox.innerHeight() >= chatBox[0].scrollHeight;

            chatBox.empty();

            data.messages.forEach(function (msg) {
                const messageClass = msg.sender_email === '<?php echo $resident_email; ?>' ? 'resident' : 'admin';
                const bubbleClass = msg.sender_email === '<?php echo $resident_email; ?>' ? 'resident' : 'admin';

                chatBox.append(`
                    <div class="message ${messageClass}">
                        <div class="bubble ${bubbleClass}">
                            ${msg.message} <br><small><em>${msg.timestamp}</em></small>
                        </div>
                    </div>
                `);
            });

            // Scroll only if the user is not actively scrolling up
            if (isAtBottom && !isScrollingUp) {
                chatBox.scrollTop(chatBox[0].scrollHeight);
            }
        });
    }

    $('#chat-box').on('scroll', function () {
        const chatBox = $(this);
        const isAtTop = chatBox.scrollTop() === 0;

        // Detect if user is scrolling up
        isScrollingUp = isAtTop || chatBox.scrollTop() < chatBox[0].scrollHeight - chatBox.innerHeight();
    });

    $('#chat-form').submit(function (e) {
        e.preventDefault();
        const message = $('#message').val();

        $.post('user_chat.php', { message: message }, function (response) {
            if (response.status === 'success') {
                $('#message').val('');
                fetchMessages();

                // Scroll to bottom after sending a message
                const chatBox = $('#chat-box');
                chatBox.scrollTop(chatBox[0].scrollHeight);
            } else {
                alert(response.message);
            }
        }, 'json');
    });

    $(document).ready(function () {
        fetchMessages();
        setInterval(fetchMessages, 2000);
    });
</script>



    
</main>

</body>
</html>
