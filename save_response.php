<?php
session_start();
if (!isset($_SESSION['user_id'])) exit;
include 'db.php';
$user_id = $_SESSION['user_id'];
$content = $_POST['content'];
$stmt = $conn->prepare("INSERT INTO saved_responses (user_id, content) VALUES (?, ?)");
$stmt->bind_param("is", $user_id, $content);
$stmt->execute();
$stmt->close();
$conn->close();
?>