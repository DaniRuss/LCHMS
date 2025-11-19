<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "registral";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_GET['id'])) {
    $notification_id = $_GET['id'];
    $sql_fetch_notification = "SELECT id, Enter_Task, type FROM afesasem_re WHERE id = $notification_id";
    $result = $conn->query($sql_fetch_notification);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode($row);
    } else {
        echo json_encode([]);
    }
}

// Close connection
$conn->close();
?>
