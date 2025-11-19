<?php
session_start();
if (isset($_SESSION['kpadminserssession'])) {
	include '../db/dbcon.php';
?>
	<!DOCTYPE html>
	<html>
	<?php include("../link2/csslink2.php"); ?>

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
						<small> User List</small>
					</h4>
					<ol class="breadcrumb">
						<li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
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
									<table id='dd' class="table table-bordered table-striped">
										<thead>
											<tr>
												<th style="width:25%;">Branch Name</th>
												<th style="width:20%;">Regby</th>
												<th style="width:20%;">Date</th>
												<th style="width:10%;">Edit</th>
											</tr>
										</thead>
										<tbody>
											<?php
											$query = mysqli_query($dbcon, "SELECT * FROM `organizations`") or die(mysqli_error());
											while ($file = mysqli_fetch_array($query)) {
											?>
												<tr>
													<td><?php echo $file['orgname'] ?></td>
													<td><?php echo $file['registredby'] ?></td>
													<td><?php echo $file['date'] ?></td>
													<td style="width: 10%;">
														<button class="btn btn-warning" data-toggle="modal" type="button" data-target="#update<?php echo $file['orglist'] ?>">
															<span class="glyphicon glyphicon-edit"></span> Edit </button>
													</td>
												</tr>
											<?php
												include 'regupdate.php';
											}
											?>
										</tbody>
									</table>
								</div><!-- /.box-body -->
							</div><!-- /.box -->
						</div>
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
				$("#dd").dataTable();
				$('#cc').dataTable({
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