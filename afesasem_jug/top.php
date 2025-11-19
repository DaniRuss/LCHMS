<?php
include("../db/dbcon.php");

// Check if a session is already started before calling session_start()
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$notification_data = [];
// Fetch user information
$user = $_SESSION['kpadminserssession'];
$user_query = mysqli_query($dbcon, "SELECT * FROM assetusers WHERE asstusername='$user'");
$user_data = mysqli_fetch_array($user_query);
$ulist = $user_data['AssetUList'];
$name = $user_data['AssetUName'];
$position = $user_data['position'];
$date = $user_data['date'];

if (isset($_GET['id'])) { // Changed from 'notification_id' to 'id'
  $notification_id = $_GET['id'];
  
  // Fetch notification details
  $sql_fetch_notification = "SELECT case_no, notification_id, time FROM afesasem_mez WHERE notification_id = ?"; // Use notification_id here
  $stmt = $dbcon->prepare($sql_fetch_notification);
  $stmt->bind_param("i", $notification_id);
  $stmt->execute();
  $result = $stmt->get_result();
  if ($result->num_rows > 0) {
    $notification_data = $result->fetch_assoc();
    
    if (!empty($notification_data['notification_id'])) {
        // Fetch abatuta details including PDF data
        $abatuta_id = $notification_data['notification_id'];
        $sql_fetch_abatuta = "SELECT amelkach, amelkach_father, teteri, enter_task, pdf FROM afesasem_re WHERE id = ?";
        $stmt_abatuta = $dbcon->prepare($sql_fetch_abatuta);
        $stmt_abatuta->bind_param("i", $abatuta_id);
        $stmt_abatuta->execute();
        $result_abatuta = $stmt_abatuta->get_result();
        
        if ($result_abatuta->num_rows > 0) {
            $abatuta_data = $result_abatuta->fetch_assoc();
        } else {
            echo "No related abatuta data found.";
        }
    } else {
        echo "No valid notification_id found.";
    }
} else {
    echo "No notification found with the provided ID.";
}
} else {
// echo "No notification ID provided.";
}
// Initialize unread_notification_count with a default value
$unread_notification_count = 0;

// Query to fetch notification items
$query = mysqli_query($dbcon, "SELECT id, case_no, stage_of_case FROM afesasem_mez WHERE comment_status = 1 AND time IS NOT NULL AND time != ''");

if ($query) {
    $unread_notification_count = mysqli_num_rows($query);
} else {
    echo "Error: " . mysqli_error($dbcon);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Justice Bureau Notifications</title>
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <style>
    
     .custom-navbar {
        background-color: #004d7a !important;
      }

    .collapse.navbar-collapse {
      display: flex;
      justify-content: flex-end;
      position: static;
      right: 0;
      
    }
    .dropdown-menu {
      left: auto !important;
      right: 0 !important;
      
    }
    .dropdown-menu.dropdown-menu-right {
      left: auto !important;
      right: 0 !important;
      overflow-y: visible;
    }
    .notification-badge {
      color: red;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark custom-navbar">
    <div class="container">
      <a class="navbar-brand" href="#">Justice Bureau</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="notificationDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="fas fa-bell"></i>
              <span class="notification-badge"><?php echo $unread_notification_count; ?></span>
            </a>
            <div class="dropdown-menu" aria-labelledby="notificationDropdown">
              
              <?php
              
              $query = mysqli_query($dbcon, "SELECT id, case_no, stage_of_case FROM afesasem_mez WHERE comment_status = 1 AND time IS NOT NULL AND time != ''");
              if ($query && mysqli_num_rows($query) > 0): ?>
                <?php while ($row = mysqli_fetch_array($query)): ?>
                  <a class="dropdown-item" href="notification_details.php?notification_id=<?php echo $row['id']; ?>">
                    መዝገብ ቁጥር: <?php echo $row['case_no']; ?> - ፍርዱ ያለበት ደረጃ: <?php echo $row['stage_of_case']; ?>
                  </a>
                <?php endwhile; ?>
              <?php else: ?>
                <a class="dropdown-item text-muted" href="#">No new notifications</a>
              <?php endif; ?>
            </div>
          </li>
          <a class="navbar-brand" href="home.php">
               <i class="fas fa-home"></i>
          </a>

          <!-- User Dropdown -->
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
  </nav>

  <!-- Bootstrap and jQuery scripts -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
