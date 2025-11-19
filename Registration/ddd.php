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

    <style>
           .wrapper {
            margin-left: 20% !important;
            overflow: hidden;
           }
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
            <section class="content">
                <div class="row">
                    <?php include("dash.php"); ?>
                </div>
            </section><!-- /.content -->
        </div><!-- /.content-wrapper -->
    </div><!-- ./wrapper -->
    <?php include("sidebare.php"); ?>
    <!-- Scripts -->
    <script src="../js/google.js" type="text/javascript"></script>
    <script src="../js/bootstrap.min.js" type="text/javascript"></script>
    <script src="../js/app.js" type="text/javascript"></script>
    <script src="../js/dtboot.js" type="text/javascript"></script>
    <script src="../js/jqdatepiker.js" type="text/javascript"></script>
    <script src="../js/jqdatepiker2.js" type="text/javascript"></script>
</body>
</html>

<?php
} else {
    header("location:../index.php");
}
?>
