<?php
session_start();
if(isset($_SESSION['kpadminserssession'])) {         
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
$user = $_SESSION['kpadminserssession'];
$query1 = mysqli_query($dbcon, "SELECT * FROM assetusers WHERE asstusername='$user'");
$rec1 = mysqli_fetch_array($query1);
$offices = $rec1['org']; 

$queryOrg = mysqli_query($dbcon, "SELECT orglist,orgname FROM organizations WHERE orglist='$offices'");
$user_data = mysqli_fetch_array($queryOrg);
$orgname = $user_data['orgname'];
echo $orgname;
?>
<small> Lab Result </small>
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
    <p>
<?php
@$rno =base64_decode($_REQUEST['patientlist']);
$queryr = mysqli_query($dbcon, "SELECT * FROM patienthistory WHERE patientlist='$rno '") or die(mysqli_error($dbcon));
$file1 = mysqli_fetch_array($queryr); // Use $queryr instead of $query

if ($file1) {
    $patientlist = $file1['patientlist'];
    $queryy = mysqli_query($dbcon,"select * from assetsonhand where patientlist = '$patientlist'");
    $files = mysqli_fetch_array( $queryy);
    $rno = $files['mnumber'];
    $name = $files['name'];
    $gender = $files['gender'];
    $dobrith = $files['dobrith'];
    $age = number_format((strtotime(date('Y-m-d')) - strtotime($files['dobrith'])) / (31536000),2);
    $date = $file1['date'];
  
    
    // Print patient information
    echo "</h4><h4>Date ፡ ". $date."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</h4><h4>Card Number ፡ ". $rno."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</h4><h4> Patient Name ፡ ". $name."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</h4><h4>Gender ፡". $gender."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</h4>
    <h4>Age ፡". $age;
echo '</h4><br/><br/>';
}
?>

<br/><br/>
</p>
<tr>
<th style="width: 7%;">No.</th>
<th style="width: 30%">Laboratory Type</th>
<th style="width: 30%">Lab Request</th>
</tr>
</thead>
<tbody>
<?php
$rno = base64_decode($_REQUEST['patientlist']);
$queryPatient = mysqli_query($dbcon, "SELECT * FROM patienthistory WHERE patientlist='$rno'") or die(mysqli_error($dbcon));
$patientInfo = mysqli_fetch_array($queryPatient);

if ($patientInfo) {
  
    // Fetch lab results
    $queryLabResults = mysqli_query($dbcon, "SELECT lablist.lablistname, labtype.labname
                                              FROM patienthistory 
                                              INNER JOIN lablist ON patienthistory.lablistid = lablist.lablist
                                              INNER JOIN labtype ON lablist.labtypelist = labtype.labtypelist
                                              WHERE patienthistory.status = 'first' AND patienthistory.patientlist = '$rno'") or die(mysqli_error($dbcon));
    
    // Display lab results
    $c = 0;
    while ($labResult = mysqli_fetch_array($queryLabResults)) {
        $c++;
        ?>
        <tr>
            <td><?php echo $c; ?></td>
            <td><?php echo $labResult['labname']; ?></td>
            <td><?php echo $labResult['lablistname']; ?></td>
        </tr>
        <?php
    }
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
?>
