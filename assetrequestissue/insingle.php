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
<h4 style="font-family: geez able;">
<?php 
$user=$_SESSION['kpadminserssession'];
$query1=mysqli_query($dbcon,"select * from assetusers where asstusername='$user'");
$rec1=mysqli_fetch_array($query1);
$ulist=$rec1['AssetUName'];
$offices = $rec1['org']; 

$query1=mysqli_query($dbcon,"select orglist,orgname from organizations where orglist='$offices'");
$user_data=mysqli_fetch_array($query1);
$orgname = $user_data['orgname'];
echo $orgname;
?>
</h4>
</section> 
<!-- Main content -->
<section class="content">

<div class="row">
<div class="col-xs-12">
<div class="box">       
<div class="box-body table-responsive">
<table class="table table-bordered table-striped"align ="center" style="color:#28254e;font-family: times new roman;width: 60%;">
<thead>
<p>
<?php
@$fid=base64_decode($_REQUEST['transferlist']);
$query1 = mysqli_query($dbcon, "select * FROM  ptransferlist where transferlist='$fid'") or die(mysqli_error());
$file1 = mysqli_fetch_array($query1);
$trasferedby = $file1['trasferedby'];
$erty = mysqli_query($dbcon,"select * from assetusers where AssetUList = '$trasferedby'");
$eryt = mysqli_fetch_array($erty);
$asetuname = $eryt['AssetUName'];
$position = $eryt['position'];
$patientlist = $file1['patientlist'];
$queryy = mysqli_query($dbcon,"select * from assetsonhand where patientlist = '$patientlist'");
$file = mysqli_fetch_array($queryy);
$rno = $file['mnumber'];
$name = $file['name'];
$gender = $file['gender'];
$dobrith = $file['dobrith'];
$age = number_format((strtotime(date('Y-m-d')) - strtotime($file['dobrith'])) / (31536000),2);
$date = $file1['date'];

echo "<b>Date : </b>". $date." &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Card Number ፡ </b>". $rno."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b> Patient Name ፡ </b>". $name."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b> Physcian Name ፡ </b>".$asetuname."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>Possition ፡ </b>".$position."<br/><br/>  <b>Gender ፡ </b>". $gender."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Age ፡ </b>". $age;
echo '<br/><br/>';
?>
<br/><br/>
</p>
<tr>
<td colspan="5">
<br/>
<form action="sendtofmanager.php" method="post">
<input type="hidden"name="patienthistorylist"value="<?php echo htmlspecialchars($patienthistorylist); ?>"/>
<input type="hidden"name="transferlist"value="<?php echo htmlspecialchars($fid); ?>"/>
<input type="hidden"name="patientlist"value="<?php echo htmlspecialchars($patientlist); ?>"/>
<input type="hidden"name="mnumber"value="<?php echo htmlspecialchars($rno); ?>"/>
<input type="hidden"name="name"value="<?php echo htmlspecialchars($name); ?>"/>
<input type="hidden"name="gender"value="<?php echo htmlspecialchars($gender); ?>"/>
<input type="hidden"name="dobrith"value="<?php echo htmlspecialchars($dobrith); ?>"/>
<label for="exampleInputEmail1">&nbsp;&nbsp; Select Reciver</label>&nbsp;&nbsp; &nbsp;&nbsp; 
<style> select {
width: 62%;height: 30px;
} </style>
<select name="userlist"required=""style="width:30%; heigth: 20px">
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
</select>
<div class="form-group">
<?php
// Fetch distinct categories from the database
$query = "SELECT DISTINCT c.labtypelist, c.labname FROM labtype c
          JOIN lablist l ON c.labtypelist = l.labtypelist";
$result = mysqli_query($dbcon, $query);
$labname = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<?php foreach ($labname as $labtype): ?>
    <div class="form-group">
        <label for="exampleInputEmail1"><?= strtoupper($labtype['labname']) ?></label>
        <select name="labnames[<?= $labtype['labtypelist'] ?>][]" id="field" multiple multiselect-search="true" multiselect-select-all="true" multiselect-max-items="50" onchange="console.log(this.selectedOptions)">
            <?php
            // Fetch lab names for the current category
            $categoryId = $labtype['labtypelist'];
            $labQuery = "SELECT * FROM lablist WHERE labtypelist = $categoryId";
            $labResult = mysqli_query($dbcon, $labQuery);
            while ($labRow = mysqli_fetch_assoc($labResult)) {
                echo '<option value="' . htmlspecialchars($labRow["lablist"]) . '">' . $labRow["lablistname"] . '</option>';
            }
            ?>
        </select>
    </div>
<?php endforeach; ?>

</select>
</div>
<input  type="submit" name="Reject"class="btn btn-primary" value="Click Here">
</form>
</td>
</tr>
</tbody>
</table>

</div><!-- /.box-body --><br/><br/><br/><br/>

</div><!-- /.box -->
</div>
</div>
</section><!-- /.content -->
</aside><!-- /.right-side -->
</div><!-- ./wrapper -->
<script src="../js/google.js" type="text/javascript"></script>
<script type="text/javascript" language="javascript" src="../js/jqdt.js"></script>
<script src="../js/bootstrap.min.js" type="text/javascript"></script>
<script src="../js/app.js" type="text/javascript"></script>
<script src="../js/dtboot.js" type="text/javascript"></script>
<script src="../js/multiselectdn.js" type="text/javascript"></script>
<script type="text/javascript" language="javascript" >
$(document).ready(function() {
var dataTable = $('#example1').DataTable( {
"processing": true,
"serverSide": true,
"ajax":{
url :"catsearch.php", // json datasource
type: "post",  // method  , by default get
}
} );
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