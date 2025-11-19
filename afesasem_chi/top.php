<?php
include("../db/dbcon.php");



// Check if a session is already started before calling session_start()
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}

$user = $_SESSION['kpadminserssession'];
$user_query = mysqli_query($dbcon, "SELECT * FROM assetusers WHERE asstusername='$user'");
$user_data = mysqli_fetch_array($user_query);
$ulist = $user_data['AssetUList'];
$name = $user_data['AssetUName'];
$position = $user_data['position'];
$date = $user_data['date'];

// Fetch notification details if an ID is set
$notification_data = [];
if (isset($_GET['notification_id'])) {
    $notification_id = intval($_GET['notification_id']);
    

    
    // Fetch notification details
    $sql_fetch_notification = "SELECT * FROM afesasem_re WHERE id = $notification_id";
    $result = $dbcon->query($sql_fetch_notification);
    if ($result->num_rows > 0) {
        $notification_data = $result->fetch_assoc();
        echo json_encode($notification_data);
        exit;
    } else {
        echo json_encode(["error" => "Notification not found"]);
        exit;
    }
}

// Query to fetch notification items
$query = mysqli_query($dbcon, "SELECT id, type, Enter_Task FROM afesasem_re WHERE comment_status = 1");

// Get the count of unread notifications
$unread_notification_count = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Justice Bureau</title>
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f3f3f3;
      margin: 0;
      padding: 10;
      height: 1000px !important;
    }

    .navbar {
      background-color: #004d7a;
      margin-bottom: 20px;
      margin-left: 228px;
      height: 60px !important;
      padding-left: 40px !important;
      overflow: visible;
    }

    .navbar-brand {
      color: #fff;
    }

    .navbar-brand:hover {
      color: #fff;
    }

    .navbar-nav .nav-link {
      color: #fff;
    }

    .navbar-nav .nav-link:hover {
      color: #fff;
    }

    .container {
      margin: 20px;
      max-width: 100%;
      margin-left: 20px;
      margin-right: 20px;
    }

    @media (min-width: 20px) {
      .content {
        margin-left: 20px;
        margin-right: 20px;
      }
    }

    .navbar-nav .nav-item .fa {
      font-size: 20px;
      color: #fff;
      margin-right: 8px;
    }

    .navbar-nav .nav-item .fa:hover {
      color: #ccc; /* Change to a lighter color when hovered */
    }

    .navbar-right {
      display: flex;
      align-items: center;
    }

    .dropdown.user.user-menu > a {
      color: #fff; /* Text color for the user menu link */
      display: flex;
      align-items: center;
    }

    .dropdown.user.user-menu > a:hover {
      color: #ccc; /* Text color on hover */
    }

    .dropdown.user.user-menu .dropdown-menu {
      background-color: #004d7a; /* Background color for the dropdown menu */
      border: none;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      width: 200px;
      height: auto;
    }

    .dropdown.user.user-menu .dropdown-menu li.user-header {
      background-color: #005a8c; /* Background color for the user header */
      color: #fff; /* Text color for the user header */
    }

    .dropdown.user.user-menu .dropdown-menu li.user-header p {
      margin: 0;
      font-size: 14px;
    }

    .dropdown.user.user-menu .dropdown-menu li.user-footer {
      margin-top: 10px;
    }

    .dropdown.user.user-menu .dropdown-menu li.user-footer .btn {
      color: #004d7a; /* Button text color */
      background-color: #fff; /* Button background color */
      border: 1px solid #004d7a; /* Button border color */
    }

    .dropdown.user.user-menu .dropdown-menu li.user-footer .btn:hover {
      color: #fff; /* Button text color on hover */
      background-color: #004d7a; /* Button background color on hover */
    }

    .dropdown.user.user-menu .dropdown-menu li.user-footer a {
      color: #004d7a; /* Link color */
    }

    .dropdown.user.user-menu .dropdown-menu li.user-footer a:hover {
      color: #fff; /* Link color on hover */
    }

    .user-footer .pull-left, .user-footer .pull-right {
      width: 48%;
    }

    .user-footer .pull-left {
      float: left;
      text-align: left;
    }

    .user-footer .pull-right {
      float: right;
      text-align: right;
    }

    .dropdown-menu {
      left: auto;
      right: 0;
    }

    .user-header {
      background-color: #004d7a;
      color: #fff;
      padding: 10px;
      text-align: center;
    }

    .user-footer {
      background-color: #f3f3f3;
      padding: 10px;
    }

    .user-footer .btn {
      width: 100%;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <a class="navbar-brand" href="dashboard.php">Justice Bureau</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
          <!-- Notification icon -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="notifications.php" id="navbarDropdown" role="button" aria-haspopup="true" aria-expanded="false">
              <i class="fas fa-bell"></i> <!-- Font Awesome bell icon -->
              <span class="notification-badge badge badge-danger"><?php echo $unread_notification_count; ?></span>
            </a>
          </li>
          <a class="navbar-brand" href="home.php">
              <i class="fas fa-home"></i>
          </a>

        </ul>
        <div class="navbar-right">
          <ul class="nav navbar-nav">
            <!-- User Account Dropdown -->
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
      </div>
    </div>
  </nav>

  <!-- Modal for displaying notification details -->
  <div class="modal fade" id="notificationModal" tabindex="-1" role="dialog" aria-labelledby="notificationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="notificationModalLabel">Notification Details</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body" id="notificationDetails">
          <!-- Content will be loaded here via AJAX -->
        </div>
      </div>
    </div>
  </div>

  <div class="container">
    <div class="content">
      <!-- Your content here -->
    </div>
  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script>
    $(document).ready(function() {
      $('.notification-item').on('click', function() {
        var notificationId = $(this).data('id');
        
        // Show the modal
        $('#notificationModal').modal('show');
        
        // Load notification details via AJAX
        $.ajax({
          url: '',
          type: 'GET',
          data: { notification_id: notificationId },
          success: function(response) {
            var data = JSON.parse(response);
            if (data.error) {
              $('#notificationDetails').html('<p>' + data.error + '</p>');
            } else {
              var content = '<p>Type: ' + data.type + '</p>' +
                            '<p>Task: ' + data.Enter_Task + '</p>';
              $('#notificationDetails').html(content);
            }
          },
          error: function() {
            $('#notificationDetails').html('<p>An error occurred while fetching the notification.</p>');
          }
        });
      });
    });
  </script>
</body>
</html>
