<?php
session_start();
if (isset($_SESSION['storesession'])) {
    include("../db/dbcon.php");
?>
<!DOCTYPE html>
<html>


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap4.min.css">

    <style>
        
    </style>
</head>

<body>
    <!-- Top Navbar -->
    <div class="top-navbar">
        <?php include("top.php"); ?>
    </div>

    <div class="wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            
        </div>

        <!-- Main content -->
        <div class="content-wrapper">
          

            <section class="main-content">
                <div class="row">
                    <?php include("dashbord.php"); ?>
                </div>
            </section><!-- /.content -->
        </div><!-- /.content-wrapper -->
    </div><!-- ./wrapper -->
    <?php include("sidebare.php"); ?>
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js"></script>
    <script src="../js/app.js" type="text/javascript"></script>
    <script src="../js/jqdatepiker.js" type="text/javascript"></script>
    <script src="../js/jqdatepiker2.js" type="text/javascript"></script>

    <!-- DataTables Initialization -->
    <script type="text/javascript">
        $(document).ready(function() {
            // Example initialization for DataTables
            $("#example1").DataTable(); 
            $('#example2').DataTable({
                "paging": true,
                "lengthChange": false,
                "searching": false,
                "ordering": true,
                "info": true,
                "autoWidth": false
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
