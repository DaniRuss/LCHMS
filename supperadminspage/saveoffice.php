<div class="modal fade" id="regmodel">
<div class="modal-dialog modal-sm">
<div class="modal-content">
<!-- Modal Header -->
<div class="modal-header">
<h4 class="modal-title">Branch register Here </h4>
<button type="button" class="close" data-dismiss="modal">X</button><br/>
</div>

<!-- Modal body -->
<div class="modal-body">
<?php
include '../db/dbcon.php'; 
if(isset($_POST['submit'])){
$officename = htmlspecialchars(stripslashes(trim(mysqli_real_escape_string($dbcon,$_POST['officename']))));
if(empty($officename))
{
echo "<script>alert('please Add organization properly!');location.replace('organizationslist.php')</script>";
return;
}
$orgcode = htmlspecialchars(stripslashes(trim(mysqli_real_escape_string($dbcon,$_POST['orgcode']))));
if(empty($orgcode))
{
echo "<script>alert('please add organization code properly!');location.replace('organizationslist.php')</script>";
return;
}
$user=$_SESSION['kpadminserssession'];
$query1=mysqli_query($dbcon,"select * from assetusers where asstusername='$user'");
$rec1=mysqli_fetch_array($query1);
$ulist = $rec1['AssetUList'];
$date  = mysqli_real_escape_string($dbcon,date('d-m-Y'));

$que1="select * from organizations where orgcode='$orgcode'";
$result = mysqli_query($dbcon, $que1);
$count1=mysqli_num_rows($result);
if($count1>0)
{
echo "<script>alert('ከዚህ በፊት ወደ ዳታ ቤዝ ገብቶል እበክዎ ያስተካክሉ!');location.replace('organizationslist.php')</script>";
}
else
{
//INSERT
$query = "INSERT INTO organizations (orgname,orgcode,registredby,date) VALUES ('$officename','$orgcode','$ulist','$date')";
$result = mysqli_query($dbcon, $query)or die(mysqli_error($dbcon));
// echo $result;
if( $result )
{
echo "<script>alert('Registred seccessfully!');location.replace('organizationslist.php')</script>";
}
else
{

echo "<script>alert('Not Register try again!');location.replace('organizationslist.php')</script>";

}
}
}
?>
<form role="form" action="<?php htmlspecialchars(stripslashes($_SERVER['PHP_SELF'])); ?>" method="post">
<div class="box-body">
<div class="form-group">
<label for="exampleInputEmail1">Branch name</label>
<input type="text" class="form-control" id="exampleInputEmail1" placeholder=" Enter branch name" name="officename"required="" minlength="6">
</div>

<div class="form-group">
<label for="exampleInputEmail1">Branch Code</label>
<input type="text" class="form-control" id="exampleInputEmail1" placeholder="Enter branch code" name="orgcode"required="" minlength="2">
</div>

</div><!-- /.box-body -->
<center>
<div style="clear:both;"></div>
<div class="modal-footer">
<button name="submit" class="btn btn-primary"><span class="glyphicon glyphicon-plus"></span> Click Here</button>
<button class="btn btn-danger" type="button" data-dismiss="modal"><span class="glyphicon glyphicon-remove"></span> cancel</button>
</div>
</center>                  
</form>
</div>

<!-- Modal footer -->

</div>
</div>
</div>
