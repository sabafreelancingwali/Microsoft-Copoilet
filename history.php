<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
$user_id = $_SESSION['user_id'];
include 'db.php';
$conversations = $conn->query("SELECT * FROM conversations WHERE user_id = $user_id ORDER BY created_at DESC");
$saved = $conn->query("SELECT * FROM saved_responses WHERE user_id = $user_id ORDER BY created_at DESC");
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Copilot Clone - History</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f3f4f6; margin: 0; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        h1 { color: #0078d4; text-align: center; margin-bottom: 40px; }
        .section { margin-bottom: 40px; }
        .section h2 { color: #005a9e; margin-bottom: 20px; }
        .item { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 10px rgba(0,0,0,0.1); margin-bottom: 20px; transition: transform 0.3s; }
        .item:hover { transform: translateY(-5px); }
        .item button { background: #0078d4; color: white; border: none; padding: 8px 12px; margin-right: 10px; border-radius: 4px; cursor: pointer; transition: background 0.3s; }
        .item button:hover { background: #005a9e; }
        .item .delete { background: #d9534f; }
        .item .delete:hover { background: #c9302c; }
        nav { text-align: center; margin-bottom: 20px; }
        nav button { background: #0078d4; color: white; padding: 10px 20px; border: none; border-radius: 6px; margin: 0 10px; cursor: pointer; transition: background 0.3s; }
        nav button:hover { background: #005a9e; }
        @media (max-width: 600px) { .item { padding: 15px; } }
    </style>
</head>
<body>
    <nav>
        <button onclick="redirectToHome()">Home</button>
        <button onclick="redirectToChat()">Chat</button>
        <button onclick="redirectToLogout()">Logout</button>
    </nav>
    <div class="container">
        <h1>Chat History & Saved Responses</h1>
        <div class="section">
            <h2>Conversations</h2>
            <?php while ($conv = $conversations->fetch_assoc()): ?>
                <div class="item">
                    <h3><?php echo $conv['title'] ?? 'Untitled'; ?> (<?php echo $conv['created_at']; ?>)</h3>
                    <button onclick="viewConversation(<?php echo $conv['id']; ?>)">View</button>
                    <button class="delete" onclick="deleteConversation(<?php echo $conv['id']; ?>)">Delete</button>
                </div>
            <?php endwhile; ?>
        </div>
        <div class="section">
            <h2>Saved Responses</h2>
            <?php while ($resp = $saved->fetch_assoc()): ?>
                <div class="item">
                    <p><?php echo substr($resp['content'], 0, 100) . '...'; ?> (<?php echo $resp['created_at']; ?>)</p>
                    <button onclick="copyResponse('<?php echo addslashes($resp['content']); ?>')">Copy</button>
                    <button class="delete" onclick="deleteSaved(<?php echo $resp['id']; ?>)">Delete</button>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    <script>
        async function viewConversation(convId) {
            const response = await fetch(`get_messages.php?conv_id=${convId}`);
            const messages = await response.json();
            let display = '';
            messages.forEach(msg => {
                display += `<p><b>${msg.is_user ? 'You' : 'AI'}</b>: ${msg.content}</p>`;
            });
            alert(display); // Simple view; can enhance to modal
        }

        async function deleteConversation(convId) {
            if (confirm('Delete conversation?')) {
                await fetch('delete_conversation.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `conv_id=${convId}`
                });
                window.location.reload();
            }
        }

        function copyResponse(content) {
            navigator.clipboard.writeText(content);
            alert('Copied!');
        }

        async function deleteSaved(id) {
            if (confirm('Delete saved response?')) {
                await fetch('delete_saved.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `id=${id}`
                });
                window.location.reload();
            }
        }

        function redirectToHome() { window.location.href = 'index.php'; }
        function redirectToChat() { window.location.href = 'chat.php'; }
        function redirectToLogout() { window.location.href = 'logout.php'; }
    </script>
</body>
</html>