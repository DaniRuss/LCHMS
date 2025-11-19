<div class="modal fade" id="regmodel">
<div class="modal-dialog modal-sm">
<div class="modal-content">
<!-- Modal Header -->
<div class="modal-header">
<h4 class="modal-title">Patient Appointment Registeration Form </h4>
<button type="button" class="close" data-dismiss="modal">X</button><br/>
</div>

<!-- Modal body -->
<div class="modal-body">
<?php
include '../db/dbcon.php'; 
if(isset($_POST['submit'])){
$patientlist = htmlspecialchars(stripslashes(trim(mysqli_real_escape_string($dbcon,$_POST['patientlist']))));
 $appintmentdate = htmlspecialchars(stripslashes(trim(mysqli_real_escape_string($dbcon,$_POST['appintmentdate']))));
 $appintmenttime = htmlspecialchars(stripslashes(trim(mysqli_real_escape_string($dbcon,$_POST['appointmenttime']))));
$user=$_SESSION['kpadminserssession'];
$query1=mysqli_query($dbcon,"select * from assetusers where asstusername='$user'");
$rec1=mysqli_fetch_array($query1);
$ulist = $rec1['AssetUList'];
$date  = mysqli_real_escape_string($dbcon,date('d-m-Y'));
//INSERT
$query = "INSERT INTO appointment(patientlist,appontdate,apponttime,status,regby,date) VALUES ('$patientlist','$appintmentdate',' $appintmenttime','panding','$ulist','$date')";
$result = mysqli_query($dbcon, $query)or die(mysqli_error($dbcon));
// echo $result;
if( $result )
{
echo "<script>alert('Registred seccessfully!');location.replace('appointlist.php')</script>";
}
else
{

echo "<script>alert('Not Register try again!');location.replace('appointlist.php')</script>";

}
}

?>
<form role="form" action="<?php htmlspecialchars(stripslashes($_SERVER['PHP_SELF'])); ?>" method="post">
<div class="box-body">

<div class="form-group">
<label for="exampleInputEmail1">Patient List</label>
<select name="patientlist" class="country" style="width: 100%;" id='branch' required="">
<?php
$qu = "select * FROM assetsonhand";
$result = mysqli_query($dbcon,$qu);
echo "<option value=''>"."select  Patient Name"."</option>";
while ($rows = mysqli_fetch_assoc(@$result)) {
echo '<option value="'.htmlspecialchars($rows["patientlist"]).'">'.$rows["name"].'</option>';
}
?>
</select>
</div>
<div class="form-group">
    <label for="exampleInputEmail1">Appointment Date</label>
    <input type="date" class="form-control" id="exampleInputEmail1" name="appintmentdate" min="<?php echo date('Y-m-d'); ?>" required="">
</div>

<div class="form-group">
    <label for="exampleInputTime">Appointment Time</label>
    <select class="form-control" name="appointmenttime" required="">
        <option value="">Select Time</option>
        <?php
        $start_time = strtotime("9:00 AM"); // Start time
        $end_time = strtotime("8:00 PM"); // End time

        // Loop through each hour and generate options
        for ($i = $start_time; $i <= $end_time; $i += 60 * 15) { // Increment by 15 minutes
            $time_format = date("h:i A", $i); // Format time with AM/PM
            $time_value = date("h:i A", $i); // Format time with AM/PM for value
            echo "<option value='" . $time_value . "'>" . $time_format . "</option>"; // Output option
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
