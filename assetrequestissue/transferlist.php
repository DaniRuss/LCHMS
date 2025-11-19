<?php
session_start();
if (isset($_SESSION['kpadminserssession'])) {
include '../db/dbcon.php';
?>
<!DOCTYPE html>
<html>
<?php include("../link/csslink.php"); ?>
<body class="skin-black">
<?php include("top.php"); ?>
<div class="wrapper row-offcanvas row-offcanvas-left">
<?php include("side.php"); ?>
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
<small> List of Questions </small>
</h4>
<ol class="breadcrumb">
<li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
</ol>
</section>
<!-- Main content -->
<section class="content">
</style>
<div class="row">
<div class="col-xs-12">
<div class="box">
<div class="box-body table-responsive"style="width: 100%; overflow-x: auto;">
<table id='dd' class="table table-bordered table-striped"style="width: 100%; border-collapse: collapse;">
<thead>
<tr>
<th style="width: 13%">Card Number</th>
<th style="width: 20%"> Name</th>
<th style="width: 20%">Gender</th>
<th style="width: 20%">Blood Pressure</th>
<th style="width: 20%">Pulse Rate</th>
<th style="width: 20%">Breathing Rate</th>
<th style="width: 20%">Body Temprature</th>
<th style="width: 20%">Oxygen Saturation</th>
<th style="width: 20%">Fast Blood Sugger</th>
<th style="width: 20%">Random Blood Sugger</th>
<th style="width: 20%">Height</th>
<th style="width: 20%">Weight</th>
<th style="width: 20%">Clc</th>
<th style="width: 20%">Age</th>
<th style="width: 10%">Date</th>
</tr>
</thead>
<tbody>
<?php
$user=$_SESSION['kpadminserssession'];
$query1=mysqli_query($dbcon,"select * from assetusers where asstusername='$user'");
$rec1=mysqli_fetch_array($query1);
$AssetUList = $rec1['AssetUList'];
$queryr = mysqli_query($dbcon, "select * FROM ptransferlist where status='first' and recivedby ='$AssetUList'");
while ($filer = mysqli_fetch_array($queryr)) {
$mnumber = $filer['mnumber'];
$name = $filer['name'];
$gender = $filer['gender'];
$blp = $filer['blp'];
$plr = $filer['plr'];
$brr = $filer['brr'];
$bdt = $filer['bdt'];
$oxs = $filer['oxs'];
$fbs = $filer['fbs'];
$rbs = $filer['rbs'];
$height = $filer['height'];
$weight = $filer['weight'];
$clc = $filer['clc'];
$age =number_format((strtotime(date('Y-m-d')) - strtotime($filer['dobrith'])) / (31536000),2);
$date = $filer['date'];
?>
<tr>
<td><?php echo $mnumber; ?></td>
<td><?php echo $name; ?></td>
<td><?php echo $gender; ?></td>
<td><?php echo $blp; ?></td>
<td><?php echo $blp; ?></td>
<td><?php echo $brr; ?></td>
<td><?php echo $bdt; ?></td>
<td><?php echo $oxs; ?></td>
<td><?php echo $fbs; ?></td>
<td><?php echo $rbs; ?></td>
<td><?php echo $height; ?></td>
<td><?php echo $weight; ?></td>
<td><?php echo $clc; ?></td>
<td><?php echo $age; ?></td>
<td><?php echo $date; ?></td>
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
<script src="../js/google.js" type="text/javascript"> </script>
<script type="text/javascript" language="javascript" src="../js/jquery.dataTables.js"> </script>
<script src="../js/bootstrap.min.js" type="text/javascript"> </script>
<script src="../js/app.js" type="text/javascript"> </script>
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
} else {
header("location:../index.php");
}
?> 