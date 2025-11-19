<div class="modal fade" id="regpro">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">user Registration Form</h4>
                <button type="button" class="close" data-dismiss="modal">X</button><br />
            </div>
            <!-- Modal body -->
            <div class="modal-body">

                <form role="form" action="usersave.php" method="post">
                    <div class="box-body">

                        <div class="form-group">
                            <label for="exampleInputEmail1">Full Name</label>
                            <input type="text" class="form-control" placeholder="eg :- Abebe Tesfye Hagos" name="name" required="" title="Enter The name corrctly" minlength="6">
                        </div>

                        <div class="form-group">
                            <label for="exampleInputEmail1">Possition</label>
                            <input type="text" class="form-control" placeholder="eg :- Asset Adminstrator Expert" title="Enter The position corrctly" name="position" required="" minlength="6">
                        </div>

                        <div class="form-group">
                            <label for="exampleInputEmail1">Phone Number</label>
                            <input type="text" class="form-control" pattern="\d{10}" title="only 10 digits are required." placeholder="eg :- 0912........" name="phoneno" required="" maxlength="10" maxlength="10">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">User Role</label>
                            <select name="role" class="form-control" id="branch" required="">
                                <option value="">Select User Role</option>
                                <option value="Registration">Registration</option>
                                <option value="Mezgeb">Mezgeb</option>
                                <option value="chilot">chilot</option>
                                <option value="judge">judge</option>
                                <option value="afesasem_re">afesasem_re</option>
                                <option value="afesasem_mez">afesasem_mez</option>
                                <option value="afesasem_chi">afesasem_chi</option>
                                <option value="afesasem_jug">afesasem_jug</option>
                                <!-- <option value="labratory">Labratorist</option> -->
                            </select>
                        </div>



                    </div><!-- /.box-body -->
                    <center>
                        <div style="clear:both;"></div>
                        <div class="modal-footer">
                            <button name="submit" class="btn btn-primary"><span class="glyphicon glyphicon-plus"></span> Save</button>
                            <button class="btn btn-danger" type="button" data-dismiss="modal"><span class="glyphicon glyphicon-remove"></span>Cancel</button>
                        </div>
                    </center>
                </form>
            </div>

            <!-- Modal footer -->



        </div>
    </div>
</div>