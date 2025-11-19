<?php
include("top.php"); // This already includes db/dbcon.php and initializes the connection

// Fetch notification and abatuta data when notification_id is provided
$notification_data = [];
$abatuta_data = [];
if (isset($_GET['notification_id'])) {
    $notification_id = $_GET['notification_id'];
    
    // Mark the notification as read
    $sql_mark_read = "UPDATE afesasem_mez SET comment_status = 1 WHERE id = $notification_id";
    if ($dbcon->query($sql_mark_read) === TRUE) {
        // Fetch notification details
        $sql_fetch_notification = "SELECT * FROM afesasem_mez WHERE id = $notification_id";
        $result = $dbcon->query($sql_fetch_notification);
        if ($result->num_rows > 0) {
            $notification_data = $result->fetch_assoc();

            // Fetch abatuta details using the notification's foreign key
            $abatuta_id = $notification_data['notification_id'];
            $sql_fetch_abatuta = "SELECT amelkach, amelkach_father, teteri, type FROM afesasem_re WHERE id = $abatuta_id";
            $result_abatuta = $dbcon->query($sql_fetch_abatuta);
            if ($result_abatuta->num_rows > 0) {
                $abatuta_data = $result_abatuta->fetch_assoc();
            } else {
                echo "No related abatuta data found.";
            }
        } else {
            echo "0 results";
        }
    } else {
        echo "Error updating record: " . $dbcon->error;
    }
}

// Do not close the connection here, as it will be used further down the page

?>
<!-- <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notification Details</title>
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet"> -->
  <style>
    .table-container {
      display: flex;
      flex-direction:inherit;
      width: 100%; 
      padding-right: 100px !important;
    }
    .table.table-bordered {
      width: 500%;
      max-width: 800px;
      position:sticky;
      background-color: #f9f9f9;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
  </style>
<!-- </head> -->
<!-- <body> -->
  <div class="container">
    <h2 class="text-center">Notification Details</h2>
    <div class="table-container">
    <?php include("side.php"); ?>
      <?php if (!empty($abatuta_data)): ?>
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>amelkach</th>
              <th>teteri</th>
              <th>Type</th>
              <th>case_no</th>
              <th>registration_date</th>
              <th>first_hearing_date</th>
              <th>time</th>
              <th>Action</th>
              
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><?php echo $abatuta_data['amelkach'] . ' ' . $abatuta_data['amelkach_father']; ?></td>
              <td><?php echo $abatuta_data['teteri']; ?></td>
              <td><?php echo $abatuta_data['type']; ?></td>
              <td><?php echo $notification_data['case_no']; ?></td>
              <td><?php echo $notification_data['registration_date']; ?></td>
              <td><?php echo $notification_data['first_hearing_date']; ?></td>
              <td><?php echo $notification_data['time']; ?></td>
              <td><a href="view_details.php?notification_id=<?php echo $notification_id; ?>" class="btn btn-primary">View</a></td>
            </tr>
          </tbody>
        </table>
      <?php else: ?>
        <p class="text-center">No details available for this notification.</p>
      <?php endif; ?>
    </div>
  </div>
  
  <!-- Bootstrap and jQuery scripts -->
  <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html> -->

<?php
// Close connection at the end of the script
$dbcon->close();
?>
