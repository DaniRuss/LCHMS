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
						<?php
						$user = $_SESSION['kpadminserssession'];
						$query1 = mysqli_query($dbcon, "select * from assetusers where asstusername='$user'");
						$rec1 = mysqli_fetch_array($query1);
						$ulist = trim(mysqli_real_escape_string($dbcon, $rec1['AssetUList']));
						$orgid = trim(mysqli_real_escape_string($dbcon, $rec1['org']));
						$query1 = mysqli_query($dbcon, "select orglist,orgname from organizations where orglist='$orgid'");
						$user_data = mysqli_fetch_array($query1);
						// $orgname = trim(mysqli_real_escape_string($dbcon,$user_data['orgname']));
						// echo $orgname;
						?>
						<small> User List</small>
					</h4>
					<ol class="breadcrumb">
						<li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
					</ol>
				</section>
				<!-- Main content -->
				<section class="content">

					<div class="row">
						<div class="col-xs-12">
							<div class="box">
								<?php
								$date  = mysqli_real_escape_string($dbcon, date('d-m-Y'));
								if (isset($_POST['update'])) {
									$list2 = trim(mysqli_real_escape_string($dbcon, $_POST['list']));
									$name = trim(mysqli_real_escape_string($dbcon, $_POST['name']));
									if (empty($name)) {
										echo "<script>alert('please Enter Name properly!');location.replace('userlist2.php')</script>";
										return;
									}
									if (strlen($name) < 6) {
										echo "<script>alert('Name must contain at lest 6 characters ');location.replace('userlist2.php')</script>";
										return;
									}
									$position = trim(mysqli_real_escape_string($dbcon, $_POST['position']));
									if (empty($position)) {
										echo "<script>alert('please Enter position properly!');location.replace('userlist2.php')</script>";
										return;
									}
									if (strlen($position) < 6) {
										echo "<script>alert('position must contain at lest 6 characters ');location.replace('userlist2.php')</script>";
										return;
									}
									$phoneno = trim(mysqli_real_escape_string($dbcon, $_POST['phoneno']));
									if (preg_match("/([0-9])/", $phoneno) === 0) {
										echo "<script>alert('please Enter Phone Number properly!');location.replace('userlist2.php')</script>";
										return;
									}
									$role = trim(mysqli_real_escape_string($dbcon, $_POST['role']));
									if (preg_match("/([a-z])/", $role) === 0) {
										echo "<script>alert('please Enter Role properly!');location.replace('userlist2.php')</script>";
										return;
									}
									$que1 = "select * from assetusers where phoneno='$phoneno'";
									$result = mysqli_query($dbcon, $que1);
									$count1 = mysqli_num_rows($result);
									if ($count1 > 0) {
										echo "<script>alert('There is the same $phoneno can not be duplicate !');location.replace('userlist2.php')</script>";
									} else {
										$result = mysqli_query($dbcon, "UPDATE assetusers SET AssetUName = '$name',position = '$position',phoneno = '$phoneno',
	regby = '$ulist', userroletype= '$role', date = '$date' WHERE AssetUList = '$list2'") or die(mysqli_error());
										if ($result)
											echo "<script>alert('Update secessfull!');location.replace('userlist2.php')</script>";
										else
											echo "<script>alert(' not Updated. Please try again!');location.replace('userlist2.php')</script>";
									}
								}
								?>

								<form method="POST" action="<?php htmlspecialchars($_SERVER['PHP_SELF']); ?>">
									<div class="modal-header">
										<h3 class="modal-title">To Update Users Information </h3>
									</div>
									<div class="modal-body">
										<div class="col-md-2"></div>
										<div class="col-md-8">
											<div class="form-group">
												<label> Reason</label>
												<?php
												@$list = base64_decode($_REQUEST['AssetUList']);
												$query1 = mysqli_query($dbcon, "select * from assetusers  where AssetUList = '$list'");
												$rowUser = mysqli_fetch_array($query1);
												$name = trim(mysqli_real_escape_string($dbcon, $rowUser['AssetUName']));
												$po = trim(mysqli_real_escape_string($dbcon, $rowUser['position']));
												$pno = trim(mysqli_real_escape_string($dbcon, $rowUser['phoneno']));
												?>
												<input type="hidden" name="list" value="<?php echo htmlspecialchars($list); ?>" class="form-control" required="required" />
												<input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" class="form-control" pattern="[a-zA-Z ]+" title="Enter The position corrctly" required="required" />
											</div>

											<div class="form-group">
												<label>Possition</label>
												<input type="text" name="position" value="<?php echo htmlspecialchars($po); ?>" class="form-control" pattern="[a-zA-Z ]+" title="Enter The position corrctly" required="required" />
											</div>

											<div class="form-group">
												<label>Phone Number</label>
												<input type="text" name="phoneno" value="<?php echo htmlspecialchars($pno); ?>" class="form-control" required="required" pattern="\d{10}" title="only 10 digits are required." maxlength="10" minlength="10" />
											</div>
											<div class="form-group">
												<label for="exampleInputEmail1">User role</label>
												<select name="role" class="form-control" id="branch" required="">
													<option value="">Select User Role</option>
													<option value="Registration">Registration</option>
													<option value="mezgeb">mezgeb</option>
													<option value="chilot">chilot</option>
													<option value="judge">judge</option>
													<option value="afesasem_re">afesasem_re</option>
													<option value="afesasem_mez">afesasem_mez</option>
													<option value="afesasem_chi">afesasem_chi</option>
													<option value="afesasem_jug">afesasem_jug</option>
													
													<!-- <option value="labratory">Labratorist</option> -->
												</select>
											</div>


										</div>
									</div>
									<div style="clear:both;"></div>
									<div class="modal-footer">
										<button name="update" class="btn btn-warning"><span class="glyphicon glyphicon-edit"></span> Click Here</button>
									</div>

								</form>



							</div><!-- /.box-body -->
						</div><!-- /.box -->

					</div>
				</section><!-- /.content -->
			</aside><!-- /.right-side -->
		</div><!-- ./wrapper -->
		<script src="../js/google.js" type="text/javascript"></script>
		<script type="text/javascript" language="javascript" src="../js/jquery.dataTables.js"></script>
		<script src="../js/bootstrap.min.js" type="text/javascript"></script>
		<script src="../js/app.js" type="text/javascript"></script>
		<script type="text/javascript">
			$(function() {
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
}
?>