<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "registral";

try {
    // Create connection
    $conn = new mysqli($servername, $username, $password, $database);

    // Check connection
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }

    // Set charset to UTF-8
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    // Handle connection errors
    echo "Connection failed: " . $e->getMessage();
    exit(); // Terminate script execution
}

if (isset($_POST["submit"])) {
    $Organization_name = $_POST['Organization_name'];
    $Organization_email = $_POST['Organization_email'];
    $Organization_Phone = $_POST['Organization_Phone'];
    $Wereda = $_POST['Wereda'];
    $House_No = $_POST['House_No'];
    $Masreaj = $_POST['Masreaj'];
    $Total_Page = $_POST['Total_Page'];
    $Date = $_POST['Date'];

    $sql = "INSERT INTO `client` (`Organization_name`, `Organization_email`, `Organization_Phone`, `Wereda`, `House_No`, `Masreaj`, `Total_Page`, `Date`) VALUES ('$Organization_name', '$Organization_email', '$Organization_Phone', '$Wereda', '$House_No', '$Masreaj', '$Total_Page', '$Date')";

    if ($conn->query($sql) === TRUE) {
        echo "Response submitted successfully";
        exit();
    } else {
        echo "<div class='alert alert-danger'>Failed: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bootstrap Form</title>
  <!-- Bootstrap CSS -->
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .content {
      margin-top: 20px;
    }
  </style>
</head>
<body>
  <div class="container mt-5">
        <form method="POST" action="client.php">
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="inputOrgName">Organization name</label>
                    <input type="text" class="form-control" id="inputOrgName" name="Organization_name" placeholder="Enter Organization name" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="inputEmail">Organization email</label>
                    <input type="email" class="form-control" id="inputEmail" name="Organization_email" placeholder="Enter Organization email" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="inputPhone">Organization Phone</label>
                    <input type="text" class="form-control" id="inputPhone" name="Organization_Phone" placeholder="Enter Organization Phone" required>
                </div>
            </div>
            <div class="form-group">
                <label for="inputWereda">Wereda</label>
                <input type="text" class="form-control" id="inputWereda" name="Wereda" placeholder="Enter Wereda" required>
            </div>
            <div class="form-group">
                <label for="inputHouseNo">House No</label>
                <input type="text" class="form-control" id="inputHouseNo" name="House_No" placeholder="Enter House No" required>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="inputMasreaj">Masreaj</label>
                    <input type="text" class="form-control" id="inputMasreaj" name="Masreaj" placeholder="Enter Masreaj" required>
                </div>
                <div class="form-group col-md-4">
                    <label for="inputTotalPage">Total Page</label>
                    <input type="text" class="form-control" id="inputTotalPage" name="Total_Page" placeholder="Enter Total Page" required>
                </div>
                <div class="form-group col-md-4">
                    <label for="inputDate">Date</label>
                    <input type="text" class="form-control" id="inputDate" name="Date" placeholder="Enter Date" required>
                </div>
            </div>
            <button type="submit" name="submit" class="btn btn-primary">Submit</button>
        </form>
  </div>
  <!-- Bootstrap JS, Popper.js, and jQuery -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
