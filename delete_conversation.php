<?php
include 'db.php';
$conv_id = $_POST['conv_id'];
$stmt = $conn->prepare("DELETE FROM conversations WHERE id = ?");
$stmt->bind_param("i", $conv_id);
$stmt->execute();
$stmt->close();
$conn->close();
?>