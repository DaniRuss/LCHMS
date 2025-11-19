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
            $query1 = mysqli_query($dbcon,"select * from assetusers where asstusername='$user'");
            $rec1 = mysqli_fetch_array($query1);
            $adminname = $rec1['AssetUName'];
            $adposition = $rec1['position']; 
            $offices = $rec1['org']; 
            $date  = mysqli_real_escape_string($dbcon, date('Y-m-d'));

            $query1 = mysqli_query($dbcon,"select orglist,orgname from organizations where orglist='$offices'");
            $user_data = mysqli_fetch_array($query1);
            $orgname = $user_data['orgname'];
            echo $orgname;
            ?>
            <small> Transfered List </small>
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
                                        <th>Card Number</th>
                                        <th>Full Name</th>
                                        <th>Sex</th>
                                        <th>Age</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    error_reporting(E_ALL);
                                    $user = $_SESSION['kpadminserssession'];
                                    $query1 = mysqli_query($dbcon,"SELECT * from assetusers where asstusername='$user'");
                                    $rec1 = mysqli_fetch_array($query1);
                                    $AssetUList = $rec1['AssetUList'];

                                    $query = mysqli_query($dbcon, "SELECT * FROM patienthistory WHERE  status='asked' AND transferedby ='$AssetUList' GROUP BY patientlist") or die(mysqli_error());

                                    while($file = mysqli_fetch_array($query)){
                                        $patientlist = $file['patientlist'];
                                        $querys = mysqli_query($dbcon,"select * from assetsonhand where patientlist = '$patientlist'");
                                        $files = mysqli_fetch_array($querys);
                                        $assetrno = $files['mnumber'];
                                        $assetqty = $files['name'];
                                        $gender = $files['gender']; 
                                        $age = number_format((strtotime(date('Y-m-d')) - strtotime($files['dobrith'])) / (31536000), 2);
                                        $date = $file['date'];

                                    
                                    ?>
                                    <tr>
                                        <td><?php echo $assetrno; ?></td>
                                        <td><?php echo $assetqty; ?></td>
                                        <td><?php echo $gender; ?></td>
                                        <td><?php echo $age; ?></td>
                                        <td>
                                            <?php
                                            echo '<a href=drugrequestdetail1.php?patientlist='.base64_encode($file['patientlist']).'> Veiw Detail</a>';?>
                                        </td>
                                    </tr>
                                    <?php } ?>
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
<?php } else { header("location:../index.php"); } ?>
