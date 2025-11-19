<div class="modal fade" id="regmodel">
<div class="modal-dialog modal-sm">
<div class="modal-content">
<!-- Modal Header -->
<div class="modal-header">
<h4 class="modal-title">LABRATORY List Register Here </h4>
<button type="button" class="close" data-dismiss="modal">X</button><br/>
</div>

<!-- Modal body -->
<div class="modal-body">
<?php
include '../db/dbcon.php'; 
if(isset($_POST['submit'])){
$lablist = htmlspecialchars(stripslashes(trim(mysqli_real_escape_string($dbcon,$_POST['lablistname']))));
if(empty($lablist))
{
echo "<script>alert('please Add laratory type properly!');location.replace('alllablist.php')</script>";
return;
}
 $labname = htmlspecialchars(stripslashes(trim(mysqli_real_escape_string($dbcon,$_POST['labname']))));
    if(empty($labname))
    {
    echo "<script>alert('please Add laratory type properly!');location.replace('alllablist.php')</script>";
    return;
    }  
$user=$_SESSION['kpadminserssession'];
$query1=mysqli_query($dbcon,"select * from assetusers where asstusername='$user'");
$rec1=mysqli_fetch_array($query1);
$ulist = $rec1['AssetUList'];
$date  = mysqli_real_escape_string($dbcon,date('d-m-Y'));

$que1="select * from lablist where lablistname='$lablis'";
$result = mysqli_query($dbcon, $que1);
$count1=mysqli_num_rows($result);
if($count1>0)
{
echo "<script>alert('allardy registered!');location.replace('alllablist.php')</script>";
}
else
{
//INSERT
$query = "INSERT INTO lablist (lablistname,labtypelist,regby,date) VALUES ('$lablist','$labname','$ulist','$date')";
$result = mysqli_query($dbcon, $query)or die(mysqli_error($dbcon));
// echo $result;
if( $result )
{
echo "<script>alert('Registred seccessfully!');location.replace('alllablist.php')</script>";
}
else
{

echo "<script>alert('Not Register try again!');location.replace('alllablist.php')</script>";

}
}
}
?>
<form role="form" action="<?php htmlspecialchars(stripslashes($_SERVER['PHP_SELF'])); ?>" method="post">
<div class="box-body">
<div class="form-group">
<label for="exampleInputEmail1">Labratory List</label>
<input type="text" class="form-control" id="exampleInputEmail1" placeholder=" Enter Labratory type name" name="lablistname"required="">
</div>
<div class="form-group">
<label for="exampleInputEmail1">Labratory Type</label>
<select name="labname" class="country" style="width: 100%;" id='branch' required="">
<?php
$qu = "select * FROM labtype";
$result = mysqli_query($dbcon,$qu);
echo "<option value=''>"."select lab type"."</option>";
while ($rows = mysqli_fetch_assoc(@$result)) {
echo '<option value="'.htmlspecialchars($rows["labtypelist"]).'">'.$rows["labname"].'</option>';
}
?>
</select>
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
