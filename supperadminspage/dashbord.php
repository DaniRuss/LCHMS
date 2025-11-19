<div class="row">
<div class="col-lg-3 col-xs-6">
<!-- small box -->
<div class="small-box bg-teal">
<div class="inner">
<h3>
<sup style="font-size: 21px">
<?php
$add1=mysqli_query($dbcon,"SELECT count(orglist) as orglist from organizations");
while ($rows1 = mysqli_fetch_array($add1))
{
$mark1=$rows1['orglist'];                  
}
echo number_format($mark1); 
?>&nbsp;&nbsp;

</sup>
</h3>
<p>
NUMBER OF BRANCH
</p>
</div>
<div class="icon">
<i class="fa fa-user"></i>
</div>
<a href="#" class="small-box-footer">
More <i class="fa fa-arrow-circle-right"></i>
</a>
</div>
</div><!-- ./col -->

<div class="col-lg-3 col-xs-6">
<!-- small box -->
<div class="small-box bg-olive">
<div class="inner">
<h3>
<sup style="font-size: 21px">
<?php
$add1=mysqli_query($dbcon,"SELECT count(AssetUList) as AssetUList from assetusers where (userroletype = 'orgadmins' or userroletype = 'reportviwer')");
while ($rows1 = mysqli_fetch_array($add1))
{
$mark1=$rows1['AssetUList'];                  
}
echo number_format($mark1); 
?>&nbsp;&nbsp;
</sup>
</h3>
<p>
NUMBER OF USERS
</p>
</div>
<div class="icon">
<i class="fa fa-user"></i>
</div>
<a href="#" class="small-box-footer">
More <i class="fa fa-arrow-circle-right"></i>
</a>
</div>
</div><!-- ./col -->
</div><!-- /.row -->
