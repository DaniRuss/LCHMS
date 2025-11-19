<?php
error_reporting(E_ALL);
include '../db/dbcon.php'; 
session_start();
$user=$_SESSION['kpadminserssession'];
$query1=mysqli_query($dbcon,"select * from assetusers where asstusername='$user'");
$rec1=mysqli_fetch_array($query1);
$ulist= stripslashes(trim(mysqli_real_escape_string($dbcon,$rec1['AssetUList'])));
$offices = $rec1['org']; 
$date  = mysqli_real_escape_string($dbcon,date('Y-m-d'));

if(isset($_POST['submit'])){
$name = trim(mysqli_real_escape_string($dbcon,$_POST['name']));
if(empty($name))
{
echo "<script>alert('please Enter Name properly!');location.replace('userlist2.php')</script>";
return;
}
if (strlen($name) < 6)
{
echo "<script>alert('Name must contain at lest 6 characters ');location.replace('userlist2.php')</script>";
return;
}
$position = trim(mysqli_real_escape_string($dbcon,$_POST['position']));
if(empty($position))
{
		echo "<script>alert('please Enter Position properly!');location.replace('userlist2.php')</script>";
		return;
}
if (strlen($position) < 3)
{
echo "<script>alert('Position must contain at lest 3 characters ');location.replace('userlist2.php')</script>";
return;
}
$phoneno = trim(mysqli_real_escape_string($dbcon,$_POST['phoneno']));
if(preg_match("/([0-9])/", $phoneno) === 0){
		echo "<script>alert('please Enter Phone Number properly!');location.replace('userlist2.php')</script>";
		return;
	}
$password = password_hash('12345@aMs', PASSWORD_DEFAULT);
$role = trim(mysqli_real_escape_string($dbcon,$_POST['role']));
if(preg_match("/([a-z])/", $role) === 0)
{
		echo "<script>alert('please Enter Role properly!');location.replace('userlist2.php')</script>";
		return;
}
$que1="select * from assetusers where phoneno = '$phoneno'";
$result = mysqli_query($dbcon, $que1);
$count1=mysqli_num_rows($result);
if($count1>0)
{
echo "<script>alert('This Phone number Already Registored Please Change it!');location.replace('userlist2.php')</script>";
}
else
{
//INSERT
$query = "INSERT INTO assetusers (AssetUName,position,phoneno,asstusername,pwd,status,regby,userroletype,org,date) VALUES ('$name','$position','$phoneno','$phoneno','$password','on','$ulist','$role','$offices','$date')";
$result = mysqli_query($dbcon, $query)or die(mysqli_error($dbcon));
if($result)
echo "<script>alert('Seccessfully Registered!');location.replace('userlist2.php')</script>";
else
echo "<script>alert('Please try again!');location.replace('userlist2.php')</script>";
}
}
?>
