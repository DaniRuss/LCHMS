<?php
include("top.php"); // Includes db/dbcon.php and initializes the connection

$notification_data = [];
$abatuta_data = [];
$update_message = '';
$update_message_status = '';


// Handle "Submit" button to mark notification as read
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['notification_id'])) {
    $notification_id_to_update = $_POST['notification_id'];

    // Update comment_status to 1
    $sql_update_status = "UPDATE mezgeb SET comment_status = 1 WHERE notification_id = ?";
    $stmt_update_status = $dbcon->prepare($sql_update_status);
    $stmt_update_status->bind_param("i", $notification_id_to_update);
    $stmt_update_status->execute();

    if ($stmt_update_status->affected_rows > 0) {
        $update_message_status = "Notification marked as read successfully.";
    } else {
        $update_message_status = "Failed to update notification status.";
    }

   
}


if (isset($_GET['id'])) { // Changed from 'notification_id' to 'id'
    $notification_id = $_GET['id'];


        // 🔹 Mark the notification as viewed (so it disappears from notifications list)
    $update_view_status = $dbcon->prepare("UPDATE abatuta SET view_status = 0 WHERE id = ?");
    $update_view_status->bind_param("i", $notification_id);
    $update_view_status->execute();
    

    // Mark the notification as read
    // $update = mysqli_query($dbcon, "UPDATE abatuta SET read_status = 1 WHERE notification_id = ?");

    // Fetch notification details
    $sql_fetch_notification = "SELECT case_no, notification_id, time FROM mezgeb WHERE notification_id = ?"; // Use notification_id here
    $stmt = $dbcon->prepare($sql_fetch_notification);
    $stmt->bind_param("i", $notification_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $notification_data = $result->fetch_assoc();
        
        if (!empty($notification_data['notification_id'])) {
            // Fetch abatuta details including PDF data
            $abatuta_id = $notification_data['notification_id'];
            $sql_fetch_abatuta = "SELECT amelkach, amelkach_father, teteri, enter_task, pdf FROM abatuta WHERE id = ?";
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

// Update the time if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selected_time'])) {
    $selected_time = $_POST['selected_time'];
    $case_no = $notification_data['case_no']; // Retrieve case_no from notification data
    
    // Update time in the database based on case_no
    $sql_update_time = "UPDATE mezgeb SET time = ? WHERE case_no = ?";
    $stmt_update_time = $dbcon->prepare($sql_update_time);
    $stmt_update_time->bind_param("ss", $selected_time, $case_no);
    $stmt_update_time->execute();
    
    if ($stmt_update_time->affected_rows > 0) {
        $update_message = "Time updated successfully.";
    } else {
        $update_message = "Failed to update time.";
    }
}
?>

<!-- HTML for displaying notification details -->

<!DOCTYPE html>
<html lang="en">
<head>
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
</head>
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
                        <strong>የኬዝ ቁጥር:</strong> <?php echo htmlspecialchars($notification_data['case_no']); ?>
                    </div>
                    <div class="card-item">
                        <strong>የአመልካች ስም:</strong> <?php echo htmlspecialchars($abatuta_data['amelkach']); ?>
                    </div>
                    <div class="card-item">
                        <strong>የአመልካች አባት ስም:</strong> <?php echo htmlspecialchars($abatuta_data['amelkach_father']); ?>
                    </div>
                    <div class="card-item">
                        <strong>የተጠሪ ስም:</strong> <?php echo htmlspecialchars($abatuta_data['teteri']); ?>
                    </div>
                    <div class="card-item enter-task-box">
                        <strong>ማመልከቻ:</strong>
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

            <!-- Time Selector Form -->
            <form id="timeForm" method="post" class="form-group">
                <label for="timeSelect">Select Time:</label>
                <input type="time" id="timeSelect" name="selected_time" class="form-control" value="<?php echo htmlspecialchars($notification_data['time']); ?>">
                <button type="submit" class="btn btn-primary mt-3">Save Time</button>
                <?php if (isset($update_message)): ?>
                    <div class="alert alert-info mt-3"><?php echo htmlspecialchars($update_message); ?></div>
                <?php endif; ?>
            </form>

            <!-- Dropdown Form -->
            <!-- <form id="judgeForm" class="form-group">
                <label for="judgeSelect">Select Judge:</label>
                <select id="judgeSelect" class="form-control">
                    <option value="" disabled selected>Select Judge</option>
                    <option value="judgea.php">chilot A</option>
                    <option value="judgeb.php">Chilot B</option>
                    
                </select>
            </form> -->
            
            <!-- <div class="text-center mt-4">
              <a href="fi.php?id=<?php echo urlencode($notification_id); ?>" class="btn btn-primary">Fill Form</a>
            </div> -->
            <!-- Add this section below the "Fill Form" button -->
            <div class="text-center mt-4">
                <a href="fi.php?id=<?php echo urlencode($notification_id); ?>" class="btn btn-primary">Fill Form</a>
                <form method="post" class="d-inline">
                    <input type="hidden" name="notification_id" value="<?php echo htmlspecialchars($notification_id); ?>">
                    <button type="submit" class="btn btn-success">Submit</button>
                </form>
                <?php if (!empty($update_message_status)) echo "<div class='alert alert-info mt-3'>{$update_message_status}</div>"; ?>
            </div>


        <?php else: ?>
            <p class="text-center">No details available for this notification.</p>
        <?php endif; ?>
    </div>
</div>
<?php include("side.php"); ?>
<!-- Bootstrap and jQuery scripts -->

<!-- FontAwesome for icons -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script>

<script>
    document.getElementById('judgeSelect').addEventListener('change', function() {
        var selectedJudge = this.options[this.selectedIndex].text;
        alert('Successful submission to ' + selectedJudge);
    });
</script>
<!-- </body> -->
</html>

<?php
// Close connection at the end of the script
$dbcon->close();
?>
