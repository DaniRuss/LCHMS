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
<?php 
  $user=$_SESSION['kpadminserssession'];
  $query1=mysqli_query($dbcon,"select * from assetusers where asstusername='$user'");
  $rec1=mysqli_fetch_array($query1);
  $offices = $rec1['org']; 

  $query1=mysqli_query($dbcon,"select orglist,orgname from organizations where orglist='$offices'");
  $user_data=mysqli_fetch_array($query1);
  $orgname = $user_data['orgname'];
  echo $orgname;
?>
<small>Vital Sign Name and Result </small>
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
<div class="box-body table-responsive">
<table id='dd' class="table table-bordered table-striped">
<thead>
<tr>
<th style="width: 7%;">No.</th>
<th style="width: 30%">Vital Sign Name</th>
<th style="width: 30%">Vital Sign Result</th>

</tr>
</thead>
<tbody>
<?php

$rno = base64_decode($_REQUEST['patientlist']);
$queryPatient = mysqli_query($dbcon, "SELECT * FROM ptransferlist WHERE patientlist='$rno'") or die(mysqli_error($dbcon));
$patientInfo = mysqli_fetch_array($queryPatient);
$vitalsignresult = $patientInfo['vitalsignresult'];
if ($queryPatient->num_rows > 0) {
    // Fetch lab results
    $queryLabResults = mysqli_query($dbcon, "SELECT vitalsign.vitalsinname
                                              FROM ptransferlist
                                              INNER JOIN vitalsign ON ptransferlist.vitalsignlist = vitalsign.vitalsignlist
                                              WHERE ptransferlist.patientlist = '$rno'") or die(mysqli_error($dbcon));
    
    // Display lab results
    $c = 0;
    while ($labResult = mysqli_fetch_array($queryLabResults)) {
        $c++;
        ?>
        <tr>
            <td><?php echo $c; ?></td>
            <td><?php echo $labResult['vitalsinname']; ?></td>
            <td><?php echo $vitalsignresult; ?></td>
        </tr>
        <?php
    }
} else {
    echo '<tr><td colspan="4">No lab results found for this patient.</td></tr>';
}
?>
</tbody>
</table>
</div><!-- /.box-body -->
</div><!-- /.box -->
</div>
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
$("#dd").dataTable();
$('#cc').dataTable({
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