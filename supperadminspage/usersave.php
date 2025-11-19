<?php
error_reporting(E_ALL);
include '../db/dbcon.php'; 
session_start();
$user=$_SESSION['kpadminserssession'];
$query1=mysqli_query($dbcon,"select * from assetusers where asstusername='$user'");
$rec1=mysqli_fetch_array($query1);
$ulist= stripslashes(trim(mysqli_real_escape_string($dbcon,$rec1['AssetUList'])));
$date  = mysqli_real_escape_string($dbcon,date('Y-m-d'));
if(isset($_POST['submit']))
{
$name = trim(mysqli_real_escape_string($dbcon,$_POST['name']));
	if(preg_match("/([a-zA-Z])/", $name) === 0)
	{
		echo "<script>alert('please Enter Name properly!');location.replace('userlist2.php')</script>";
		return;
	}
$position = trim(mysqli_real_escape_string($dbcon,$_POST['position']));
if(preg_match("/([a-zA-Z])/", $position) === 0){
		echo "<script>alert('please Enter Position properly!');location.replace('userlist2.php')</script>";
		return;
	}
$phoneno = trim(mysqli_real_escape_string($dbcon,$_POST['phoneno']));
if(preg_match("/([0-9])/", $phoneno) === 0){
		echo "<script>alert('please Enter Phone Number properly!');location.replace('userlist2.php')</script>";
		return;
	}
$password = password_hash('12345@aMs', PASSWORD_DEFAULT);
// $offices = trim(mysqli_real_escape_string($dbcon,$_POST['org']));
// if(preg_match("/([0-9])/", $offices) === 0){
// 		echo "<script>alert('please Select Org Properly!');location.replace('userlist2.php')</script>";
// 		return;
// 	}
$role = trim(mysqli_real_escape_string($dbcon,$_POST['role']));
if(preg_match("/([a-z])/", $role) === 0){
		echo "<script>alert('Role is not Correct!');location.replace('userlist2.php')</script>";
		return;
	}
$que1="select * from assetusers where asstusername = '$phoneno'";
$result = mysqli_query($dbcon, $que1);
$count1=mysqli_num_rows($result);
if($count1>0)
{
echo "<script>alert('This Username is Already Registored Please Update it!');location.replace('userlist2.php')</script>";
}
else
{
//INSERT
$query = "insert INTO assetusers (AssetUName,position,phoneno,asstusername,pwd,status,regby,userroletype,org,date) VALUES ('$name','$position','$phoneno','$phoneno','$password','on','$ulist','$role','$offices','$date')";
$result = mysqli_query($dbcon, $query)or die(mysqli_error($dbcon));
if($result)
echo "<script>alert('Registered secssfully!');location.replace('userlist2.php')</script>";
else
echo "<script>alert('Pleas Try again!');location.replace('userlist2.php')</script>";
}
}
?>
