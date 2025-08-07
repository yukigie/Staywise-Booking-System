<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Chat System</title>
    <style>
        #chat-box {
            width: 50%;
            border: 1px solid #ccc;
            overflow-y: scroll;
            margin-bottom: 10px;
            float: right;
        }
        #chat-box div {
            padding: 5px;
            margin: 5px 0;
        }
        .user1 {
            text-align: left;
        }
        .user2 {
            text-align: right;
        }
        input {
            float: right;
        }
    </style>
</head>
<body>
    <div id="chat-box"></div>
    <input type="text" id="user" placeholder="User">
    <input type="text" id="message" placeholder="Message">
    <button onclick="sendMessage()">Send</button>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function loadMessages() {
            $.ajax({
                url: 'load_messages.php',
                method: 'GET',
                success: function(data) {
                    const messages = JSON.parse(data);
                    const chatBox = document.getElementById('chat-box');
                    chatBox.innerHTML = '';
                    messages.forEach(msg => {
                        const div = document.createElement('div');
                        div.className = msg.user === 'User1' ? 'user1' : 'user2';
                        div.textContent = `${msg.user}: ${msg.message} (${msg.timestamp})`;
                        chatBox.appendChild(div);
                    });
                    chatBox.scrollTop = chatBox.scrollHeight;
                }
            });
        }

        function sendMessage() {
            const user = document.getElementById('user').value;
            const message = document.getElementById('message').value;
            if (user && message) {
                $.ajax({
                    url: 'save_message.php',
                    method: 'POST',
                    data: { user: user, message: message },
                    success: function(response) {
                        document.getElementById('message').value = '';
                        loadMessages();
                    }
                });
            }
        }

        setInterval(loadMessages, 1000);
        loadMessages();
    </script>
</body>
</html>
