<?php
session_start();
if(isset($_SESSION['kpadminserssession']))
{         
include '../db/dbcon.php';
?>
<!DOCTYPE html>
<html>
<?php include("../link/csslink.php");?>
<body class="skin-black">
<?php include("top.php");?>
<div class="wrapper row-offcanvas row-offcanvas-left">
<?php include("side.php");?>
<aside class="right-side">                
<section class="content-header">
<h4 style="font-family: Geez Able;">
<?php 
$user=$_SESSION['kpadminserssession'];
$query1=mysqli_query($dbcon,"select * from assetusers where asstusername='$user'");
$rec1=mysqli_fetch_array($query1);
$adminname = $rec1['AssetUName'];
$adposition = $rec1['position']; 
$offices = $rec1['org']; 
$date  = mysqli_real_escape_string($dbcon,date('Y-m-d'));

$query1=mysqli_query($dbcon,"select orglist,orgname from organizations where orglist='$offices'");
$user_data=mysqli_fetch_array($query1);
$orgname = $user_data['orgname'];
echo $orgname;
?>
<small> Transfered List </small>
</h4>
<ol class="breadcrumb">
<li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
</ol>
</section> 
<!-- Main content -->
<section class="content">
<div class="row">
<div class="col-xs-12">
<div class="box">
<div class="box-body table-responsive">
<table id='dd' class="table table-bordered table-striped">
<thead>
<tr>
<th>Card Number</th>
<th>Name</th>
<th>Sex</th>
<th>Age</th>
<th>Lab Request</th>
<th>Lab Result</th>
<th>Date</th>
<th>Action</th>
<th>Action</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php
error_reporting(E_ALL);
$user=$_SESSION['kpadminserssession'];
$query1=mysqli_query($dbcon,"SELECT * from assetusers where asstusername='$user'");
$rec1=mysqli_fetch_array($query1);
$AssetUList = $rec1['AssetUList'];

$query = mysqli_query($dbcon, "SELECT * FROM labresult WHERE status='first' GROUP BY patientlist") or die(mysqli_error());
while($file = mysqli_fetch_array($query)){	
$patientlist = $file['patientlist'];
$transferlist = $file['transferlist'];
$querry = mysqli_query($dbcon,"select * from assetsonhand where patientlist = '$patientlist'");
$files = mysqli_fetch_array($querry);
$assetrno = $files['mnumber'];
$assetqty = $files['name'];
$gender = $files['gender'];
$age = number_format((strtotime(date('Y-m-d')) - strtotime($files['dobrith'])) / (31536000),2);
$labrequest = $file['labrequest'];
$select = mysqli_query($dbcon, "SELECT lablistname from lablist where lablist ='$labrequest'");
while($file1 =mysqli_fetch_array($select)){
 $lablistname =$file1['lablistname'];
}
$labresult = $file['labresult'];
$date = $file['date'];

?>
<tr>
<td><?php echo $assetrno; ?></td>
<td><?php echo $assetqty; ?></td>
<td><?php echo $gender; ?></td>
<td><?php echo $age; ?></td>
<td><?php echo $lablistname; ?></td>
<td><?php echo $labresult; ?></td>
<td><?php echo $date; ?></td>
<td>
<?php
echo '<a href=labdetial.php?patientlist='.urlencode(base64_encode($file['patientlist'])).'>Veiw Datial</a>';
?>

</td>
<td>
<?php
echo '<a href=sentquestion.php?patientlist='.urlencode(base64_encode($file['patientlist'])).'>Transfer</a>';
?>

</td>
<td>
<?php
echo '<a href=sent.php?transferlist='.base64_encode($file['transferlist']).'>Order Sheet</a>';
?>
</td>
</tr>
<?php

}
?>
</tbody>
</table>
</div><!-- /.box-body -->
</div><!-- /.box -->
</div>
</div>
</section><!-- /.content -->
</aside><!-- /.right-side -->
</div><!-- ./wrapper -->
<script src="../js/google.js" type="text/javascript"></script>
<script type="text/javascript" language="javascript" src="../js/jquery.dataTables.js"></script>
<script src="../js/bootstrap.min.js" type="text/javascript"></script>
<script src="../js/app.js" type="text/javascript"></script>
<script type="text/javascript">
$(function() {
$("#dd").dataTable();
$('#cc').dataTable({
"bPaginate": true,
"bLengthChange": false,
"bFilter": false,
"bSort": true,
"bInfo": true,
"bAutoWidth": false
});
});
</script>
</body>
</html>
<?php
}
else
{
header("location:../index.php");
}
?> 