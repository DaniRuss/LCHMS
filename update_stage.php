<?php
// Check if POST request contains required data
if (isset($_POST['case_no']) && isset($_POST['stage_of_case'])) {
    // Database connection parameters
    $servername = "localhost"; // Change this to your MySQL server hostname
    $username = "root"; // Change this to your MySQL username
    $password = ""; // Change this to your MySQL password
    $dbname = "registral"; // Change this to your database name

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Get the case number and new stage of case
    $caseNo = $conn->real_escape_string($_POST['case_no']);
    $stage_of_case = $conn->real_escape_string($_POST['stage_of_case']);

    // Update the stage of case in the 'mezgeb' table
    $sql = "UPDATE mezgeb SET stage_of_case = '$stage_of_case' WHERE case_no = $caseNo";

    if ($conn->query($sql) === TRUE) {
        echo "Record updated successfully";
    } else {
        echo "Error updating record: " . $conn->error;
    }

    $conn->close();
} else {
    echo "Invalid input";
}
?>
