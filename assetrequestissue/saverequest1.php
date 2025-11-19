<?php
include '../db/dbcon.php';
session_start();
$user=$_SESSION['kpadminserssession'];
$query1=mysqli_query($dbcon,"select * from assetusers where asstusername='$user'");
$rec1=mysqli_fetch_array($query1);
$AssetUList=$rec1['AssetUList'];
$name=$rec1['AssetUName'];
$po=$rec1['position']; 
$orgid=$rec1['org']; 
$date  = htmlspecialchars(mysqli_real_escape_string($dbcon,date('Y-m-d H:i:s')));

if(isset($_POST['submit'])){
    $transferlist = htmlspecialchars(trim(mysqli_real_escape_string($dbcon,$_POST['transferlist'])));
    $rno = htmlspecialchars(trim(mysqli_real_escape_string($dbcon,$_POST['patientlist'])));
    /*
    $aseetlist = htmlspecialchars(trim(mysqli_real_escape_string($dbcon,$_POST['mnumber'])));
    $name = htmlspecialchars(trim(mysqli_real_escape_string($dbcon,$_POST['name'])));
    $dobrith = htmlspecialchars(trim(mysqli_real_escape_string($dbcon,$_POST['dobrith'])));
    $gender = htmlspecialchars(trim(mysqli_real_escape_string($dbcon,$_POST['gender'])));
    */
    $procode = htmlspecialchars(trim(mysqli_real_escape_string($dbcon,$_POST['ordershet'])));
    $status = htmlspecialchars(trim(mysqli_real_escape_string($dbcon,$_POST['status'])));
    for($i = 0; $i < count($_POST['diagnosticname']); $i++){
$diagnostic = trim(mysqli_real_escape_string($dbcon,$_POST['diagnosticname'][$i]));

$query = "INSERT INTO ordersheet (transferlist,patientlist,oreder,diagnosticname,status,regby,date)
VALUES ('$transferlist','$rno','$procode','$diagnostic','$status','$AssetUList','$date')";
$result = mysqli_query($dbcon, $query) or die(mysqli_error($dbcon));
//mysqli_query($dbcon, "update assetsonhand set status='asked',reciveno='$reqcode', assetowner='$AssetUList' where assetonhandlist='$procode'");
if($result == true)
echo "<script>alert('Request Secessfully!');location.replace('ordershet.php')</script>";
else
echo "<script>alert('Not Secessful, Tray Again!');location.replace('ordershet.php');</script>";

}
}
?>
