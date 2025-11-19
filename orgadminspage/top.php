<header class="header">
<a href="home.php" class="logo"><small></a>
<nav class="navbar navbar-static-top" role="navigation">
<a href="#" class="navbar-btn sidebar-toggle" data-toggle="offcanvas" role="button">
<span class="sr-only">Toggle</span>
<span class="icon-bar"></span>
<span class="icon-bar"></span>
<span class="icon-bar"></span>
</a>
<div class="navbar-right">
<ul class="nav navbar-nav">


<li class="dropdown user user-menu">
<a href="#" class="dropdown-toggle" data-toggle="dropdown">
<i class="glyphicon glyphicon-user"></i>
<span> <i class="caret"></i></span>
</a>
<ul class="dropdown-menu">
<li class="user-header bg-light-blue">

<p style="text-align: justify;color: #f9ffdeff;font-family: Times New Roman;">
<?php
$user=$_SESSION['kpadminserssession'];
$query=mysqli_query($dbcon,"select * from assetusers where asstusername='$user'");
$users=mysqli_fetch_array($query);
$ulist=$users['AssetUList'];
$name=$users['AssetUName'];
$position=$users['position'];
$date=$users['date'];
echo "Name : $name <br/>";
echo "Possition : &nbsp;$position <br/>";
echo "<small>Registration Date: &nbsp;$date </small>";
?>

</p>
</li>
<li class="user-footer">
<div style="text-align: center;">
<button class="btn btn-info">
<span class="fa fa-edit"></span>
<?php
echo '<a href=changeusername.php?AssetUList='.base64_encode($ulist).'> Change Username </a>';
?>

</button><br/><br/>
</div>
<div class="pull-left">
<l><button class="btn btn-info" data-toggle="modal" type="button" data-target="#pass">
<span class="fa fa-edit"></span> Change Password</button></l><br/><br/>

</div>

<div class="pull-right">
<l><a href="logout.php" class="btn btn-warning">
<span class="fa fa-lock"></span> Logout</a></l>
</div>
</li>
</ul>
</li>
</ul>
</div>
</nav>
</header>
