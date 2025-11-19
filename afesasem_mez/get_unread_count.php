<?php
$conn = new mysqli("localhost", "root", "", "registral");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$query = "SELECT COUNT(*) AS unread_count FROM afesasem_mez WHERE is_read = 0";
$result = $conn->query($query);
$row = $result->fetch_assoc();

echo $row['unread_count'];
?>
