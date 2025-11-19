<?php
session_start();
if(isset($_SESSION['kpadminserssession']))
{
    include("../db/dbcon.php");
?>
<!DOCTYPE html>
<html>
<?php include("../link/csslink.php");?>
<body class="skin-black">
<?php include("top.php");?>
<div class="wrapper row-offcanvas row-offcanvas-left">
<?php include("side.php");?>
<aside class="right-side">                

<!-- Main content -->
<section class="content">

<div class="row">
<div class="col-xs-12">

<div class="box">

<div class="box-body table-responsive">

<div class="modal-header">
<h4 class="modal-title"> Drug Request</h4>
<button type="button" class="close" data-dismiss="modal">X</button><br/>
</div>
<!-- Modal body -->
<div class="modal-body">
<?php

function sel($dbcon)
{ 
    // Function to generate options for drug selection dropdown
    $output = '';
    if(isset($_SESSION['kpadminserssession'])) {
        $user=$_SESSION['kpadminserssession'];
        $query1=mysqli_query($dbcon,"select * from assetusers where asstusername='$user'");
        $rec1=mysqli_fetch_array($query1);
        $auser = $rec1['AssetUList'];
        $adminname = $rec1['AssetUName'];
        $adposition = $rec1['position']; 
        $offices = $rec1['org']; 

        $qu = "SELECT s.*, d.drugname, s.qty, s.description
        FROM stock s
        JOIN drugname d ON s.drugnameid = d.drugnameid";
 
 $result = mysqli_query($dbcon, $qu);
 echo "<option value=''>" . "Select Drug Name" . "</option>";
 
 while ($rows = mysqli_fetch_assoc($result)) {
     echo '<option value="' . htmlspecialchars($rows["stockid"]) . '">' . $rows["drugname"] . ' - ' . $rows["qty"] . ' - ' . $rows["description"] . '</option>';
    }
    return $output;
}
}
?>
<script src="../js/jquery3.5.1.js"></script>
<script type="text/javascript">
$(document).ready(function(){
    //group add limit
    var maxGroup = 30;
    //add more fields group
    $(".addMore").click(function(){
        if($('body').find('.fieldGroup').length < maxGroup){
            var fieldHTML = '<div class="form-group fieldGroup">'+$(".fieldGroupCopy").html()+'</div>';
            $('body').find('.fieldGroup:last').after(fieldHTML);
        }else{
            alert('Maximum '+maxGroup+' groups are allowed.');
        }
    });
    //remove fields group
    $("body").on("click",".remove",function(){ 
        $(this).parents(".fieldGroup").remove();
    });
});
$("#drug1").select2( {
    placeholder: "Select drug",
    allowClear: true
} );
</script>
<p>
<?php
// Check if labresultlist is provided
@$rno =base64_decode($_REQUEST['patientlist']);
$queryr = mysqli_query($dbcon, "SELECT * FROM labresult WHERE patientlist='$rno '") or die(mysqli_error($dbcon));
$file1 = mysqli_fetch_array($queryr); // Use $queryr instead of $query
    $labresultlist = $file1['labresultlist'];
    $patientlist = $file1['patientlist'];
    $querry = mysqli_query($dbcon,"select * from assetsonhand where patientlist = '$patientlist'");
    $file2 = mysqli_fetch_array($querry);
    $rno = $file2['mnumber'];
    $name = $file2['name'];
    $gender = $file2['gender'];
    $dobrith = $file2['dobrith'];
    $age = number_format((strtotime(date('Y-m-d')) - strtotime($file2['dobrith'])) / (31536000),2);
    $date = $file1['date'];
  
    
    // Print patient information
    echo "<h4>Date : ". $date." &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</h4><h4>Card Number ፡ ". $rno."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</h4><h4> Patient Name ፡ ". $name."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</h4><h4>Gender ፡". $gender."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</h4>
    <h4>Age ፡". $age;
echo '</h4>';

?>

<br/><br/>
</p>
<form method="post" action="saverequest2.php">
<input type="hidden" name="stockid" value="<?php echo htmlspecialchars($stockoid); ?>"/>
<input type="hidden" name="labresultlist" value="<?php echo htmlspecialchars($labresultlist); ?>"/>
<input type="hidden" name="patientlist" value="<?php echo htmlspecialchars($patientlist); ?>">
<div class="form-group fieldGroup">
<div class="input-group">
<tr><th style ="width :60%;"> Select Receiver</th> </tr>
<td>
<select name="userlist" id="field2"class="form-control"required="" onchange="console.log(this.selectedOptions)"
required=""style="text-align: justify;">
    <?php
    $user = $_SESSION['kpadminserssession'];
    $query1 = mysqli_query($dbcon, "SELECT * FROM assetusers WHERE asstusername='$user'");
    $rec1 = mysqli_fetch_array($query1);
    $users = $rec1['AssetUList'];
    $qu = "SELECT * FROM assetusers where userroletype != 'syadmin' and userroletype != 'orgadmins' and userroletype != 'reportvewier' ";
    $result = mysqli_query($dbcon, $qu);
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<option value="' . $row["AssetUList"] . '">' . $row["AssetUName"] . ' (' . $row["position"] . ')' . '</option>';
    }
?>
</select></br></br>
</td>
<table>
<tr><th>Drug Name</th>       <th>Drug Quantity and Description</th></tr>
<tr>
<td>
<select name="stockid[]" class="form-control" id="drug" required=""> <?php echo sel($dbcon); ?></select>	
</td>
<td>
<input type ="text"name="drugrequest[]" class="form-control" id="drug" required="">	
</td>

<td>

<a href="javascript:void(0)" class="btn btn-primary addMore"><span class="glyphicon glyphicon-plus"></span>  ADD More</a>

</td>

</tr>

</table>
</div>

</div>

<center>
<div style="clear:both;"></div>
<div class="modal-footer">
<button name="submit" class="btn btn-primary"><span class="glyphicon glyphicon-plus"></span> Click Here</button>

</div>
</center>
</form>
<!-- copy of input fields group -->
<div class="form-group fieldGroupCopy" style="display: none;">
<div class="input-group">
<table>
<tr>

<td>
<select name="stockid[]" class="form-control" id="drug"required=""><?php echo  sel($dbcon); ?></select>	
</td>
<td>
<input type ="text" name="drugrequest[]" class="form-control" id="drug" required=""> 	
</td>
<td>
<a href="javascript:void(0)" class="btn btn-danger remove"><span class="glyphicon glyphicon glyphicon-remove" aria-hidden="true"></span> Remove</a>
<script>
$(document).ready(function(){  
  $("select").change(function() {   
    $("select").not(this).find("option[value="+ $(this).val() + "]").attr('disabled', true);
  }); 
}); 
</script>
</td>

</tr>
</table>
</div>
</div>
</div>
</div><!-- /.box-body -->
</div><!-- /.box -->
</div>
</div>

</section><!-- /.content -->
</aside><!-- /.right-side -->
</div><!-- ./wrapper -->


<script src="../js/google.js" type="text/javascript"></script>

<script src="../js/bootstrap.min.js" type="text/javascript"></script>
<script src="../js/app.js" type="text/javascript"></script>
<script src="../js/dtboot.js" type="text/javascript"></script>

<script src="../js/jqdatepiker.js" type="text/javascript"></script>
<script src="../js/jqdatepiker2.js" type="text/javascript"></script>
<script type="text/javascript">
$(function() {
$("#example1").dataTable();
$('#example2').dataTable({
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
<!-- Modal footer -->
