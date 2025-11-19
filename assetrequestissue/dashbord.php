<div class="row">
<div class="col-lg-3 col-xs-6">
<!-- small box -->
<div class="small-box bg-aqua">
<div class="inner">
<h3>
<sup style="font-size: 21px">
<?php
$user=$_SESSION['kpadminserssession'];
$query1=mysqli_query($dbcon,"select * from assetusers where asstusername='$user'");
$rec1=mysqli_fetch_array($query1);
$ulist=$rec1['AssetUList'];

$add1=mysqli_query($dbcon,"SELECT count(patientlist) as patientlist from ptransferlist where status = 'first' and recivedby = '$ulist'");
while ($rows1 = mysqli_fetch_array($add1))
{
$mark1=$rows1['patientlist'];                  
}
echo number_format($mark1); 
?>&nbsp;&nbsp;

</sup>
</h3>
<p>
New Incoming Patient
</p>
</div>
<div class="icon">
<i class="ion ion-person"></i>
</div>
<a href="#" class="small-box-footer">
more <i class="fa fa-arrow-circle-right"></i>
</a>
</div>
</div><!-- ./col -->

<div class="col-lg-3 col-xs-6">
<!-- small box -->
<div class="small-box bg-light-blue">
<div class="inner">
<h3>
<sup style="font-size: 21px">
<?php
$add1=mysqli_query($dbcon,"SELECT count(transferlist) as transferlist from ptransferlist where status ='transferlab' or status = 'traspha'");
while ($rows1 = mysqli_fetch_array($add1))
{
$mark1=$rows1['transferlist'];                  
}
echo number_format($mark1); 
?>&nbsp;&nbsp;

</sup>
</h3>
<p>
Transfere patient 
</p>
</div>
<div class="icon">
<i class="ion ion-person"></i>
</div>
<a href="#" class="small-box-footer">
More <i class="fa fa-arrow-circle-right"></i>
</a>
</div>
</div><!-- ./col -->
<div class="col-lg-3 col-xs-6">
<!-- small box -->
<div class="small-box bg-gray">
<div class="inner">
<h3>
<sup style="font-size: 21px">
<?php
$add1=mysqli_query($dbcon,"SELECT count(appontlist) as appontlist from appointment where status = 'panding'");
while ($rows1 = mysqli_fetch_array($add1))
{
$mark1=$rows1['appontlist'];                  
}
echo number_format($mark1); 
?>&nbsp;&nbsp;
</sup>
</h3>
<p>
Appointment
</p>
</div>
<div class="icon">
<i class="ion ion-person"></i>
</div>
<a href="#" class="small-box-footer">
more <i class="fa fa-arrow-circle-right"></i>
</a>
</div>
</div><!-- ./col -->
</div><!-- /.row -->
