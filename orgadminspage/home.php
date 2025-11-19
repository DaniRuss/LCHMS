<?php
session_start();
if (isset($_SESSION['kpadminserssession'])) {
    include("../db/dbcon.php");
?>
    <!DOCTYPE html>
    <html>
    <?php include("../link2/csslink.php"); ?>

    <body class="skin-black">
        <?php include("top.php"); ?>
        <div class="wrapper row-offcanvas row-offcanvas-left">
            <?php include("side.php"); ?>
            <?php
            include("changepassword.php");
            ?>
            <aside class="right-side">

                <section class="content-header">
                    <h4 style="font-family: geez able">
                        Land Tenure Expropriation and Compensation Affairs Complaint Hearing Assembly
                        <!-- <small> Dashbord</small> -->
                    </h4>
                </section>

                <!-- Main content -->
                <section class="content">

                    <div class="row">
                        <div class="col-xs-12">

                            <div class="box">
                                <div class="box-body table-responsive">



                                </div>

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
        <script type="text/javascript">
            $(function() {
                $("#example1").dataTable();
                $('#example2').dataTable({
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
}
?>