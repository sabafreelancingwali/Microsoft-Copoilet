<?php
include 'db.php';
$id = $_POST['id'];
$stmt = $conn->prepare("DELETE FROM saved_responses WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();
$conn->close();
?>