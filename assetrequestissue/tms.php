<?php
// Fetch distinct categories from the database
$query = "SELECT DISTINCT category_name FROM lablist";
$result = mysqli_query($dbcon, $query);
$categories = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<?php foreach ($categories as $category): ?>
    <div class="form-group">
        <label for="exampleInputEmail1"><?= strtoupper($category['category_name']) ?></label>
        <select name="labnames[<?= $category['category_name'] ?>][]" id="field" multiple multiselect-search="true" multiselect-select-all="true" multiselect-max-items="50" onchange="console.log(this.selectedOptions)" required="">
            <?php
            // Fetch lab names for the current category
            $categoryName = $category['category_name'];
            $labQuery = "SELECT * FROM lablist WHERE category_name = '$categoryName'";
            $labResult = mysqli_query($dbcon, $labQuery);
            while ($labRow = mysqli_fetch_assoc($labResult)) {
                echo '<option value="' . htmlspecialchars($labRow["lablistname"]) . '">' . $labRow["lablistname"] . '</option>';
            }
            ?>
        </select>
    </div>
<?php endforeach; ?>

<div class="form-group">
    <label for="exampleInputEmail1">&nbsp;&nbsp; REMARK</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    <input type="text" name="reason" style="width: 60%;height: 33px;" required="" placeholder="Patient Transfer Description">
    <input type="submit" name="Reject" class="btn btn-primary" value="Click Here">
</div>
<?php
// Fetch distinct categories from the database
$query = "SELECT DISTINCT category_name FROM lablist";
$result = mysqli_query($dbcon, $query);
$categories = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<?php foreach ($categories as $category): ?>
    <div class="form-group">
        <label for="exampleInputEmail1"><?= strtoupper($category['category_name']) ?></label>
        <select name="labnames[<?= $category['category_name'] ?>][]" id="field" multiple multiselect-search="true" multiselect-select-all="true" multiselect-max-items="50" onchange="console.log(this.selectedOptions)" required="">
            <?php
            // Fetch lab names for the current category
            $categoryName = $category['category_name'];
            $labQuery = "SELECT * FROM lablist WHERE category_name = '$categoryName'";
            $labResult = mysqli_query($dbcon, $labQuery);
            while ($labRow = mysqli_fetch_assoc($labResult)) {
                echo '<option value="' . htmlspecialchars($labRow["lablistname"]) . '">' . $labRow["lablistname"] . '</option>';
            }
            ?>
        </select>
    </div>
<?php endforeach; ?>

<div class="form-group">
    <label for="exampleInputEmail1">&nbsp;&nbsp; REMARK</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    <input type="text" name="reason" style="width: 60%;height: 33px;" required="" placeholder="Patient Transfer Description">
    <input type="submit" name="Reject" class="btn btn-primary" value="Click Here">
</div>

<?php
// Fetch distinct categories from the database
$query = "SELECT DISTINCT c.category_id, c.category_name FROM categories c
          JOIN lablist l ON c.category_id = l.category_id";
$result = mysqli_query($dbcon, $query);
$categories = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<?php foreach ($categories as $category): ?>
    <div class="form-group">
        <label for="exampleInputEmail1"><?= strtoupper($category['category_name']) ?></label>
        <select name="labnames[<?= $category['category_name'] ?>][]" id="field" multiple multiselect-search="true" multiselect-select-all="true" multiselect-max-items="50" onchange="console.log(this.selectedOptions)" required="">
            <?php
            // Fetch lab names for the current category
            $categoryId = $category['category_id'];
            $labQuery = "SELECT * FROM lablist WHERE category_id = $categoryId";
            $labResult = mysqli_query($dbcon, $labQuery);
            while ($labRow = mysqli_fetch_assoc($labResult)) {
                echo '<option value="' . htmlspecialchars($labRow["lablistname"]) . '">' . $labRow["lablistname"] . '</option>';
            }
            ?>
        </select>
    </div>
<?php endforeach; ?>

<div class="form-group">
    <label for="exampleInputEmail1">&nbsp;&nbsp; REMARK</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    <input type="text" name="reason" style="width: 60%;height: 33px;" required="" placeholder="Patient Transfer Description">
    <input type="submit" name="Reject" class="btn btn-primary" value="Click Here">
