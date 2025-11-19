<?php
session_start();
if (isset($_SESSION['kpadminserssession'])) {
    include '../db/dbcon.php';
?>
<!DOCTYPE html>
<html>
<?php include("../link2/csslink.php"); ?>

<body class="skin-black">
<?php include("top.php"); ?>
<div class="wrapper row-offcanvas row-offcanvas-left">
    <?php include("side.php"); ?>
    <aside class="right-side">
        <section class="content-header">
            <h4 style="font-family: Geez Able;">
                <small>የታጠቀሚዎች ዝርዝር</small>
            </h4>
        </section>

        <section class="content">
            <div class="row">
                <div class="col-xs-12">
                    <div class="box">

                        <?php
                        include '../db/dbcon.php';
                        $user = $_SESSION['kpadminserssession'];

                        // Fetch admin user info
                        $query1 = mysqli_query($dbcon, "SELECT * FROM assetusers WHERE asstusername='$user'");
                        $rec1 = mysqli_fetch_array($query1);
                        $ulist = htmlspecialchars(trim(mysqli_real_escape_string($dbcon, $rec1['AssetUList'] ?? '')));
                        $date  = htmlspecialchars(trim(mysqli_real_escape_string($dbcon, date('d-m-Y'))));

                        // Handle update
                        if (isset($_POST['update'])) {
                            $list2 = htmlspecialchars(trim(mysqli_real_escape_string($dbcon, $_POST['list'] ?? '')));
                            $reason = htmlspecialchars(trim(mysqli_real_escape_string($dbcon, $_POST['reason'] ?? '')));

                            if (empty($reason)) {
                                echo "<script>alert('Please add Name properly!');location.replace('userlist2.php')</script>";
                                return;
                            }

                            if (strlen($reason) < 10) {
                                echo "<script>alert('Input is too short, minimum is 10 characters.');location.replace('userlist2.php')</script>";
                                return;
                            }

                            $result = mysqli_query($dbcon, "
                                UPDATE assetusers 
                                SET status = 'off', regby = '$ulist', reason = '$reason', date = '$date' 
                                WHERE AssetUList = '$list2'
                            ");

                            if ($result)
                                echo "<script>alert('Locked successfully!');location.replace('userlist2.php')</script>";
                            else
                                echo "<script>alert('Not locked. Please try again!');location.replace('userlist2.php')</script>";
                        }
                        ?>

                        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                            <div class="modal-header">
                                <h4 class="modal-title" style="font-weight: bold;">
                                    <?php
                                    @$list = base64_decode($_REQUEST['AssetUList'] ?? '');
                                    $query1 = mysqli_query($dbcon, "SELECT * FROM assetusers WHERE AssetUList = '$list'");
                                    $rowUser = mysqli_fetch_array($query1);

                                    if ($rowUser) {
                                        $name = htmlspecialchars($rowUser['AssetUName'] ?? '');
                                        $po = htmlspecialchars($rowUser['position'] ?? '');
                                        $pno = htmlspecialchars($rowUser['phoneno'] ?? '');
                                        $reson = htmlspecialchars($rowUser['reason'] ?? '');
                                        $orgname = htmlspecialchars($rowUser['org'] ?? '');

                                        $queryorg = mysqli_query($dbcon, "SELECT orgname FROM organizations WHERE orglist='$orgname'");
                                        $recorg = mysqli_fetch_array($queryorg);
                                        $nameorg = htmlspecialchars($recorg['orgname'] ?? '');

                                        echo "ስም፡ " . $name . " (" . $po . ") መጠቃሚያ ለመቆለፍ<br/>";
                                    } else {
                                        echo "<span style='color:red;'>User not found.</span>";
                                        $name = $po = $pno = $reson = $orgname = $nameorg = '';
                                    }
                                    ?>
                                </h4>
                            </div>

                            <div class="modal-body">
                                <div class="col-md-2"></div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label>ምክንያት</label>
                                        <input type="hidden" name="list" 
                                               value="<?php echo htmlspecialchars($list ?? ''); ?>" 
                                               class="form-control" required />

                                        <textarea name="reason" class="form-control" required>
                                            <?php echo htmlspecialchars($reson ?? ''); ?>
                                        </textarea>
                                    </div>
                                </div>
                            </div>

                            <div style="clear:both;"></div>
                            <div class="modal-footer">
                                <button name="update" class="btn btn-warning">
                                    <span class="glyphicon glyphicon-edit"></span> ይህንን ይጫኑ
                                </button>
                            </div>
                        </form>

                    </div><!-- /.box -->
                </div><!-- /.col -->
            </div><!-- /.row -->
        </section><!-- /.content -->
    </aside><!-- /.right-side -->
</div><!-- ./wrapper -->

<script src="../js/google.js" type="text/javascript"></script>
<script type="text/javascript" language="javascript" src="../js/jquery.dataTables.js"></script>
<script src="../js/bootstrap.min.js" type="text/javascript"></script>
<script src="../js/app.js" type="text/javascript"></script>
<script type="text/javascript">
    $(function () {
        $("#pp").dataTable();
        $('#pp1').dataTable({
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
} else {
    header("location:../index.php");
    exit();
}
?>
