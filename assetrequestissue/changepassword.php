<div class="modal fade" id="pass">
<div class="modal-dialog modal-sm">
<div class="modal-content">
<!-- Modal Header -->
<div class="modal-header">
<h4 class="modal-title">Change Password</h4>
<button type="button" class="close" data-dismiss="modal">X</button><br/>
</div>
<!-- Modal body -->
<div class="modal-body">
<?php
error_reporting(E_ALL);
include '../db/dbcon.php'; 
$user=$_SESSION['kpadminserssession'];
$query1=mysqli_query($dbcon,"select * from assetusers where asstusername='$user'");
$user_data=mysqli_fetch_array($query1);
$userlist = $user_data['AssetUList'];
$user_pass = $user_data['pwd'];
//$oldpass=password_verify($old_password, $user_pass)
$date  = date('Y-m-d');

if(isset($_POST['update']))
{
$old_password = mysqli_real_escape_string($dbcon, $_POST['password']);

$new_password = mysqli_real_escape_string($dbcon, $_POST['pass']);
$uppercase = preg_match('@[A-Z]@', $new_password);
$lowercase = preg_match('@[a-z]@', $new_password);
$number    = preg_match('@[0-9]@', $new_password);
$specialChars = preg_match('@[^\w]@', $new_password);

if(!$uppercase || !$lowercase || !$number || !$specialChars || strlen($new_password) < 8) {
echo " <script> alert('Password should be at least 8 characters in length and should include at least one upper case letter, one number, and one special character.!');location.replace('home.php'); </script>";
  
    return;
}else{
$new_password = password_hash($new_password, PASSWORD_DEFAULT);
if(password_verify($old_password, $user_pass))
	
{
mysqli_query($dbcon,"update assetusers set pwd='$new_password',date='$date' where AssetUList = $userlist;");
echo " <script> alert('Password Changed Sucessfully!') </script>";
}
else
{
echo " <script> alert('Old Password is Not Correct!') </script>";
}
}
}
?>
<form role="form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
<div class="box-body">

<div class="form-group">
<label for="exampleInputEmail1">Old Password</label>
<input type="password" name="password"placeholder="Old Password"class="form-control" minlength="8">
</div>

<div class="form-group">
<label for="exampleInputEmail1">New Password</label>
<input type="password" name="pass"minlength="8"required=""placeholder="Enter New Password"class="form-control">
</div>

<div class="form-group">
<label for="exampleInputEmail1">Coniferim New Password</label>
<input type="password" name="cpass"minlength="8"required=""placeholder="Confirm New Password"class="form-control">
</div>

</div><!-- /.box-body -->
<center>
<div style="clear:both;"></div>
<div class="modal-footer">
<button name="update" class="btn btn-primary"> <span class="glyphicon glyphicon-edit"></span> Click Here</button>
<button class="btn btn-danger" type="button" data-dismiss="modal"><span class="glyphicon glyphicon-remove"></span> Close</button>
</div>
</center>                  
</form>
</div>

<!-- Modal footer -->



</div>
</div>
</div>
