<?php
include("top.php"); // This already includes db/dbcon.php and initializes the connection

$notification_data = [];
$abatuta_data = [];
if (isset($_GET['notification_id'])) {
    $notification_id = $_GET['notification_id'];
    
    // Fetch notification details
    $sql_fetch_notification = "SELECT case_no, notification_id, time FROM afesasem_mez WHERE id = ?";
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
    echo "No notification ID provided.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selected_judge'])) {
  $selected_judge = $_POST['selected_judge'];
  
  // Update the `mlash` column in the `afesasem_mez` table with the selected judge
  $sql_update_mlash = "UPDATE afesasem_mez SET mlash = ? WHERE id = ?";
  $stmt_update_mlash = $dbcon->prepare($sql_update_mlash);
  $stmt_update_mlash->bind_param("si", $selected_judge, $notification_id);
  $stmt_update_mlash->execute();
  
  if ($stmt_update_mlash->affected_rows > 0) {
      echo "<div class='alert alert-success'>Judge selection updated successfully in mlash.</div>";
  } else {
      echo "<div class='alert alert-danger'>Failed to update judge selection.</div>";
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selected_datetime'])) {
  $selected_datetime = $_POST['selected_datetime']; // The selected date and time

  // Update the `time` column in the `afesasem_mez` table with the selected datetime
  $sql_update_time = "UPDATE afesasem_mez SET another_time = ? WHERE id = ?";
  $stmt_update_time = $dbcon->prepare($sql_update_time);
  $stmt_update_time->bind_param("si", $selected_datetime, $notification_id);
  $stmt_update_time->execute();

  if ($stmt_update_time->affected_rows > 0) {
      $update_message = "Date and time updated successfully.";
  } else {
      $update_message = "Failed to update date and time.";
  }
}

?>
<!-- <!DOCTYPE html>
<html lang="en">
<head> -->
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notification Details</title>
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .card-container {
      margin-top: 20px;
      padding-left: 200px !important;
    }
    .card {
      margin-bottom: 20px;
    }
    .card-body {
      display: flex;
      flex-wrap: wrap;
    }
    .card-item {
      flex: 1 1 50%;
      margin-bottom: 10px;
    }
    .enter-task-box {
      border: 1px solid #ddd;
      border-radius: 5px;
      padding: 15px;
      background-color: #f8f9fa;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
    .pdf-link {
      margin-top: 10px;
    }
    .icon-button {
      font-size: 20px;
      margin: 0 5px;
      cursor: pointer;
    }
    .form-group {
      margin-bottom: 20px;
    }
  </style>
<!-- </head> -->
<!-- <body> -->
  <div class="container">
    <h2 class="text-center">Notification Details</h2>
    <div class="card-container">
      <?php if (!empty($abatuta_data)): ?>
        <div class="card">
          <div class="card-header">
            <h5 class="card-title">Notification Details</h5>
          </div>
          <div class="card-body">
            <div class="card-item">
              <strong>Case No:</strong> <?php echo htmlspecialchars($notification_data['case_no']); ?>
            </div>
            <div class="card-item">
              <strong>Amelkach:</strong> <?php echo htmlspecialchars($abatuta_data['amelkach']); ?>
            </div>
            <div class="card-item">
              <strong>Amelkach Father:</strong> <?php echo htmlspecialchars($abatuta_data['amelkach_father']); ?>
            </div>
            <div class="card-item">
              <strong>Teteri:</strong> <?php echo htmlspecialchars($abatuta_data['teteri']); ?>
            </div>
            <div class="card-item enter-task-box">
              <strong>Enter Task:</strong>
              <p><?php echo nl2br(htmlspecialchars($abatuta_data['enter_task'])); ?></p>
            </div>
            <?php if (!empty($abatuta_data['pdf'])): ?>
              <div class="card-item pdf-link">
                <strong>PDF File:</strong>
                <div class="pdf-actions">
                  <a href="view_pdf.php?abatuta_id=<?php echo urlencode($abatuta_id); ?>" target="_blank" class="btn btn-primary">
                    <i class="icon-button fas fa-eye" title="View"></i>
                  </a>
                  <a href="view_pdf.php?abatuta_id=<?php echo urlencode($abatuta_id); ?>" download class="btn btn-secondary">
                    <i class="icon-button fas fa-download" title="Download"></i>
                  </a>
                </div>
              </div>
            <?php endif; ?>
          </div>
        </div>
        <form id="judgeForm" method="post" class="form-group">
    <label for="judgeSelect">Final Chilot (Judge Selection):</label>
    <select id="judgeSelect" name="selected_judge" class="form-control" required>
        <option value="" disabled selected>Select Judge</option>
        <option value="yesena">የ ጰና</option>
        <!-- <option value="ye_teshashale">የ ተሻሻለ</option> -->
        <option value="ye_teshare">የ ተሻረ</option>
    </select>
    <button type="submit" class="btn btn-primary mt-3">Submit</button>
</form>
<form id="timeForm" method="post" class="form-group">
    <label for="timeSelect">Select Date and Time:</label>
    <input type="datetime-local" id="timeSelect" name="selected_datetime" class="form-control" value="<?php echo htmlspecialchars(date('Y-m-d\TH:i', strtotime($notification_data['time']))); ?>">
    <button type="submit" class="btn btn-primary mt-3">Save Date and Time</button>
    <?php if (isset($update_message)): ?>
        <div class="alert alert-info mt-3"><?php echo htmlspecialchars($update_message); ?></div>
    <?php endif; ?>
</form>

        <!-- Time Selector Form -->
        <!-- <form id="timeForm" method="post" class="form-group">
          <label for="timeSelect">Select Time:</label>
          <input type="time" id="timeSelect" name="selected_time" class="form-control" value="<?php echo htmlspecialchars($notification_data['time']); ?>">
          <button type="submit" class="btn btn-primary mt-3">Save Time</button>
          <?php if (isset($update_message)): ?>
            <div class="alert alert-info mt-3"><?php echo htmlspecialchars($update_message); ?></div>
          <?php endif; ?>
        </form> -->

        <!-- Dropdown Form -->
        <!-- <form id="judgeForm" class="form-group">
          <label for="judgeSelect">Select Judge:</label>
          <select id="judgeSelect" class="form-control">
            <option value="" disabled selected>Select Judge</option>
            <option value="judgea.php">Judge A</option>
            <option value="judgeb.php">Judge B</option>
            <option value="judgec.php">Judge C</option>
          </select>
        </form> -->

      <?php else: ?>
        <p class="text-center">No details available for this notification.</p>
      <?php endif; ?>
    </div>
  </div>
  <?php include("side.php"); ?>
  <!-- Bootstrap and jQuery scripts -->

  <!-- FontAwesome for icons -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script>

  <!-- <script>
    document.getElementById('judgeSelect').addEventListener('change', function() {
      var selectedJudge = this.options[this.selectedIndex].text;
      alert('Successful submission to ' + selectedJudge);
    });
  </script> -->
<!-- </body> -->
<!-- </html> -->

<?php
// Close connection at the end of the script
$dbcon->close();
?>
