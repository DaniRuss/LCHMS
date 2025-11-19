<?php
include '../db/dbcon.php';
session_start();
$user=$_SESSION['kpadminserssession'];
$query1=mysqli_query($dbcon,"select * from assetusers where asstusername='$user'");
$rec1=mysqli_fetch_array($query1);
$ulist=$rec1['AssetUList'];
$orgid=$rec1['org']; 
$date  = mysqli_real_escape_string($dbcon,date('Y-m-d'));

if(isset($_POST['Reject'])){

	$rno = htmlspecialchars(trim(mysqli_real_escape_string($dbcon,$_POST['patientlist'])));
	$aseetlist = htmlspecialchars(trim(mysqli_real_escape_string($dbcon,$_POST['mnumber'])));
	$name = htmlspecialchars(trim(mysqli_real_escape_string($dbcon,$_POST['name'])));
	$gender = htmlspecialchars(trim(mysqli_real_escape_string($dbcon,$_POST['gender'])));
	$reason = htmlspecialchars(trim(mysqli_real_escape_string($dbcon,$_POST['reason'])));
	$dobrith = htmlspecialchars(trim(mysqli_real_escape_string($dbcon,$_POST['dobrith'])));
	if(strlen($reason) < 10 )
	{
	echo "<script>alert('Reason Must Contain at least 10 Charactors!');location.replace('requestquestions.php')</script>";
	return;
	}
$recivedby = htmlspecialchars(trim(mysqli_real_escape_string($dbcon,$_POST['userlist'])));
$query = "insert into ptransferlist(patientlist,mnumber,name,gender,dobrith,reason,status,trasferedby,recivedby,date) VALUES ('$rno','$aseetlist','$name','$gender','$dobrith','$reason','first','$ulist','$recivedby','$date')";
$result = mysqli_query($dbcon, $query) or die(mysqli_error($dbcon));
mysqli_query($dbcon, "update assetsonhand set status='tresfered' where patientlist='$rno'");
if($result == true)
{
echo "<script>alert('Request Sent Secessfully!');location.replace('requestquestions.php')</script>";
else
	echo "<script>alert('Request Not Secessful Tray Again!');location.replace('requestquestions.php');</script>";
}

?>
