<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "registral";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed");

$case_no = $_POST['case_no'] ?? '';

$response = 'ok';

if (preg_match('/^\d{4}$/', $case_no)) {
    $stmt = $conn->prepare("SELECT id FROM afesasem_mez WHERE case_no = ?");
    $stmt->bind_param("s", $case_no);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $response = 'exists';
    }

    $stmt->close();
}

$conn->close();
echo $response;
?>
