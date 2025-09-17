<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Copilot Clone - Home</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: linear-gradient(135deg, #0078d4, #005a9e); color: white; margin: 0; padding: 0; }
        .header { text-align: center; padding: 60px 20px; animation: slideIn 1s ease; }
        @keyframes slideIn { from { opacity: 0; transform: translateY(-50px); } to { opacity: 1; transform: translateY(0); } }
        h1 { font-size: 48px; margin-bottom: 20px; text-shadow: 0 2px 4px rgba(0,0,0,0.2); }
        p { font-size: 20px; max-width: 800px; margin: 0 auto 40px; }
        .examples { display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; }
        .example { background: rgba(255,255,255,0.2); padding: 20px; border-radius: 10px; width: 300px; text-align: left; transition: transform 0.3s, box-shadow 0.3s; cursor: pointer; }
        .example:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.3); }
        button { background: white; color: #0078d4; padding: 15px 30px; border: none; border-radius: 8px; font-size: 18px; cursor: pointer; transition: background 0.3s, color 0.3s; margin-top: 40px; }
        button:hover { background: #e5e7eb; color: #005a9e; }
        nav { position: fixed; top: 0; width: 100%; background: rgba(0,0,0,0.1); padding: 10px; text-align: right; }
        nav a { color: white; margin: 0 20px; text-decoration: none; font-size: 16px; }
        nav a:hover { text-decoration: underline; }
        @media (max-width: 600px) { h1 { font-size: 32px; } p { font-size: 16px; } .example { width: 100%; } }
    </style>
</head>
<body>
    <nav>
        <a href="#" onclick="redirectToChat()">Chat</a>
        <a href="#" onclick="redirectToHistory()">History</a>
        <a href="#" onclick="redirectToLogout()">Logout</a>
    </nav>
    <div class="header">
        <h1>Welcome to Copilot Clone</h1>
        <p>Your AI-powered assistant for text generation, task assistance, and smart suggestions. Powered by free AI – ask anything!</p>
        <div class="examples">
            <div class="example" onclick="redirectToChatWithPrompt('Summarize this article: [paste article]')">
                <h3>Summarize Text</h3>
                <p>Get quick summaries of articles or emails.</p>
            </div>
            <div class="example" onclick="redirectToChatWithPrompt('Write an email to my boss about project update.')">
                <h3>Write Emails</h3>
                <p>Generate professional emails easily.</p>
            </div>
            <div class="example" onclick="redirectToChatWithPrompt('Fix this code: [paste code]')">
                <h3>Coding Help</h3>
                <p>Get code suggestions and fixes.</p>
            </div>
        </div>
        <button onclick="redirectToChat()">Start Chatting</button>
    </div>
    <script>
        function redirectToChat() { window.location.href = 'chat.php'; }
        function redirectToHistory() { window.location.href = 'history.php'; }
        function redirectToLogout() { window.location.href = 'logout.php'; }
        function redirectToChatWithPrompt(prompt) { window.location.href = `chat.php?prompt=${encodeURIComponent(prompt)}`; }
    </script>
</body>
</html>