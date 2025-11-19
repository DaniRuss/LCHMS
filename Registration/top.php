<?php
include ('../db/dbcon.php');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$notification_data = [];
// Fetch user information
$user = $_SESSION['storesession'];
$user_query = mysqli_query($dbcon, "SELECT * FROM assetusers WHERE asstusername='$user'");
$user_data = mysqli_fetch_array($user_query);
$ulist = $user_data['AssetUList'];
$name = $user_data['AssetUName'];
$position = $user_data['position'];
$date = $user_data['date'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <title>Header Example</title>
    <style>
        .body {
            background-color: #f0ead6 !important;
        }

        /* Custom style for the top navbar */
        .navbar-custom {
            background-color: #004d7a;
        }
    </style>
</head>

<body>
<header class="header">
    
    <nav class="navbar navbar-expand-lg navbar-custom">
        <a href="#" class="navbar-brand sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Toggle</span>
            <span class="navbar-toggler-icon"></span>
        </a>
        <div class="collapse navbar-collapse">


            <ul class="navbar-nav ml-auto">
                <!-- User Account Dropdown -->
                </li>
            <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="fas fa-user"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
              <!-- User Info -->
              <div class="dropdown-item user-header">
                <p>
                  <?php
                  echo "Name : $name <br/>";
                  echo "Position : $position <br/>";
                  echo "<small>Registration Date : $date</small>";
                  ?>
                </p>
              </div>
              <div class="dropdown-divider"></div>
              <!-- User Actions -->
              <div class="dropdown-item">
                <button class="btn btn-info btn-block">
                  <span class="fa fa-edit"></span>
                  <?php
                  echo '<a href="changeusername.php?AssetUList=' . base64_encode($ulist) . '"> Change Username </a>';
                  ?>
                </button><br/>
                <a class="btn btn-info btn-block" href="changepassword.php?AssetUList=<?php echo base64_encode($ulist); ?>">
            <span class="fa fa-edit"></span> Change password
          </a><br/>
                <a href="..\index.php" class="btn btn-warning btn-block">
                  <span class="fa fa-lock"></span> Logout
                </a>
              </div>
            </div>
          </li>
            </ul>
        </div>
        <a class="navbar-brand" href="ddd.php">
              <i class="fas fa-home"></i>
            </a>
    </nav>
</header>

<!-- Include Bootstrap and jQuery scripts -->

</body>
</html>
