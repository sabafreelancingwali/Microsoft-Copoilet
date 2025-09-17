<?php
$host = "localhost"; // Change if your DB host is different
$username = "uei4bkjtcem6s";
$password = "wmhalmspfjgz";
$dbname = "dbcvonoj8ruhuw";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>