<?php
$conn = new mysqli("localhost", "root", "", "registral");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$content = $_POST['content'];

// Insert a new record and mark as read
$sql = "INSERT INTO afesasem_mez (content, is_read) VALUES (?, 1)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $content);
$stmt->execute();

echo "success";
?>
