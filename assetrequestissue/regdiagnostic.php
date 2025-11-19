<div class="modal fade" id="regmodel">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Diagnostic Type Register Here </h4>
                <button type="button" class="close" data-dismiss="modal">X</button><br/>
            </div>

            <!-- Modal body -->
            <div class="modal-body">
                <?php
                include '../db/dbcon.php'; 
                if(isset($_POST['submit'])){
                    $diagnosticname = htmlspecialchars(stripslashes(trim(mysqli_real_escape_string($dbcon,$_POST['diagnosticname']))));
                    $sympthom = htmlspecialchars(stripslashes(trim(mysqli_real_escape_string($dbcon,$_POST['sympthom']))));
                    $user=$_SESSION['kpadminserssession'];
                    $query1=mysqli_query($dbcon,"select * from assetusers where asstusername='$user'");
                    $rec1=mysqli_fetch_array($query1);
                    $ulist = $rec1['AssetUList'];
                    $date  = mysqli_real_escape_string($dbcon,date('d-m-Y'));

                    $que1="select * from diagnostic where diagnosticname='$diagnosticname'";
                    $result = mysqli_query($dbcon, $que1);
                    $count1=mysqli_num_rows($result);
                    if($count1>0)
                    {
                        echo "<script>alert('allardy registered!');location.replace('diagnosticlist.php')</script>";
                    }
                    else
                    {
                        //INSERT
                        $query = "INSERT INTO diagnostic(diagnosticname,symptom,regby,date) VALUES ('$diagnosticname','$sympthom','$ulist','$date')";
                        $result = mysqli_query($dbcon, $query)or die(mysqli_error($dbcon));
                        // echo $result;
                        if( $result )
                        {
                            echo "<script>alert('Registred seccessfully!');location.replace('diagnosticlist.php')</script>";
                        }
                        else
                        {

                            echo "<script>alert('Not Register try again!');location.replace('diagnosticlist.php')</script>";

                        }
                    }
                }
                ?>
                <form role="form" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" id="registerForm">
                    <div class="box-body">
                        <div class="form-group">
                            <label for="exampleInputEmail1">Diagnostic Type</label>
                            <input type="text" class="form-control" id="exampleInputEmail1" placeholder=" Enter Diagnostic type name" name="diagnosticname" required="">
                        </div>
                        <label for="exampleInputEmail1">Sympthom</label>
                        <input type="text" class="form-control" id="exampleInputEmail1" placeholder=" Enter sympthom name" name="sympthom" required="">
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="submit" class="btn btn-primary"><span class="glyphicon glyphicon-plus"></span> Click Here</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon glyphicon-remove"></span> cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
