<?php
session_start();
if (isset($_SESSION['kpadminserssession'])) {
	include '../db/dbcon.php';
?>
	<!DOCTYPE html>
	<html>

	<style>

* {
	margin: 0px !important;
	overflow-y: hidden;
}
		.body {
			overflow-x: hidden;
		}
		.box {
			margin: 0 auto;
       		max-width: 600px;
			padding-left: 20%;
		}
		.modal-content {
        overflow-x: auto; /* Prevent internal scrollbars if content is wide */
    }
	</style>
	<body class="skin-black">
		<?php include("top.php"); ?>
		<div class="wrapper row-offcanvas row-offcanvas-left">
			<?php include("side.php"); ?>
			<aside class="right-side">
				<section class="content-header">

					<h4 style="font-family: Geez Able;">
						<?php
						$user = $_SESSION['kpadminserssession'];
						$query1 = mysqli_query($dbcon, "select * from assetusers s join organizations o where s.asstusername='$user' and o.orglist=s.org ");
						$rec1 = mysqli_fetch_array($query1);
						// $orgname=$rec1['orgname']; 
						// echo $orgname;
						?>
						<small>&nbsp;&nbsp;መጠቃሚያ ስም ለመቀየር</small>
					</h4>
					<ol class="breadcrumb">
						<li><a href="home.php"><i class="fa fa-dashboard"></i> መነሻ</a></li>
					</ol>
				</section>
				<!-- Main content -->
				<section class="content">
				<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-sm-12">
							<div class="box">
								<div class="box-body table-responsive">

									<div class="modal-content">
										<!-- Modal Header -->
										<div class="modal-header">
											<h4 class="modal-title">የመጠቃሚያ ስም ለመቀየር</h4>
											<button type="button" class="close" data-dismiss="modal">X</button><br />
										</div>
										<!-- Modal body -->
										<div class="modal-body">
											<?php
											@$list = base64_decode($_REQUEST['AssetUList']);
											$date  = date('Y-m-d');
											if (isset($_POST['update'])) {
												$uname = mysqli_real_escape_string($dbcon, $_POST['uname']);
												$username = trim($uname);
												if (!preg_match("/^[a-zA-Z0-9]+$/", $username)) {
													echo "<script>alert('wrong input! ,Username should only contain english letters and numbers!');
location.replace('home.php')</script>";
													return;
												}
												if (strlen($username) < 10) {
													echo "<script>alert('wrong input! ,Username should contain at list 10 caracters!');
location.replace('home.php')</script>";
													return;
												}
												$que1 = "select * from assetusers where asstusername = '$username'";
												$result = mysqli_query($dbcon, $que1);
												$count1 = mysqli_num_rows($result);
												if ($count1 > 0) {
													echo "<script>alert('This Username is Exist, Please use another !');location.replace('home.php')</script>";
												} else {
													$results = mysqli_query($dbcon, "update assetusers set asstusername ='$username',date='$date' where AssetUList = '$list'");
													if ($results == TRUE)
														echo "<script>alert('Username Changed Sucessfully');location.replace('logout.php');</script>";
													else
														echo " <script> alert('Old Username is Not Changed!') location.replace('home.php');</script>";
												}
											}

											?>
											<form role="form" action="" method="post">
												<div class="box-body">

													<div class="form-group">
														<label for="exampleInputEmail1"> የመጠቃሚያ ስም</label>
														<input type="text" name="uname" placeholder="Old UserName" class="form-control" value="<?php echo htmlspecialchars($user); ?>" minlength="10">
													</div>


												</div><!-- /.box-body -->
												<center>
													<div style="clear:both;"></div>
													<div class="modal-footer">
														<button name="update" class="btn btn-primary"><span class="glyphicon glyphicon-edit"></span> ለመቀየር ይህንን ይጫኑ</button>
														<button class="btn btn-danger" type="button" data-dismiss="modal"><span class="glyphicon glyphicon-remove"></span> ይዝጉ</button>
													</div>
												</center>
											</form>
										</div>

										<!-- Modal footer -->



									</div>


								</div><!-- /.box-body -->
							</div><!-- /.box -->
							</div>
    </div>
</div>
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

		<script src="../serachfile/select.js"></script>

		<script>
			$(".country").select2({
				placeholder: "ይምረጡ",
				allowClear: true
			});
		</script>

		<script>
			$(document).ready(function() {

				// Datapicker 
				$(".datepicker").datepicker({
					"dateFormat": "yy-mm-dd",
					changeYear: true
				});
				// DataTable
				var dataTable = $('#empTable').DataTable({
					'processing': true,
					'serverSide': true,
					'serverMethod': 'post',
					'searching': true, // Set false to remove default Search Control
					'ajax': {
						'url': 'userlistss.php',
						'data': function(data) {
							// Read values
							//var from_date = $('#search_fromdate').val();
							var assettype = $('#assettype').val();

							// Append to data
							data.searchtype = assettype;

						}
					},
					'columns': [{
							data: 'AssetUName'
						},
						{
							data: 'position'
						},
						{
							data: 'phoneno'
						},
						{
							data: 'status'
						},
						{
							data: 'AssetUList'
						},
						{
							data: 'b'
						},
						{
							data: 'c'
						},
						{
							data: 'd'
						}
					]
				});
				// Search button
				$('#btn_search').click(function() {
					dataTable.draw();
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