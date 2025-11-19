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

<h4 style="font-family: Geez Able;">
<?php 
$user=$_SESSION['kpadminserssession'];
$query1=mysqli_query($dbcon,"select * from assetusers where asstusername='$user'");
$rec1=mysqli_fetch_array($query1);
$ulist = trim(mysqli_real_escape_string($dbcon,$rec1['AssetUList']));

$orgid=$rec1['org']; 
$query1=mysqli_query($dbcon,"select orglist,orgname from organizations where orglist='$orgid'");
$user_data=mysqli_fetch_array($query1);
$orgname = trim(mysqli_real_escape_string($dbcon,$user_data['orgname']));
echo $orgname;
?>
<small> Create Relation ship</small>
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
<?php

$date  = mysqli_real_escape_string($dbcon,date('Y-m-d'));

if(isset($_POST['submit'])){
$positionlist = trim(mysqli_real_escape_string($dbcon,$_POST['list']));
for($i = 0; $i < count($_POST['relatedplists']); $i++){
$relatedplists = trim(mysqli_real_escape_string($dbcon,$_POST['relatedplists'][$i]));

$que1="select * from positionrship where positionlist = '$positionlist' and relatedplists = '$relatedplists' and officeid = '$orgid'";
$result = mysqli_query($dbcon, $que1);
$count1=mysqli_num_rows($result);
if($count1>0)
{
echo "<script>alert(' allardy created!');location.replace('userrelation.php')</script>";
}
else
{
$query = "INSERT INTO positionrship (positionlist,relatedplists,officeid,regby,date)
VALUES ('$positionlist','$relatedplists','$orgid','$ulist','$date')";
$result = mysqli_query($dbcon, $query) or die(mysqli_error($dbcon));
}
}
if($result == true)
echo "<script>alert('seccessfully created!');location.replace('userrelation.php')</script>";
else
echo "<script>alert('Please try again!');location.replace('userrelation.php');</script>";
}

?>


<form method="POST" action="<?php htmlspecialchars($_SERVER['PHP_SELF']); ?>" style="width: 80%;">
<div class="modal-header">
<h3 class="modal-title">Create relation</h3>
</div>
<div class="modal-body">
<div class="col-md-2"></div>
<div class="col-md-8">
<div class="form-group">
<label> Sender Name&nbsp;፡ &nbsp;
<?php 
@$list=base64_decode($_REQUEST['AssetUList']); 
$query1=mysqli_query($dbcon,"select * from assetusers  where AssetUList = '$list'");
$rowUser=mysqli_fetch_array($query1);
$name = htmlspecialchars(trim($rowUser['AssetUName']));
$po = htmlspecialchars(trim($rowUser['position']));
$pno = htmlspecialchars(trim($rowUser['phoneno']));
echo $name." (".$po.") Phone ፡ ".$pno;
?>
</label>
<br/><br/>
<input type="hidden" name="list" value="<?php echo $list; ?>" class="form-control" required="required"/>
<label for="exampleInputEmail1">&nbsp;&nbsp; Select Reciver</label><br/> 
<style> select {width: 62%;} </style>

<select name="relatedplists[]" id="field2" multiple multiselect-search="true" multiselect-select-all="true" multiselect-max-items="50" onchange="console.log(this.selectedOptions)" required="">
<?php      
$user=$_SESSION['kpadminserssession'];
$query1=mysqli_query($dbcon,"select * from assetusers where asstusername='$user'");
$rec1=mysqli_fetch_array($query1);
$offices = htmlspecialchars(trim($rec1['org']));
$qu = "SELECT * FROM assetusers where org='$offices' and userroletype != 'syadmin' and userroletype != 'orgadmins' and AssetUList !='$list'";
$result = mysqli_query($dbcon,$qu);
while ($rows = mysqli_fetch_assoc(@$result))
{
echo '<option value="'.htmlspecialchars(trim($rows["AssetUList"])).'">'.$rows["AssetUName"].'  ( '.$rows["position"].' ) '.'</option>';
}
?>
</select>
</div>





</div>
</div>
<div style="clear:both;"></div>
<div class="modal-footer">
<button name="submit" class="btn btn-primary"><span class="glyphicon glyphicon-plus"></span> Click Here</button>
</div>

</form>



</div><!-- /.box-body -->
</div><!-- /.box -->

</div>
</section><!-- /.content -->
</aside><!-- /.right-side -->
</div><!-- ./wrapper -->
<script src="../js/google.js" type="text/javascript"></script>
<script type="text/javascript" language="javascript" src="../js/jqdt.js"></script>
<script src="../js/bootstrap.min.js" type="text/javascript"></script>
<script src="../js/app.js" type="text/javascript"></script>
<script src="../js/dtboot.js" type="text/javascript"></script>
<script src="../js/multiselectdn.js" type="text/javascript"></script>
<script type="text/javascript">
$(function() {
$("#pp").dataTable();
$('#pp1').dataTable({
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