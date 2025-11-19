<?php
session_start();
if (isset($_SESSION['kpadminserssession'])) {
    include '../db/dbcon.php';
?>
<!DOCTYPE html>
<html>
<head>
    <?php include("../link/csslink.php");?>
    <script src="../js/jquery.min.js"></script>
</head>
<body class="skin-black">
    <?php include("top.php");?>
    <div class="wrapper row-offcanvas row-offcanvas-left">
        <?php include("side.php");?>
        <aside class="right-side">                
            <section class="content-header">
                <h4 style="font-family: geez able;">
                    <?php 
                    $user = $_SESSION['kpadminserssession'];
                    $query1 = mysqli_query($dbcon, "select * from assetusers where asstusername='$user'");
                    $rec1 = mysqli_fetch_array($query1);
                    $offices = $rec1['org']; 
                    $query1 = mysqli_query($dbcon, "select orglist,orgname from organizations where orglist='$offices'");
                    $user_data = mysqli_fetch_array($query1);
                    $orgname = $user_data['orgname'];
                    echo $orgname;
                    ?>
                </h4>
                <small style="color:#28254e;font-family: times new roman;">Order Sheet</small>
            </section> 
            <section class="content">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="box">       
                            <div class="box-body table-responsive">
                                <?php
                                // Fetch patient list from URL parameter
                                $patientlist = base64_decode($_REQUEST['patientlist']);
                                ?>
                                <!-- Display multiple order sheets -->
                                <h4>Order Sheets:</h4>
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Order Sheet</th>
                                            <th>Diagnostic Name</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Retrieve all order sheets for the patient list
                                        $query = "SELECT ordersheet.*, diagnostic.diagnosticname 
                                          FROM ordersheet 
                                          JOIN diagnostic ON ordersheet.diagnosticname = diagnostic.diagnosticlist 
                                          WHERE ordersheet.patientlist = '$patientlist'";
                                        $result = mysqli_query($dbcon, $query); // Execute the query
                                        $c = 0;
                                        while ($order = mysqli_fetch_array($result)) {
                                            $c++;
                                            ?>
                                            <tr>
                                                <td><?php echo $c; ?></td>
                                                <td><?php echo $order['oreder']; ?></td>
                                                <td><?php echo $order['diagnosticname']; ?></td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>

                                <!-- Display multiple diagnostics -->
                             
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
    <script src="../js/multiselectdn.js" type="text/javascript"></script>
</body>
</html>
<?php
} else {
    header("location:../index.php");
}
?>
