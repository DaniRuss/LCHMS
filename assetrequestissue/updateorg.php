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
<small> Branch List</small>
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
include '../db/dbcon.php';
$user=$_SESSION['kpadminserssession'];
$query1=mysqli_query($dbcon,"select * from assetusers where asstusername='$user'");
$rec1=mysqli_fetch_array($query1);
$ulist = htmlspecialchars(stripslashes(trim(mysqli_real_escape_string($dbcon,$rec1['AssetUList']))));

$date  = date('d-m-Y');

if(ISSET($_POST['update']))
{
$orglist = htmlspecialchars(stripslashes(trim(mysqli_real_escape_string($dbcon,$_POST['labtypelist']))));
if(empty($orglist))
{
echo "<script>alert('wrong input!');location.replace('lablist.php')</script>";
return;
}
$orgname = htmlspecialchars(stripslashes(trim(mysqli_real_escape_string($dbcon,$_POST['labname']))));
if(empty($orgname))
{
echo "<script>alert('please Add organization properly!');location.replace('lablist.php')</script>";
return;
}
$result = mysqli_query($dbcon, "UPDATE labtype SET labname = '$orgname',regby = '$ulist', date = '$date' WHERE labtypelist = '$orglist'");
if($result)
echo "<script>alert('Update secessfull!');location.replace('lablist.php')</script>";
else
echo "<script>alert(' not Updated. Please try again!');location.replace('lablist.php')</script>";
//mysqli_close($dbcon);
}
?>

<form method="POST" action="<?php htmlspecialchars($_SERVER['PHP_SELF']); ?>">
<div class="modal-header">
<h4 class="modal-title"style="font-weight: bold;">
update branch
<?php 
@$orglist=base64_decode($_REQUEST['labtypelist']);                     
$queryorg=mysqli_query($dbcon,"select labtypelist,labname from labtype where labtypelist='$orglist'");
$recorg=mysqli_fetch_array($queryorg);
$orgname = $recorg['labname'];
echo "(".$orgname;
?>
)
</h4>
</div>
<div class="modal-body">
<div class="col-md-2"></div>
<div class="col-md-8">

<div class="form-group">
<br/><br/>
<label> Labratory Type</label>
<input type="hidden" name="labtypelist" value="<?php echo htmlspecialchars($orglist); ?>" class="form-control" required="required" />
<input type="text" name="labname" value="<?php echo htmlspecialchars($orgname); ?>" class="form-control" required="required"
style="width: 70%;"minlength="6"/>
</div>
</div>
</div>
<div style="clear:both;"></div>
<div class="modal-footer"style="width: 70%">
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
<script src="../serachfile/select.js"></script>
<script type="text/javascript">
$(".country").select2( {
	placeholder: "Select Branch",
	allowClear: true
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