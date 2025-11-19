<div class="modal fade" id="regpro">
<div class="modal-dialog modal-sm">
<div class="modal-content">
<!-- Modal Header -->
<div class="modal-header">
<h4 class="modal-title">User Registeration</h4>
<button type="button" class="close" data-dismiss="modal">X</button><br/>
</div>
<!-- Modal body -->
<div class="modal-body">

<form role="form" action="usersave.php" method="post">
<div class="box-body">

<div class="form-group">
<label for="exampleInputEmail1">Full Name</label>
<input type="text" class="form-control" pattern="[a-zA-Z ]+" placeholder="eg :- Abebe Tesfye Hagos" name="name"required=""title="Enter The name corrctly" minlength="6">
</div>

<div class="form-group">
<label for="exampleInputEmail1">Possition</label>
<input type="text" class="form-control" placeholder="eg :- Asset Adminstrator Expert" pattern="[a-zA-Z ]+" title="Enter The position corrctly" name="position"required=""minlength="6">
</div>

<div class="form-group">
<label for="exampleInputEmail1">Phone Number</label>
<input type="text" class="form-control" pattern="\d{10}" title="only 10 digits are required." placeholder="eg :- 0912........" name="phoneno"required=""maxlength="10" maxlength="10">
</div>


<!-- <div class="form-group">
<label>Branch</label><br/>
<select name="org"class="country"style="width: 100%;"required="">
<?php 
$qu = "select * FROM organizations";
$result = mysqli_query($dbcon,$qu);
echo "<option value=''>"."Select"."</option>";
while ($rows = mysqli_fetch_assoc(@$result))
{
echo '<option value="'.$rows["orglist"].'">'.$rows["orgname"].' ('.$rows["orgcode"].')'.'</option>';
}
?>
</select>
</div> -->

<div class="form-group">
<label>User Role</label><br/>
<select name="role" class="form-control" style="width: 100%;"required="">
<?php 
echo "<option value=''>"."select role"."</option>";
echo '<option value="orgadmins">System admin </option>';
echo '<option value="reportvewier">Report Vewier </option>';
?>
</select>
</div>

</div><!-- /.box-body -->
<center>
<div style="clear:both;"></div>
<div class="modal-footer">
<button name="submit" class="btn btn-primary"><span class="glyphicon glyphicon-plus"></span> Save</button>
<button class="btn btn-danger" type="button" data-dismiss="modal"><span class="glyphicon glyphicon-remove"></span> Cancel</button>
</div>
</center>                  
</form>
</div>

<!-- Modal footer -->



</div>
</div>
</div>