</div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Assuming you have a connection established ($dbcon)

    // Fetch and sanitize the posted data
    $labnames = $_POST['labnames'] ?? [];
    $reason = mysqli_real_escape_string($dbcon, $_POST['reason']);

    // Insert into the target table (replace 'your_target_table' with the actual table name)
    $insertQuery = "INSERT INTO your_target_table (category_name, lablistname, reason) VALUES ";

    foreach ($labnames as $category => $selectedLabNames) {
        foreach ($selectedLabNames as $labName) {
            $insertQuery .= "('$category', '$labName', '$reason'),";
        }
    }

    // Remove the trailing comma and execute the query
    $insertQuery = rtrim($insertQuery, ',');
    mysqli_query($dbcon, $insertQuery);

    // Add any additional logic or redirection after the insertion
    // For example, redirect the user to a success page
    header("Location: success.php");
    exit();
}
?>
<?php
// Assuming you have a connection established ($dbcon)

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Fetch and sanitize the posted data
    $labnames = $_POST['labnames'] ?? [];
    $reason = mysqli_real_escape_string($dbcon, $_POST['reason']);

    // Insert into the target table (replace 'your_target_table' with the actual table name)
    $insertQuery = "INSERT INTO your_target_table (labtypelist, lablistname, reason) VALUES ";

    foreach ($labnames as $category => $selectedLabNames) {
        foreach ($selectedLabNames as $labName) {
            $insertQuery .= "('$category', '$labName', '$reason'),";
        }
    }

    // Remove the trailing comma and execute the query
    $insertQuery = rtrim($insertQuery, ',');
    mysqli_query($dbcon, $insertQuery);

    // Add any additional logic or redirection after the insertion
    // For example, redirect the user to a success page
    header("Location: success.php");
    exit();
}
?>

<!-- Your HTML form goes here -->
<form method="post" action="">
    <!-- ... (your form fields) ... -->

    <label for="exampleInputEmail1">&nbsp;&nbsp; REMARK</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    <input type="text" name="reason" style="width: 60%; height: 33px;" required="" placeholder="Patient Transfer Description">

    <input type="submit" name="Reject" class="btn btn-primary" value="Click Here">
</form>
<?php
include '../db/dbcon.php';
session_start();
$user = $_SESSION['kpadminserssession'];
$query1 = mysqli_query($dbcon, "SELECT * FROM assetusers WHERE asstusername='$user'");
$rec1 = mysqli_fetch_array($query1);
$ulist = $rec1['AssetUList'];
$orgid = $rec1['org'];
$date = mysqli_real_escape_string($dbcon, date('Y-m-d'));

if (isset($_POST['Reject'])) {
    $patienthistorylist = htmlspecialchars(trim(mysqli_real_escape_string($dbcon, $_POST['patienthistorylist'])));
    $transferlist = htmlspecialchars(trim(mysqli_real_escape_string($dbcon, $_POST['transferlist'])));
    $rno = htmlspecialchars(trim(mysqli_real_escape_string($dbcon, $_POST['patientlist'])));
    $aseetlist = htmlspecialchars(trim(mysqli_real_escape_string($dbcon, $_POST['mnumber'])));
    $name = htmlspecialchars(trim(mysqli_real_escape_string($dbcon, $_POST['name'])));
    $gender = htmlspecialchars(trim(mysqli_real_escape_string($dbcon, $_POST['gender'])));
    $dobrith = htmlspecialchars(trim(mysqli_real_escape_string($dbcon, $_POST['dobrith'])));
    $reason = htmlspecialchars(trim(mysqli_real_escape_string($dbcon, $_POST['reason'])));
    $halabnames = $_POST['labnames'] ?? [];

    $reciver = htmlspecialchars(trim(mysqli_real_escape_string($dbcon, $_POST['userlist'])));
    $query = "INSERT INTO ptransferlist(patientlist, mnumber, name, gender, dobrith, status, trasferedby, recivedby, date) VALUES ('$rno','$aseetlist','$name','$gender','$dobrith','first','$ulist','$reciver','$date')";
    $result = mysqli_query($dbcon, $query) or die(mysqli_error($dbcon));

    foreach ($halabnames as $category => $selectedLabNames) {
        foreach ($selectedLabNames as $labName) {
            $query1 = "INSERT INTO patienthistory(patientlist, mnumber, name, gender, dobrith, transferedby, recivedby, labtypelist, lablistname, stlablist, prlablist, urlablist, chlablist, bclablist, remark, status, date)
                        VALUES ('$rno','$aseetlist','$name','$gender','$dobrith','$ulist','$reciver','$category','$labName','','','','','$reason','first','$date')";
            $result1 = mysqli_query($dbcon, $query1) or die(mysqli_error($dbcon));
        }
    }

    mysqli_query($dbcon, "UPDATE ptransferlist SET status='tresftolab' WHERE transferlist='$transferlist'");

    if ($result == true) {
        echo "<script>alert('Request Successful!');location.replace('requestquestions.php')</script>";
    } else {
        echo "<script>alert('Request Not Successful. Try Again!');location.replace('requestquestions.php');</script>";
    }
}
?>

