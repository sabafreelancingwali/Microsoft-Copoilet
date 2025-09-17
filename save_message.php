<?php
include 'db.php';
$conv_id = $_POST['conversation_id'];
$is_user = $_POST['is_user'];
$content = $_POST['content'];
$stmt = $conn->prepare("INSERT INTO messages (conversation_id, is_user, content) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $conv_id, $is_user, $content);
$stmt->execute();
$stmt->close();
$conn->close();
?>