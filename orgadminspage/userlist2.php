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
						<p class="btn btn-primary" data-toggle="modal" data-target="#regpro">
							<span class="glyphicon glyphicon-plus"></span> Add New User
						</p>
						<?php
						$user = $_SESSION['kpadminserssession'];
						$query1 = mysqli_query($dbcon, "select * from assetusers s join organizations o where s.asstusername='$user' and o.orglist=s.org ");
						$rec1 = mysqli_fetch_array($query1);
						// $orgname = htmlspecialchars($rec1['orgname']);
						// $orgid = htmlspecialchars($rec1['org']);
						// echo $orgname;
						?>
					</h4>
					<ol class="breadcrumb">
						<li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
					</ol>
				</section>
				<!-- Main content -->
				<section class="content">
					<?php
					include("usernamereg.php");
					?>
					<div class="row">
						<div class="col-xs-12">
							<div class="box">
								<div class="box-body table-responsive">
									<table>
										<tr>

											<td style="width: 40%;">
												<select id='assettype' class="country">
													<?php
													$qu = "select phoneno,AssetUName FROM assetusers where userroletype !='syadmin' and userroletype !='orgadmins'";
													$result = mysqli_query($dbcon, $qu);
													echo "<option value=''>" . "select" . "</option>";
													while ($rows = mysqli_fetch_assoc(@$result)) {
														echo '<option value="' . htmlspecialchars($rows["phoneno"]) . '">' . $rows["phoneno"] . ' (' . $rows["AssetUName"] . ')' . '</option>';
													}
													?>
												</select>
											</td>


											<td>
												<input type='button' id="btn_search" value="Search">
											</td>
										</tr>
									</table>
									<br />
									<!-- Table -->
									<table id='empTable' class='display dataTable'>
										<thead>
											<tr>
												<th>Full Name</th>
												<th>Possition</th>
												<th>Phone Number</th>
												<th>Status</th>
												<th>Edit</th>
												<th>Reset</th>
												<th>Deny</th>
												<th>Allow</th>


											</tr>
										</thead>



									</table>
								</div><!-- /.box-body -->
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

		<script src="../serachfile/select.js"></script>

		<script>
			$(".country").select2({
				placeholder: "Select",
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