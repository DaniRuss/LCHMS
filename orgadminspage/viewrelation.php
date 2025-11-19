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

<?php 
$user=$_SESSION['kpadminserssession'];
$query1=mysqli_query($dbcon,"select * from assetusers where asstusername='$user'");
$rec1=mysqli_fetch_array($query1);
$ulist=$rec1['AssetUList'];
$name=$rec1['AssetUName'];
$po=$rec1['position']; 
$orgid=$rec1['org']; 
$query1=mysqli_query($dbcon,"select orglist,orgname from organizations where orglist='$orgid'");
$user_data=mysqli_fetch_array($query1);
$orgname = $user_data['orgname'];
echo $orgname;
?>
<small> User List</small>
</h4>

</section> 
<!-- Main content -->
<section class="content">
<div class="row">
<div class="col-xs-12">
<div class="box">
<div class="box-body table-responsive">
<table>
<tr>

<td style="width: 40%;">
<select id='assettype' class="country" >
<?php 
$qu = "SELECT * FROM assetusers where org='$org' and userroletype != 'syadmin' and userroletype != 'orgadmins'";
$result = mysqli_query($dbcon,$qu);
echo "<option value=''>"."select phone"."</option>";
while ($rows = mysqli_fetch_assoc(@$result))
{
echo '<option value="'.htmlspecialchars($rows["phoneno"]).'">'.$rows["phoneno"].' ('.$rows["AssetUName"].')'.'</option>';
}
?>
</select>
</td>


<td>
<input type='button' id="btn_search" value="search">
</td>
</tr>
</table>
<br/>
<!-- Table -->
<table id='empTable' class='display dataTable'>
<thead>
<tr>
<th>Full Name</th>
<th>Possition</th>
<th style="width: 12%;">Phone Number</th>
<th style="width: 8%;">Status</th>
<th style="width: 14%;">Create R/ship</th>
</tr>
</thead>



</table>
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

<script src="../serachfile/select.js"></script>

<script>
$(".country").select2( {
	placeholder: "select",
	allowClear: true
	} );
	
	
</script>

<script>
$(document).ready(function(){

// Datapicker 
$( ".datepicker" ).datepicker({
"dateFormat": "yy-mm-dd",
changeYear: true
});
// DataTable
var dataTable = $('#empTable').DataTable({
'processing': true,
'serverSide': true,
'serverMethod': 'post',
'searching': true, // Set false to remove default Search Control
'ajax': {
'url':'viewrshipss.php',
'data': function(data){
// Read values
//var from_date = $('#search_fromdate').val();
var assettype = $('#assettype').val();

// Append to data
data.searchtype = assettype;

}
},
'columns': [
{ data: 'AssetUName'},
{ data: 'position'},
{ data: 'phoneno'},
{ data: 'status'},
{ data: 'AssetUList'}

]
});
// Search button
$('#btn_search').click(function(){
dataTable.draw();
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