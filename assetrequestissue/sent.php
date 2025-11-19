User

<?php
// Start the PHP session
session_start();

// Check if the user is logged in
if(isset($_SESSION['kpadminserssession'])) {
    // Include the database connection file
    include '../db/dbcon.php';
?>

<!DOCTYPE html>
<html>

<?php
    // Include CSS files
    include("../link/csslink.php");
?>

<body class="skin-black">
    <?php
        // Include the top part of the page
        include("top.php");
    ?>
    
    <div class="wrapper row-offcanvas row-offcanvas-left">
        <?php
            // Include the side navigation
            include("side.php");
        ?>

        <aside class="right-side">                
            <section class="content-header">
                <h4 style="font-family: geez able;">
                    <?php 
                        // Retrieve user information from the session
                        $user = $_SESSION['kpadminserssession'];
                        $query1 = mysqli_query($dbcon, "select * from assetusers where asstusername='$user'");
                        $rec1 = mysqli_fetch_array($query1);
                        $ulist = $rec1['AssetUName'];
                        $offices = $rec1['org']; 

                        // Retrieve organization information
                        $query1 = mysqli_query($dbcon, "select orglist,orgname from organizations where orglist='$offices'");
                        $user_data = mysqli_fetch_array($query1);
                        $orgname = $user_data['orgname'];
                        echo $orgname;
                    ?>
                </h4>
            </section> 

            <!-- Main content -->
            <section class="content">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="box">       
                            <div class="box-body table-responsive">
                                <table class="table table-bordered table-striped" align="center" style="color:#28254e;font-family: times new roman;width: 60%;">
                                    <thead>
                                    <p>
                                          <?php
                                          @$fid=base64_decode($_REQUEST['transferlist']);
                                          $query1 = mysqli_query($dbcon, "select * FROM  ptransferlist where transferlist='$fid'") or die(mysqli_error());
                                          $file1 = mysqli_fetch_array($query1);
                                          $patientlist = $file1['patientlist'];
                                          $querys =mysqli_query($dbcon,"select * from assetsonhand where patientlist = '$patientlist'");
                                          $file2 = mysqli_fetch_array($querys);
                                          $rno = $file2['mnumber'];
                                          $name = $file2['name'];
                                          $gender = $file2['gender'];
                                          $dobrith = $file2['dobrith'];
                                          ?>
                                          <br/><br/>
                                          </p>
                                                                                  <tr>
                                            <td colspan="5">
                                                <br/>
                                                <form action="saverequest1.php" method="post">
                                                    <!-- Hidden input fields -->
                                                    <input type="hidden" name="transferlist" value="<?php echo htmlspecialchars($fid); ?>"/>
                                                    <input type="hidden" name="patientlist" value="<?php echo htmlspecialchars($patientlist); ?>"/>
                                                    <input type="hidden" name="mnumber" value="<?php echo htmlspecialchars($rno); ?>"/>
                                                    <input type="hidden" name="name" value="<?php echo htmlspecialchars($name); ?>"/>
                                                    <input type="hidden" name="gender" value="<?php echo htmlspecialchars($gender); ?>"/>
                                                    <input type="hidden" name="dobrith" value="<?php echo htmlspecialchars($dobrith); ?>"/>
                                                    
                                                    <label for="exampleInputEmail1">&nbsp;&nbsp; Order Sheet Form</label>&nbsp;&nbsp; &nbsp;&nbsp; 
                                                    <textarea name="ordershet" class="form-control" style="width: 100%;" id="drug" required=""></textarea>
                                                    <label for="exampleInputEmail1">&nbsp;&nbsp; Diagnostic Type</label><br/> 
                                                            <style> select {width: 62%;} </style>

                                                            <select name="diagnosticname[]" id="field2" multiple multiselect-search="true" multiselect-select-all="true" multiselect-max-items="50" onchange="console.log(this.selectedOptions)" required="">
                                        
                                                                <?php
                                                                    $qu = "select * FROM diagnostic";
                                                                    $result = mysqli_query($dbcon,$qu);
                                                                    while ($rows = mysqli_fetch_assoc(@$result)) {
                                                                    echo '<option value="'.htmlspecialchars($rows["diagnosticlist"]).'">'.$rows["diagnosticname"].'</option>';
                                                                    }
                                                                    ?>
                                                                </select></br>
                                                                <label for ="exampleInputEmail1">&nbsp;&nbsp; Patient status </label>
                                                                <select name="status"class="form-control"required=""style ="width:70%;">
                                                                    <option value=""> select Status</option>
                                                                    <option value="inpatient"> In Patient</option>
                                                                    <option value="outpatient"> Out Patient</option>
                                                                    <option value="death"> Deaths</option>
                                                                </select>
                                                    <center>
                                                      <div style="clear:both;"></div>
                                                      <div class="modal-footer">
                                                      <button name="submit" class="btn btn-primary"><span class="glyphicon glyphicon-plus"></span> Cleck Here</button>
                                                
                                                      </div>
                                                      </center>
                                                </form>
                                            </td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Additional table body content can be added here -->
                                    </tbody>
                                </table>

                                <!-- Additional box-body content can be added here -->
                            </div><!-- /.box-body -->
                        </div><!-- /.box -->
                    </div>
                </div>
            </section><!-- /.content -->
        </aside><!-- /.right-side -->
    </div><!-- ./wrapper -->

    <!-- Include JS files -->
    <script src="../js/google.js" type="text/javascript"></script>
    <script src="../js/bootstrap.min.js" type="text/javascript"></script>
    <script src="../js/app.js" type="text/javascript"></script>
    <script src="../js/dtboot.js" type="text/javascript"></script>
    <script src="../js/jqdatepiker.js" type="text/javascript"></script>
    <script src="../js/jqdatepiker2.js" type="text/javascript"></script>
    <script src="../js/multiselectdn.js" type="text/javascript"></script>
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
// Close the PHP block
}
?>