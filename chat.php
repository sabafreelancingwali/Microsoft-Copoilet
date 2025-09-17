<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Copilot Clone - Chat</title>
    <script src="https://js.puter.com/v2/"></script>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f9f9f9; margin: 0; display: flex; height: 100vh; overflow: hidden; }
        .sidebar { width: 250px; background: #ffffff; border-right: 1px solid #e0e0e0; padding: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.05); }
        .sidebar h2 { color: #0078d4; margin-bottom: 20px; }
        .sidebar button { background: #0078d4; color: white; width: 100%; padding: 10px; border: none; border-radius: 6px; margin-bottom: 20px; cursor: pointer; transition: background 0.3s; }
        .sidebar button:hover { background: #005a9e; }
        .chat-container { flex: 1; display: flex; flex-direction: column; }
        .chat-messages { flex: 1; overflow-y: auto; padding: 20px; background: #f3f4f6; }
        .message { margin-bottom: 20px; padding: 15px; border-radius: 10px; max-width: 80%; animation: messageIn 0.3s ease; }
        @keyframes messageIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .user-message { background: #0078d4; color: white; align-self: flex-end; }
        .ai-message { background: #ffffff; color: #333; align-self: flex-start; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .ai-message button { background: #e5e7eb; color: #0078d4; border: none; padding: 8px 12px; margin-right: 10px; border-radius: 4px; cursor: pointer; transition: background 0.3s; }
        .ai-message button:hover { background: #d1d5db; }
        .input-area { display: flex; padding: 20px; background: #ffffff; border-top: 1px solid #e0e0e0; }
        input { flex: 1; padding: 12px; border: 1px solid #ccc; border-radius: 6px 0 0 6px; font-size: 16px; }
        button.send { background: #0078d4; color: white; padding: 12px 20px; border: none; border-radius: 0 6px 6px 0; cursor: pointer; transition: background 0.3s; }
        button.send:hover { background: #005a9e; }
        .suggestions { margin-top: 10px; font-size: 14px; color: #666; }
        @media (max-width: 600px) { .sidebar { width: 100%; height: auto; } .chat-container { flex-direction: column; } }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Copilot</h2>
        <button onclick="newChat()">New Chat</button>
        <button onclick="redirectToHistory()">View History</button>
        <button onclick="redirectToHome()">Home</button>
        <button onclick="redirectToLogout()">Logout</button>
    </div>
    <div class="chat-container">
        <div class="chat-messages" id="chatMessages"></div>
        <div class="input-area">
            <input type="text" id="userInput" placeholder="Type your message..." oninput="showSuggestions()">
            <button class="send" onclick="sendMessage()">Send</button>
        </div>
        <div class="suggestions" id="suggestions"></div>
    </div>
    <script>
        const userId = <?php echo $user_id; ?>;
        let conversationId = null;
        let messages = [];

        async function loadConversation() {
            const urlParams = new URLSearchParams(window.location.search);
            const prompt = urlParams.get('prompt');
            if (prompt) document.getElementById('userInput').value = prompt;
            await newChat(); // Start new conversation by default
        }

        async function newChat() {
            const title = prompt('Enter conversation title (optional):') || 'New Chat';
            const response = await fetch('create_conversation.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `user_id=${userId}&title=${encodeURIComponent(title)}`
            });
            const data = await response.json();
            if (data.success) {
                conversationId = data.conversation_id;
                document.getElementById('chatMessages').innerHTML = '';
                messages = [];
            }
        }

        async function sendMessage() {
            const input = document.getElementById('userInput');
            const message = input.value.trim();
            if (!message || !conversationId) return;
            addMessage(message, true);
            input.value = '';
            document.getElementById('suggestions').innerText = '';

            // Save user message to DB
            await fetch('save_message.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `conversation_id=${conversationId}&is_user=1&content=${encodeURIComponent(message)}`
            });

            // AI response with streaming
            try {
                const aiResponse = await puter.ai.chat(applyTemplate(message), { model: 'gpt-5-nano', stream: true });
                let fullResponse = '';
                const aiMessageElem = addMessage('', false, true);
                for await (const part of aiResponse) {
                    fullResponse += part?.text || '';
                    aiMessageElem.querySelector('.content').innerText = fullResponse;
                }
                addResponseActions(aiMessageElem, fullResponse);

                // Save AI response to DB
                await fetch('save_message.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `conversation_id=${conversationId}&is_user=0&content=${encodeURIComponent(fullResponse)}`
                });
            } catch (error) {
                addMessage('Error: AI response failed.', false);
            }
        }

        function applyTemplate(message) {
            // Predefined task templates
            if (message.startsWith('Summarize')) return `Summarize the following concisely: ${message}`;
            if (message.startsWith('Write an email')) return `Draft a professional email: ${message}`;
            return message; // Default
        }

        function addMessage(content, isUser, isPlaceholder = false) {
            const messagesDiv = document.getElementById('chatMessages');
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${isUser ? 'user-message' : 'ai-message'}`;
            messageDiv.innerHTML = `<div class="content">${content}</div>`;
            messagesDiv.appendChild(messageDiv);
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
            messages.push({ isUser, content });
            return messageDiv;
        }

        function addResponseActions(elem, content) {
            const actions = document.createElement('div');
            actions.innerHTML = `
                <button onclick="copyResponse('${encodeURIComponent(content)}')">Copy</button>
                <button onclick="saveResponse('${encodeURIComponent(content)}')">Save</button>
                <button onclick="deleteMessage(this)">Delete</button>
            `;
            elem.appendChild(actions);
        }

        function copyResponse(content) {
            navigator.clipboard.writeText(decodeURIComponent(content));
            alert('Copied!');
        }

        async function saveResponse(content) {
            await fetch('save_response.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `user_id=${userId}&content=${content}`
            });
            alert('Saved!');
        }

        function deleteMessage(btn) {
            btn.parentElement.parentElement.remove();
        }

        function showSuggestions() {
            const input = document.getElementById('userInput').value.toLowerCase();
            let suggestion = '';
            if (input.includes('code')) suggestion = 'Smart suggestion: Want me to fix or explain code?';
            else if (input.includes('email')) suggestion = 'Smart suggestion: I can draft emails for you.';
            document.getElementById('suggestions').innerText = suggestion;
        }

        function redirectToHistory() { window.location.href = 'history.php'; }
        function redirectToHome() { window.location.href = 'index.php'; }
        function redirectToLogout() { window.location.href = 'logout.php'; }

        loadConversation();
    </script>
</body>
</html>