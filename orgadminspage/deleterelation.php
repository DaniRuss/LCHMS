<?php
include '../db/dbcon.php';
$id = base64_decode($_REQUEST['prlist']);
$query1=mysqli_query($dbcon,"delete from positionrship where prlist='$id'");
if($query1==TRUE)
{
	echo "<script>alert('The Relationship Removed Sucessfully!'); location.replace('viewrelation.php')</script>";
}
	

		
	