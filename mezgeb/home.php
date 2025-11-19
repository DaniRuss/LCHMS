<?php
session_start();
if (isset($_SESSION['storesession'])) {
    include("../db/dbcon.php");
?>
    

    
        <?php include("top.php"); ?>
        
        <?php include("aaa.php"); ?>    
        <?php include("side.php"); ?>
          
          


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
   
<?php
} else {
    header("location:../index.php");
}
?>