<?php
include '../db/dbcon.php';

// Retrieve ptransferlist data
$queryPTransfer = "SELECT * FROM ptransferlist";
$resultPTransfer = mysqli_query($dbcon, $queryPTransfer);
$pTransferData = mysqli_fetch_all($resultPTransfer, MYSQLI_ASSOC);

// Retrieve patienthistory data
$queryPatientHistory = "SELECT * FROM patienthistory";
$resultPatientHistory = mysqli_query($dbcon, $queryPatientHistory);
$patientHistoryData = mysqli_fetch_all($resultPatientHistory, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Retrieval</title>
</head>
<body>
    <h2>ptransferlist Data</h2>
    <table border="1">
        <thead>
            <tr>
                <th>Patient List</th>
                <th>M Number</th>
                <!-- Add other columns as needed -->
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pTransferData as $row): ?>
                <tr>
                    <td><?php echo $row['patientlist']; ?></td>
                    <td><?php echo $row['mnumber']; ?></td>
                    <!-- Add other columns as needed -->
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>patienthistory Data</h2>
    <table border="1">
        <thead>
            <tr>
                <th>Patient List</th>
                <th>M Number</th>
                <!-- Add other columns as needed -->
            </tr>
        </thead>
        <tbody>
            <?php foreach ($patientHistoryData as $row): ?>
                <tr>
                    <td><?php echo $row['patientlist']; ?></td>
                    <td><?php echo $row['mnumber']; ?></td>
                    <!-- Add other columns as needed -->
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

<?php
include '../db/dbcon.php';
session_start();

