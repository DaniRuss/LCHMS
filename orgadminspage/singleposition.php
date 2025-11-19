<?php
session_start();
if(isset($_SESSION['kpadminserssession']))
{         
include '../db/dbcon.php';
?>
<!DOCTYPE html>
<html>
<?php include("../link2/csslink.php");?>
<body class="skin-black">
<?php include("top.php");?>
<div class="wrapper row-offcanvas row-offcanvas-left">
<?php include("side.php");?>

<aside class="right-side">                

<section class="content-header">
<h4 style="font-family: geez able;">
<?php 
$user=$_SESSION['kpadminserssession'];
$query1=mysqli_query($dbcon,"select * from assetusers where asstusername='$user'");
$rec1=mysqli_fetch_array($query1);
$offices = $rec1['org']; 

$query1=mysqli_query($dbcon,"select orglist,orgname from organizations where orglist='$offices'");
$user_data=mysqli_fetch_array($query1);
$orgname = $user_data['orgname'];
echo $orgname;
?>

<small style="color:#28254e;font-family: times new roman;">Relation ship</small>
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
<table class="table table-bordered table-striped" style="color:#28254e;font-family: times new roman;">
<thead>
<h4>
<?php
@$fid=base64_decode($_REQUEST['AssetUList']);
$prorow = mysqli_query($dbcon,"select * from positionrship  where positionlist='$fid'");
if(mysqli_num_rows ($prorow) == 0) 
{
echo "<script>alert('There is No New Recoreds Listed!');location.replace('viewrelation.php');</script>";
}
else
{
$listpro = mysqli_fetch_array($prorow,MYSQLI_ASSOC);
$positionlist = $listpro['positionlist'];


$query1=mysqli_query($dbcon,"select AssetUName,position from assetusers where AssetUList = '$positionlist'");
$rowUser=mysqli_fetch_array($query1);
$name=$rowUser['AssetUName'];
$position=$rowUser['position'];

}
?>

<center style="font-weight:bold;">

<p style="font-size: 15px;"><?php echo  $name.' ('. $position .')'; ?>&nbsp;&nbsp;
<br/><br/>

</p>
</center>


</h4>
<tr>
<th>No.</th>
<th>Name (Possition)</th>

<th style="width: 10%">Remove</th>
</tr>
</thead>
<tbody>
<?php

$query = mysqli_query($dbcon, "SELECT * FROM positionrship where positionlist='$positionlist'") or die(mysqli_error());
$c=0;
while($file = mysqli_fetch_array($query)){
$c++;

?>
<tr>
<td>
<?php echo $c;?>
</td>

<td>
<?php 

$positionlist = $file['positionlist'];
$relatedplists = $file['relatedplists'];

$query2 = mysqli_query($dbcon, "SELECT AssetUName,position FROM assetusers where AssetUList='$relatedplists'") or die(mysqli_error());
$file2 = mysqli_fetch_array($query2);
$fullname = $file2['AssetUName'];
$position = $file2['position'];
echo $fullname.' ( '.$position.' )';
?>
</td>

<td>
	<?php
echo '<a href=deleterelation.php?prlist='.urlencode(base64_encode($file['prlist'])).'> <button class="btn btn-danger">X Remove</button></a>';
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
<script type="text/javascript" language="javascript" src="../js/jqdt.js"></script>
<script src="../js/bootstrap.min.js" type="text/javascript"></script>
<script src="../js/app.js" type="text/javascript"></script>
<script src="../js/dtboot.js" type="text/javascript"></script>
<script type="text/javascript" language="javascript" >
$(document).ready(function() {
var dataTable = $('#example1').DataTable( {
"processing": true,
"serverSide": true,
"ajax":{
url :"catsearch.php", // json datasource
type: "post",  // method  , by default get
}
} );
} );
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