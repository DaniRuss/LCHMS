<?php
$servername = "localhost";  // Change this if your database is hosted elsewhere
$username = "root";
$password = "";
$dbname = "registral";

// Create connection
$dbcon = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($dbcon->connect_error) {
    die("Connection failed: " . $dbcon->connect_error);
}
?>
