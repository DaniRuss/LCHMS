<?php
session_start();
if (isset($_SESSION['kpadminserssession'])) {
    include("../db/dbcon.php");
?>
    <!-- <!DOCTYPE html> -->
    <!-- <html> -->
    <!-- <body> -->
        
    <?php include("top.php"); ?>
    <?php include("side.php"); ?>   
 

            

                

    <!-- </body>

    </html> -->
<?php
} else {
    header("location:../index.php");
}
?>