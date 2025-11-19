<?php
// cc.php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "registral";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if (session_status() === PHP_SESSION_NONE) session_start();

$user = $_SESSION['storesession'] ?? '';
$name = $position = $date = $ulist = '';
if ($user) {
    $stmt = $conn->prepare("SELECT AssetUList, AssetUName, position, date FROM assetusers WHERE asstusername = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $stmt->bind_result($ulist, $name, $position, $date);
    $stmt->fetch();
    $stmt->close();
}

$notification_data = [];

if (isset($_GET['notification_id'])) {
    $notification_id = (int)$_GET['notification_id'];

    $stmt = $conn->prepare("UPDATE afesasem_re SET comment_status = 1 WHERE id = ?");
    $stmt->bind_param("i", $notification_id);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("SELECT * FROM afesasem_re WHERE id = ?");
    $stmt->bind_param("i", $notification_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $notification_data = $result->fetch_assoc();
    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $notification_id = $_POST['notification_id'] ?? '';
    $response = $_POST['response'] ?? '';
    $case_no = $_POST['case_no'] ?? '';
    $registration_date = $_POST['registration_date'] ?? '';
    $first_hearing_date = $_POST['first_hearing_date'] ?? '';
      // Validate case_no: must be 4 digits and unique
            if (!preg_match('/^\d{4}$/', $case_no)) {
              echo "<script>alert('Case number must be exactly 4 digits.');</script>";
              exit;
            }

            $stmt = $conn->prepare("SELECT id FROM afesasem_mez WHERE case_no = ?");
            $stmt->bind_param("s", $case_no);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
              echo "<script>alert('Case number already exists. Please enter a different one.');</script>";
              $stmt->close();
              exit;
            }
            $stmt->close();

    // Insert response
    $stmt = $conn->prepare("INSERT INTO afesasem_mez (notification_id, mezgeb_signature, case_no, registration_date, first_hearing_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $notification_id, $response, $case_no, $registration_date, $first_hearing_date);
    if ($stmt->execute()) {
        // Mark as read only after successful insert
        $stmt->close();

        $stmt = $conn->prepare("UPDATE afesasem_re SET comment_status = 1 WHERE id = ?");
        $stmt->bind_param("i", $notification_id);
        $stmt->execute();
        $stmt->close();


        // Redirect to the same page or a success page
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;  // Always call exit() after header redirect
        // echo "Response submitted successfully";
    } else {
        echo "Error: " . $stmt->error;
        $stmt->close();
    }
}


$query = $conn->query("SELECT id, type, Enter_Task FROM afesasem_re WHERE comment_status = 0");
$unread_notification_count = $query->num_rows;

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Justice Bureau Notifications</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
      
          body {
            
            margin: 0px !important;
            padding: 0;
            height: 0px !important;
          }


        .notification-badge {
            position: absolute;
            top: 0;
            right: 0;
            background-color: red;
            color: white;
            padding: 5px 8px;
            border-radius: 50%;
            font-size: 12px;
        }
        .dropdown-item {
            left: auto !important;
            right: 0 !important;
            overflow-y: visible;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #004d7a;">
  <a class="navbar-brand" href="#">Justice Bureau</a>
  <ul class="navbar-nav ml-auto">
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button" data-toggle="dropdown">
        <i class="fas fa-bell"></i>
        <span class="notification-badge" id="notificationBadge"><?php echo $unread_notification_count; ?></span>
      </a>
      <div class="dropdown-menu dropdown-menu-right" aria-labelledby="notifDropdown">
        <?php while ($row = $query->fetch_assoc()): ?>
          <a class="dropdown-item" href="#" data-toggle="modal" data-target="#notificationModal" data-id="<?php echo $row['id']; ?>">
            <?php echo "Type: {$row['type']}"; ?>
          </a>
        <?php endwhile; ?>
      </div>
    </li>
    <!-- Home Icon -->
    <li class="nav-item">
      <a class="nav-link" href="home.php">
        <i class="fas fa-home"></i>
      </a>
    </li>

    <!-- User Dropdown -->
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown">
        <i class="fas fa-user"></i>
      </a>
      <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
        <div class="dropdown-item user-header">
          <p>
            <?php
              echo "Name: $name<br>";
              echo "Position: $position<br>";
              echo "<small>Registration Date: $date</small>";
            ?>
          </p>
        </div>
        <div class="dropdown-divider"></div>
        <div class="dropdown-item">
          <a class="btn btn-info btn-block" href="changeusername.php?AssetUList=<?php echo base64_encode($ulist); ?>">
            <span class="fa fa-edit"></span> Change Username
          </a><br/>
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
</nav>


  </ul>


</nav>

<!-- Modal -->
<div class="modal fade" id="notificationModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="home.php" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Notification Details</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="notification_id" id="notification_id">
        <div class="form-group">
          <label>Enter Task</label>
          <input type="text" id="enter_task" class="form-control" readonly>
        </div>
        <div class="form-group">
          <label>Type</label>
          <input type="text" id="type" class="form-control" readonly>
        </div>
        <div class="form-group">
          <label>Response</label>
          <textarea name="response" class="form-control"></textarea>
        </div>
        <div class="form-group">
          <label>Case No</label>
          <input type="text" name="case_no" class="form-control" pattern="\d{4}" title="Enter exactly 4 digits" required id="case_no_input" required placeholder="Enter 4-digit number (e.g. 1234)">
          <small id="case_no_feedback" class="text-danger"></small>

        </div>
        <div class="form-group">
          <label>Registration Date</label>
          <input type="date" name="registration_date" class="form-control">
        </div>
        <div class="form-group">
          <label>First Hearing Date</label>
          <input type="date" name="first_hearing_date" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Submit Response</button>
      </div>
    </form>
  </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$('#notificationModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    var notifId = button.data('id');

    $.getJSON('fetch_notification.php', { id: notifId }, function (data) {
        $('#notification_id').val(data.id);
        $('#enter_task').val(data.Enter_Task);
        $('#type').val(data.type);
    });
});
document.querySelector('form').addEventListener('submit', function(e) {
    const caseInput = document.getElementById('case_no_input');
    const feedback = document.getElementById('case_no_feedback');
    const caseNo = caseInput.value.trim();

    // Validate 4-digit format
    if (!/^\d{4}$/.test(caseNo)) {
        feedback.textContent = "Case number must be exactly 4 digits.";
        e.preventDefault();
        return;
    }

    // AJAX call to check uniqueness
    $.ajax({
        url: 'check_case_no.php',
        type: 'POST',
        data: { case_no: caseNo },
        async: false, // Ensure this completes before form submits
        success: function(response) {
            if (response === 'exists') {
                feedback.textContent = "Case number already exists. Enter another.";
                e.preventDefault();
            }
        }
    });
});
window.onbeforeunload = null;
</script>
</body>
</html>
