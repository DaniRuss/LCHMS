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

<small> User List</small>
</h4>

</section> 
<!-- Main content -->
<section class="content">

<div class="row">
<div class="col-xs-12">
<div class="box">
<?php
include '../db/dbcon.php';
$user=$_SESSION['kpadminserssession'];
$query1=mysqli_query($dbcon,"select * from assetusers where asstusername='$user'");
$rec1=mysqli_fetch_array($query1);
$ulist= htmlspecialchars(trim(mysqli_real_escape_string($dbcon,$rec1['AssetUList'])));
$date  = htmlspecialchars(trim(mysqli_real_escape_string($dbcon,date('d-m-Y'))));
if(ISSET($_POST['update']))
{	
$list2 = htmlspecialchars(trim(mysqli_real_escape_string($dbcon,$_POST['list'])));	
$pno = htmlspecialchars(trim(mysqli_real_escape_string($dbcon,$_POST['pno'])));
$pwd = password_hash('12345@aMs', PASSWORD_DEFAULT);	
$reason = $_POST['reason'];	
if(empty($reason))
{
echo "<script>alert('please add Reason properly!');location.replace('userlist2.php')</script>";
return;
}
if (strlen($reason) < 10)
{
echo "<script>alert('Input is too short, minimum is 10 characters ');location.replace('userlist2.php')</script>";
return;
}
$result = mysqli_query($dbcon, "UPDATE assetusers SET asstusername='$pno',pwd='$pwd',status = 'on',regby = '$ulist', reason= '$reason', date = '$date' WHERE AssetUList = '$list2'");
if($result)
echo "<script>alert('Reseted secessfully!');location.replace('userlist2.php')</script>";
else
echo "<script>alert(' Not Reseted. Please try again!');location.replace('userlist2.php')</script>";

}
?>

<form method="POST" action="<?php htmlspecialchars($_SERVER['PHP_SELF']); ?>">
<div class="modal-header">
<h4 class="modal-title"style="font-weight: bold;">

<?php 
@$list=base64_decode($_REQUEST['AssetUList']); 
$query1=mysqli_query($dbcon,"select * from assetusers  where AssetUList = '$list'");
$rowUser=mysqli_fetch_array($query1);
$name = htmlspecialchars($rowUser['AssetUName']);
$po = htmlspecialchars($rowUser['position']);
$pno = htmlspecialchars($rowUser['phoneno']);
$reson = htmlspecialchars($rowUser['reason']);
$orgname = htmlspecialchars($rowUser['org']);
$queryorg=mysqli_query($dbcon,"select orgname from organizations where orglist='$orgname'");
$recorg=mysqli_fetch_array($queryorg);
$nameorg = htmlspecialchars($recorg['orgname']);
echo " Name ፡ ". $name." (".$po.") Reset Default  User Name <br/>".$nameorg;
?>

</h4>
</div>
<div class="modal-body">
<div class="col-md-2"></div>
<div class="col-md-8">
<div class="form-group">
<label> Reason</label>
<input type="hidden" name="list" value="<?php echo htmlspecialchars($list); ?>" class="form-control" required="required"/>
<input type="hidden" name="pno" value="<?php echo htmlspecialchars($pno); ?>" class="form-control" required="required"/>
<textarea name="reason" class="form-control" required=""><?php echo htmlspecialchars($reson); ?></textarea>
</div>

</div>
</div>
<div style="clear:both;"></div>
<div class="modal-footer">
<button name="update" class="btn btn-warning"><span class="glyphicon glyphicon-edit"></span> Click Here</button>
</div>
</form>

</div><!-- /.box-body -->
</div><!-- /.box -->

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