if (isset($_SESSION['kpadminserssession'])) {
    $user = $_SESSION['kpadminserssession'];

    $query1 = mysqli_query($dbcon, "SELECT * FROM assetusers WHERE asstusername='$user'");
    $rec1 = mysqli_fetch_array($query1);
    $ulist = $rec1['AssetUList'];
    $orgid = $rec1['org'];
    $date = mysqli_real_escape_string($dbcon, date('Y-m-d'));

    $labCategoriesQuery = "SELECT DISTINCT c.labtypelist, c.labname FROM labtype c JOIN lablist l ON c.labtypelist = l.labtypelist";
    $labCategoriesResult = mysqli_query($dbcon, $labCategoriesQuery);
    $labCategories = mysqli_fetch_all($labCategoriesResult, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
    <?php include("../link/csslink.php"); ?>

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
                        $adminname = $rec1['AssetUName'];
                        $adposition = $rec1['position'];
                        $offices = $rec1['org'];
                        $date = mysqli_real_escape_string($dbcon, date('Y-m-d'));
                        $query1 = mysqli_query($dbcon, "select orglist,orgname from organizations where orglist='$offices'");
                        $user_data = mysqli_fetch_array($query1);
                        $orgname = $user_data['orgname'];
                        echo $orgname;
                        ?>
                        <small> List of Questions </small>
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
                                <div class="box-body table-responsive" style="width: 100%; overflow-x: auto;">
                                    <?php foreach ($labCategories as $labCategory): ?>
                                        <h3><?= strtoupper($labCategory['labname']) ?></h3>
                                        <table class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th style="width: 20%">Lab List Name</th>
                                                    <!-- Add other columns as needed -->
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $categoryId = $labCategory['labtypelist'];
                                                $labListQuery = "SELECT * FROM lablist WHERE labtypelist = $categoryId";
                                                $labListResult = mysqli_query($dbcon, $labListQuery);
                                                while ($labListRow = mysqli_fetch_assoc($labListResult)) {
                                                    echo '<tr>';
                                                    echo '<td>' . htmlspecialchars($labListRow["lablistname"]) . '</td>';
                                                    // Add other cells based on your table structure
                                                    echo '</tr>';
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    <?php endforeach; ?>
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
            $(function () {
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

<?php
session_start();

if (isset($_SESSION['kpadminserssession'])) {
    include '../db/dbcon.php';
    ?>

    <!DOCTYPE html>
    <html>

    <?php include("../link/csslink.php"); ?>

    <body class="skin-black">
        <?php include("top.php"); ?>
        <div class="wrapper row-offcanvas row-offcanvas-left">
            <?php include("side.php"); ?>

            <aside class="right-side">

                <section class="content-header">
                    <h4 style="font-family: geez able;">
                        <?php
                        $user = $_SESSION['kpadminserssession'];
                        $query1 = mysqli_query($dbcon, "select * from assetusers where asstusername='$user'");
                        $rec1 = mysqli_fetch_array($query1);
                        $offices = $rec1['org'];

                        $query1 = mysqli_query($dbcon, "select orglist,orgname from organizations where orglist='$offices'");
                        $user_data = mysqli_fetch_array($query1);
                        $orgname = $user_data['orgname'];
                        echo $orgname;
                        ?>

                        <small style="color:#28254e;font-family: times new roman;">Lab Result</small>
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
                                <div class="box-body table-responsive">
                                    <?php
                                    $rno = base64_decode($_REQUEST['patientlist']);
                                    $queryr = mysqli_query($dbcon, "SELECT * FROM labresult WHERE patientlist='$rno '") or die(mysqli_error($dbcon));
                                    $file1 = mysqli_fetch_array($queryr);

                                    if ($file1) {
                                        $patientlist = $file1['patientlist'];
                                        $rno = $file1['cardnum'];
                                        $name = $file1['name'];
                                        $gender = $file1['sex'];
                                        $dobrith = $file1['dobrith'];
                                        $age = number_format((strtotime(date('Y-m-d')) - strtotime($file1['dobrith'])) / (31536000), 2);
                                        $date = $file1['date'];
                                        $remark = $file1['remark'];

                                        // Print patient information
                                        echo "<h4>Date : " . $date . " &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</h4><h4>Card Number ፡ " . $rno . "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</h4><h4> Patient Name ፡ " . $name . "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</h4><h4>Gender ፡" . $gender . "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</h4>
                                            <h4>Age ፡" . $age . "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</h4><h4>Remark ፡" . $remark;
                                        echo '</h4><br/><br/>';
                                    ?>
                                        <br/><br/>
                                        <p>
                                            <h4>
                                                <tr>
                                                    <th style="width: 7%;">No.</th>
                                                    <th style="width: 30%">Labratory Type</th>
                                                    <th style="width: 30%">Lab Request</th>
                                                    <th style="width: 30%">Lab Result</th>
                                                </tr>
                                            </h4>
                                        </p>
                                        <tbody>
                                            <?php
                                            $rno = base64_decode($_REQUEST['patientlist']);
                                            $query = mysqli_query($dbcon, "SELECT * FROM labresult WHERE patientlist = '$rno'") or die(mysqli_error());
                                            $c = 0;
                                            while ($file = mysqli_fetch_array($query)) {
                                                $c++;
                                            ?>
                                                <tr>
                                                    <td>
                                                        <?php echo $c; ?>
                                                    </td>
                                                    <?php
                                                    $labrequest = $file['labrequest'];
                                                    $queryny = mysqli_query($dbcon, "SELECT lablistname FROM lablist WHERE lablist = '$labrequest'");
                                                    $filenn = mysqli_fetch_array($queryny);
                                                    $labrequest = $filenn['lablistname'];

                                                    $labtypelist = $file['labtypelist'];
                                                    $queryny1 = mysqli_query($dbcon, "SELECT labname FROM labtype WHERE labtypelist = '$labtypelist'");
                                                    $filennn = mysqli_fetch_array($queryny1);
                                                    $labname = $filennn['labname'];

                                                    $labresult = $file['labresult'];
                                                    ?>
                                                    <td>
                                                        <?php echo $labname; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $labrequest; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $labresult; ?>
                                                    </td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </tbody>
                                </div><!-- /.box-body -->
                            </div><!-- /.box -->
                        </div>
                    </div>
                </section><!-- /.content -->
            </aside><!-- /.right-side -->
        </div><!-- ./wrapper -->

        <script src="../js/google.js" type="text/javascript"></script>
        <script type="text/javascript" language="javascript" src="../js/jqdt.js"></script>
        <script src="../js/bootstrap.min.js" type="text/javascript"></script>
        <script src="../js/app.js" type="text/javascript"></script>
        <script src="../js/dtboot.js" type="text/javascript"></script>
        <script src="../js/multiselectdn.js" type="text/javascript"></script>
        <script type="text/javascript" language="javascript">
            $(document).ready(function () {
                var dataTable = $('#example1').DataTable({
                    "processing": true,
                    "serverSide": true,
                    "ajax": {
                        url: "catsearch.php", // json datasource
                        type: "post", // method  , by default get
                    }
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


<?php
session_start();
if (isset($_SESSION['kpadminserssession'])) {
    include '../db/dbcon.php';
    ?>
    <!DOCTYPE html>
    <html>
    <?php include("../link/csslink.php"); ?>

    <body class="skin-black">
        <?php include("top.php"); ?>
        <div class="wrapper row-offcanvas row-offcanvas-left">
            <?php include("side.php"); ?>
            <aside class="right-side">
                <section class="content-header">
                    <h4 style="font-family: geez able;">
                        <?php
                        $user = $_SESSION['kpadminserssession'];
                        $query1 = mysqli_query($dbcon, "select * from assetusers where asstusername='$user'");
                        $rec1 = mysqli_fetch_array($query1);
                        $offices = $rec1['org'];

                        $query1 = mysqli_query($dbcon, "select orglist,orgname from organizations where orglist='$offices'");
                        $user_data = mysqli_fetch_array($query1);
                        $orgname = $user_data['orgname'];
                        echo $orgname;
                        ?>

                        <small style="color:#28254e;font-family: times new roman;">Lab Result</small>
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
                                <div class="box-body table-responsive">
                                    <?php
                                    // Assuming the form is submitted using POST method
                                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                                        // Access the selected lab names from the form submission
                                        $selectedLabNames = $_POST['labnames'] ?? [];

                                        // Loop through the selected lab names
                                        foreach ($selectedLabNames as $labType => $selectedLabs) {
                                            echo "<h4>Lab Type: " . strtoupper($labType) . "</h4>";

                                            // Fetch and display details for the selected labs in this category
                                            foreach ($selectedLabs as $selectedLab) {
                                                $labQuery = "SELECT * FROM labresult WHERE lablistname = '$selectedLab'";
                                                $labResult = mysqli_query($dbcon, $labQuery);
                                                $labDetails = mysqli_fetch_assoc($labResult);

                                                // Display lab details
                                                if ($labDetails) {
                                                    echo "<p>Lab Name: " . $labDetails['lablistname'] . "</p>";
                                                    // Add more details as needed
                                                } else {
                                                    echo "<p>No details available for Lab Name: " . $selectedLab . "</p>";
                                                }
                                            }

                                            echo "<hr>";
                                        }
                                    }
                                    ?>
                                </div><!-- /.box-body -->
                            </div><!-- /.box -->
                        </div>
                    </div>
                </section><!-- /.content -->
            </aside><!-- /.right-side -->
        </div><!-- ./wrapper -->
        <script src="../js/google.js" type="text/javascript"></script>
        <script type="text/javascript" language="javascript" src="../js/jqdt.js"></script>
        <script src="../js/bootstrap.min.js" type="text/javascript"></script>
        <script src="../js/app.js" type="text/javascript"></script>
        <script src="../js/dtboot.js" type="text/javascript"></script>
        <script src="../js/multiselectdn.js" type="text/javascript"></script>
        <script type="text/javascript" language="javascript">
            $(document).ready(function() {
                var dataTable = $('#example1').DataTable({
                    "processing": true,
                    "serverSide": true,
                    "ajax": {
                        url: "catsearch.php", // json datasource
                        type: "post", // method  , by default get
                    }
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
<?php

$labResultsQuery = mysqli_query($dbcon, "SELECT * FROM labresult WHERE patientlist='$rno'") or die(mysqli_error($dbcon));

// Fetch patient information
$file1 = mysqli_fetch_array($labResultsQuery);
if ($file1) {
    // Print patient information

    // Display lab results
    while ($file = mysqli_fetch_array($labResultsQuery)) {
        // Display lab result details
    }
}


while ($file = mysqli_fetch_array($labResultsQuery)) {
    $labrequestt = $file['labrequest'];
    $labresult = $file['labresult'];

    // Fetch additional information
    $labInfoQuery = mysqli_query($dbcon, "SELECT labtypelist, lablistname FROM lablist WHERE lablist = '$labrequestt'");
    $labInfo = mysqli_fetch_array($labInfoQuery);

    $labtypelist = $labInfo['labtypelist'];
    $labrequest = $labInfo['lablistname'];

    $labTypeQuery = mysqli_query($dbcon, "SELECT labname FROM labtype WHERE labtypelist = '$labtypelist'");
    $labTypeInfo = mysqli_fetch_array($labTypeQuery);
    $labname = $labTypeInfo['labname'];

    // Display the information
    ?>
    <?php
    <tr>
        <td><?php echo $c; ?></td>
        <td><?php echo $labname; ?></td>
        <td><?php echo $labrequest; ?></td>
        <td><?php echo $labresult; ?></td>
    </tr>
}?>
