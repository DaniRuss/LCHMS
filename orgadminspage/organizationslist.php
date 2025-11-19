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
					<h4 style="font-family: geez able">
						<p class="btn btn-primary" data-toggle="modal" data-target="#regmodel">
							<span class="glyphicon glyphicon-plus"></span> Add Branch
						</p>

						<!-- CMIS -->
						<small> Branch List</small>
					</h4>
					<ol class="breadcrumb">
						<li><a href="home.php"><i class="fa fa-dashboard"></i>Home</a></li>
					</ol>
				</section>
				<!-- Main content -->
				<section class="content">
					<?php
					include("saveoffice.php");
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
													$qu = "select * FROM organizations";
													$result = mysqli_query($dbcon, $qu);
													echo "<option value=''>" . " Select" . "</option>";
													while ($rows = mysqli_fetch_assoc(@$result)) {
														echo '<option value="' . $rows["orglist"] . '">' . $rows["orgname"] . '</option>';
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

									<table id='empTable' class='display dataTable'>
										<thead>
											<tr>
												<th style="width:35%;">Branch name</th>
												<th style="width:20%;">Branch Code </th>
												<th style="width:15%;">Date</th>
												<th style="width:10%;">Edit</th>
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
						'url': 'orgss.php',
						'data': function(data) {
							// Read values
							//var from_date = $('#search_fromdate').val();
							var assettype = $('#assettype').val();

							// Append to data
							data.searchtype = assettype;

						}
					},
					'columns': [{
							data: 'orgname'
						},
						{
							data: 'orgcode'
						},
						{
							data: 'date'
						},
						{
							data: 'orglist'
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