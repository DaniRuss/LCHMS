<header class="header">
<style>
.blinking{
animation:blinkingText 2s infinite;
}
@keyframes blinkingText{
0%{
color: #ff0000ff;
font-size: 16px;
font-weight: bold;

}
49%{
color: #ff0000ff;
font-size: 16px;
font-weight: bold;
}
60%{    color: transparent; }
99%{    color:transparent;  }
100%{   color: #ff0000ff; 
font-size: 16px;
font-weight: bolder;
}
}
</style>
<a href="home.php" class="logo">CMIS</a>
<nav class="navbar navbar-static-top" role="navigation">
<a href="#" class="navbar-btn sidebar-toggle" data-toggle="offcanvas" role="button">
<span class="sr-only">Toggle</span>
<span class="icon-bar"></span>
<span class="icon-bar"></span>
<span class="icon-bar"></span>
</a>
<div class="navbar-right">
<ul class="nav navbar-nav">
    <li class="dropdown messages-menu">
        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
            <i class="fa fa-envelope"></i>
            <span class="label label-warning">
                <?php
                // Code to count notifications
                $user = $_SESSION['kpadminserssession'];
                $query1 = mysqli_query($dbcon, "SELECT * FROM assetusers WHERE asstusername='$user'");
                $rec1 = mysqli_fetch_array($query1);
                $ulist = $rec1['AssetUList'];

                // Count transfer list notifications
                $query_transfer = mysqli_query($dbcon, "SELECT COUNT(*) AS transferlist FROM ptransferlist WHERE status = 'resend' AND recivedby = '$ulist'");
                $transfer_count = mysqli_fetch_assoc($query_transfer)['transferlist'];

                // Count lab result notifications
                $query_labresult = mysqli_query($dbcon, "SELECT COUNT(*) AS labresultlist FROM labresult WHERE status = 'first' AND recivedby = '$ulist'");
                $labresult_count = mysqli_fetch_assoc($query_labresult)['labresultlist'];

                // Total sum of notifications
                $total_notifications = $transfer_count + $labresult_count;
                echo number_format($total_notifications);
                ?>
            </span>
        </a>
        <ul class="dropdown-menu">
            <li class="header" style="color: #ffffff;">Total Notification <?php echo number_format($total_notifications); ?> Request</li>
            <li>
                <!-- inner menu: contains the actual data -->
                <ul class="menu">
                    <li>
                        <a href="requestin.php">
                            <div class="pull-left">
                                <i class="ion ion-document"></i>
                            </div>
                            <p style="color: #306100; font-weight: bold;">
                                New Patient
                                <small class="blinking">
                                    <?php echo $transfer_count; ?>
                                </small>
                            </p>
                        </a>
                    </li>
                    <li>
                        <a href="labresult.php">
                            <div class="pull-left">
                                <i class="ion ion-document"></i>
                            </div>
                            <p style="color: #306100; font-weight: bold;">
                                Lab Result
                                <small class="blinking">
                                    <?php echo $labresult_count; ?>
                                </small>
                            </p>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="footer"><a href="#">All Notification</a></li>
        </ul>
    </li>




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
echo "<small>Registration Date : &nbsp;$date </small>";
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
