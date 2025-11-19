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
$list2 = mysqli_real_escape_string($dbcon,$_POST['list']);	
$name = trim(mysqli_real_escape_string($dbcon,$_POST['name']));
	if(preg_match("/([a-zA-Z])/", $name) === 0){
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
// $org = mysqli_real_escape_string($dbcon,$_POST['org']);
// if(preg_match("/([0-9])/", $org) === 0){
// 		echo "<script>alert('please Select Org Properly!');location.replace('userlist2.php')</script>";
// 		return;
// 	}
$role = mysqli_real_escape_string($dbcon,$_POST['role']);
if(preg_match("/([a-z])/", $role) === 0){
		echo "<script>alert('Role is not Correct!');location.replace('userlist2.php')</script>";
		return;
	}

$que1="select * from assetusers where phoneno='$phoneno'";
$result = mysqli_query($dbcon, $que1);
$count1=mysqli_num_rows($result);
if($count1>0)
{
echo "<script>alert('This Phone Number is $phoneno alardy registered !');location.replace('userlist2.php')</script>";
}
else
{
	$result = mysqli_query($dbcon, "UPDATE assetusers SET AssetUName = '$name',position = '$position',phoneno = '$phoneno',
	regby = '$ulist', userroletype= '$role',org= '$org', date = '$date' WHERE AssetUList = '$list2'")or die(mysqli_error());
if($result)
echo "<script>alert('Update secessfull!');location.replace('userlist2.php')</script>";
else
echo "<script>alert(' not Updated. Please try again!');location.replace('userlist2.php')</script>";
}
}
?>

<form method="POST" action="<?php htmlspecialchars($_SERVER['PHP_SELF']); ?>">
<div class="modal-header">
<h4 class="modal-title"style="font-weight: bold;">
user update
<?php 
@$list=base64_decode($_REQUEST['AssetUList']); 
$query1=mysqli_query($dbcon,"select * from assetusers  where AssetUList = '$list'");
$rowUser=mysqli_fetch_array($query1);
$name = htmlspecialchars($rowUser['AssetUName']);
$po = htmlspecialchars($rowUser['position']);
$pno = htmlspecialchars($rowUser['phoneno']);
// $orgname = htmlspecialchars($rowUser['org']);
// $queryorg=mysqli_query($dbcon,"select orgname from organizations where orglist='$orgname'");
// $recorg=mysqli_fetch_array($queryorg);
// $nameorg = htmlspecialchars($recorg['orgname']);
// echo "(".$nameorg;
?>

</h4>
</div>
<div class="modal-body">
<div class="col-md-2"></div>
<div class="col-md-8">
<div class="form-group">


<br/><br/>
<label> Full Name</label>
<input type="hidden" name="list" value="<?php echo htmlspecialchars($list); ?>" class="form-control" required="required"/>
<input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" class="form-control" required="required"style="width: 70%;"pattern="[a-zA-Z ]+"/>
</div>

<div class="form-group">
<label>Possition</label>
<input type="text" name="position" value="<?php echo htmlspecialchars($po); ?>" class="form-control" required="required"style="width: 70%;"pattern="[a-zA-Z ]+"/>
</div>

<div class="form-group">
<label>Phone Number</label>
<input type="text" pattern="*\d{10}" name="phoneno" value="<?php echo htmlspecialchars($pno); ?>" class="form-control" required="required"style="width: 70%;" maxlength="10" maxlength="10">
</div>

<!-- <div class="form-group"> -->
<!-- <label>User Branch</label><br/>
<select id='assettype' name="org"class="country"style="width: 70%;" required=""> -->
<?php 
// $qu = "select * FROM organizations";
// $result = mysqli_query($dbcon,$qu);
// echo "<option value=''>"."Select"."</option>";
// while ($rows = mysqli_fetch_assoc(@$result))
// {
// echo '<option value="'.htmlspecialchars($rows["orglist"]).'">'.$rows["orgname"].' ('.$rows["orgcode"].')'.'</option>';
// }
?>
<!-- </select>
</div> -->

<div class="form-group">
<label>User Role</label><br/>
<select name="role" class="form-control" style="width: 70%;"required="">
<?php 
echo "<option value=''>"."select role"."</option>";
echo '<option value="orgadmins">system admin </option>';
// echo '<option value="reportvewier">Report Vewier</option>';
?>
</select>
</div>

</div>
</div>
<div style="clear:both;"></div>
<div class="modal-footer"style="width: 70%">
<button name="update" class="btn btn-warning"><span class="glyphicon glyphicon-edit"></span> Save</button>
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
	placeholder: "Select user name",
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