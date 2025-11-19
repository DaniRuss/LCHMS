<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "registral";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Escape user inputs for security
    $task = isset($_POST['task']) ? $conn->real_escape_string($_POST['task']) : '';
    $type = isset($_POST['type']) ? $conn->real_escape_string($_POST['type']) : '';

    // Insert task into database table 'abatuta'
    $sql = "INSERT INTO abatuta (Enter_Task, type) VALUES ('$task', '$type')";
    if ($conn->query($sql) === TRUE) {
        echo "Notification submitted successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close connection
$conn->close();
?>
