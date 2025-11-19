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
<small> New Patient </small>
</h4>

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
	<th style="width: 13%">Medical Number</th>
	<th style="width: 13%">Name</th>
	<th style="width: 13%">Gender</th>
	<th style="width: 13%">Age</th>
	<th>Reason</th>
	<th style="width: 10%">Date</th>
	<th style="width:13%;">Action</th>
</tr>
</thead>
<tbody>
<?php
$user=$_SESSION['kpadminserssession'];
$query1=mysqli_query($dbcon,"select * from assetusers where asstusername='$user'");
$rec1=mysqli_fetch_array($query1);
$AssetUList = $rec1['AssetUList'];

$queryr = mysqli_query($dbcon, "select * FROM assetrequestprocess where requestby ='$AssetUList' and status = 'first'");
while ($filer = mysqli_fetch_array($queryr)) {
$rno = $filer['rno'];

$appby = $filer['approvedby'];
$query2=mysqli_query($dbcon,"select AssetUName from assetusers where AssetUList='$appby'");
$rec2=mysqli_fetch_array($query2);
$name = $rec2['AssetUName'];

$reason = $filer['reason'];
$date = $filer['date'];



?>
<tr>
<td><?php echo $rno; ?></td>
<td><?php echo $name; ?></td>
<td><?php echo $reason; ?></td>
<td><?php echo $date; ?></td>


<td>
<?php
echo '<a href=outsingle.php?assetrno='.base64_encode($filer['rno']).'>View List</a>';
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