<?php
include('connect.php');
include('header.php');


if (isset($_POST["submit"])) {
    $name = $_POST['name'];

    $sql = "INSERT INTO `judge` (`name`) VALUES ('$name')";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("msg=New record created successfully");
        exit();
    } else {
        echo "<div class='alert alert-danger'>Failed: " . mysqli_error($conn) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification Details</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        
       
        
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center">Notification Details</h2>
        <form action="" method="post">
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <button type="submit" name="submit" class="btn btn-primary btn-block">Submit</button>
        </form>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
