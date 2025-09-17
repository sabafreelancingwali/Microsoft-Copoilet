<?php
include 'db.php';
$conv_id = $_GET['conv_id'];
$result = $conn->query("SELECT is_user, content FROM messages WHERE conversation_id = $conv_id ORDER BY created_at ASC");
$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}
$conn->close();
echo json_encode($messages);
?>