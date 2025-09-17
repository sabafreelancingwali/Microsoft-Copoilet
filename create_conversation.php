<?php
session_start();
if (!isset($_SESSION['user_id'])) exit(json_encode(['success' => false]));
include 'db.php';
$user_id = $_SESSION['user_id'];
$title = $_POST['title'];
$stmt = $conn->prepare("INSERT INTO conversations (user_id, title) VALUES (?, ?)");
$stmt->bind_param("is", $user_id, $title);
$success = $stmt->execute();
$conv_id = $conn->insert_id;
$stmt->close();
$conn->close();
echo json_encode(['success' => $success, 'conversation_id' => $conv_id]);
?>