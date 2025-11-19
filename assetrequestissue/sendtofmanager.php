<?php
include '../db/dbcon.php';
session_start();
$user = $_SESSION['kpadminserssession'];
$query1 = mysqli_query($dbcon, "SELECT * FROM assetusers WHERE asstusername='$user'");
$rec1 = mysqli_fetch_array($query1);
$ulist = $rec1['AssetUList'];
$orgid = $rec1['org'];
$date = mysqli_real_escape_string($dbcon, date('Y-m-d'));

if (isset($_POST['Reject'])) {
    $patienthistorylist = htmlspecialchars(trim(mysqli_real_escape_string($dbcon, $_POST['patienthistorylist'])));
    $transferlist = htmlspecialchars(trim(mysqli_real_escape_string($dbcon, $_POST['transferlist'])));
    $rno = htmlspecialchars(trim(mysqli_real_escape_string($dbcon, $_POST['patientlist'])));
    $halabnames = $_POST['labnames'] ?? [];
    $reciver = htmlspecialchars(trim(mysqli_real_escape_string($dbcon, $_POST['userlist'])));
foreach ($halabnames as $category => $selectedLabNames) {
    foreach ($selectedLabNames as $labName) {
        $query1 = "INSERT INTO patienthistory(transferlist, patientlist, transferedby, recivedby, labtypeid, lablistid, status, date)
                    VALUES ('$transferlist', '$rno', '$ulist', '$reciver', '$category', '$labName', 'first', '$date')";
        $result1 = mysqli_query($dbcon, $query1) or die(mysqli_error($dbcon));
    }
}

mysqli_query($dbcon, "UPDATE ptransferlist SET status='transferlab' WHERE patientlist='$rno'");

if ($result1 == true) {
    echo "<script>alert('Request Successful!');location.replace('requestquestions.php')</script>";
} else {
    echo "<script>alert('Request Not Successful. Try Again!');location.replace('requestquestions.php');</script>";
}}
?>