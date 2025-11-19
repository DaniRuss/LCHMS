<?php
include("top.php"); // Includes db/dbcon.php and initializes the connection

$notification_data = [];
$afesasem_re_data = [];
$update_message = '';
$update_message_status = '';

// Handle "Submit" button to mark notification as read
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['notification_id'])) {
    $notification_id_to_update = $_POST['notification_id'];

    // Update comment_status to 1
    $sql_update_status = "UPDATE afesasem_mez SET comment_status = 1 WHERE notification_id = ?";
    $stmt_update_status = $dbcon->prepare($sql_update_status);
    $stmt_update_status->bind_param("i", $notification_id_to_update);
    $stmt_update_status->execute();

    if ($stmt_update_status->affected_rows > 0) {
        $update_message_status = "Notification marked as read successfully.";
    } else {
        $update_message_status = "Failed to update notification status.";
    }

   
}

// Fetch notification details if ID is provided
if (isset($_GET['id'])) {
    $notification_id = $_GET['id'];



    
    // 🔹 Mark the notification as viewed (so it disappears from notifications list)
    $update_view_status = $dbcon->prepare("UPDATE afesasem_re SET view_status = 0 WHERE id = ?");
    $update_view_status->bind_param("i", $notification_id);
    $update_view_status->execute();

    // Fetch notification from afesasem_mez
    $sql_fetch_notification = "SELECT case_no, notification_id, time FROM afesasem_mez WHERE notification_id = ?";
    $stmt = $dbcon->prepare($sql_fetch_notification);
    $stmt->bind_param("i", $notification_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $notification_data = $result->fetch_assoc();

        if (!empty($notification_data['notification_id'])) {
            // Fetch afesasem_re details
            $afesasem_re_id = $notification_data['notification_id'];
            $sql_fetch_afesasem_re = "SELECT amelkach, amelkach_father, teteri, enter_task, pdf FROM afesasem_re WHERE id = ?";
            $stmt_afesasem_re = $dbcon->prepare($sql_fetch_afesasem_re);
            $stmt_afesasem_re->bind_param("i", $afesasem_re_id);
            $stmt_afesasem_re->execute();
            $result_afesasem_re = $stmt_afesasem_re->get_result();

            if ($result_afesasem_re->num_rows > 0) {
                $afesasem_re_data = $result_afesasem_re->fetch_assoc();
            } else {
                $update_message = "No related afesasem_re data found.";
            }
        } else {
            $update_message = "No valid notification_id found.";
        }
    } else {
        $update_message = "No notification found with the provided ID.";
    }
} else {
    $update_message = "No notification ID provided.";
}

// Update the time if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selected_time'])) {
    $selected_time = $_POST['selected_time'];
    $case_no = $notification_data['case_no']; // Retrieve case_no from notification data

    $sql_update_time = "UPDATE afesasem_mez SET time = ? WHERE case_no = ?";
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

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Notification Details</title>
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<style>
    .card-container { margin-top: 20px; padding-left: 200px; }
    .card { margin-bottom: 20px; }
    .card-body { display: flex; flex-wrap: wrap; }
    .card-item { flex: 1 1 50%; margin-bottom: 10px; }
    .enter-task-box { border: 1px solid #ddd; border-radius: 5px; padding: 15px; background-color: #f8f9fa; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    .pdf-link { margin-top: 10px; }
    .icon-button { font-size: 20px; margin: 0 5px; cursor: pointer; }
</style>
</head>
<body>
<div class="container">
    <h2 class="text-center">Notification Details</h2>
    <div class="card-container">

        <?php if (!empty($afesasem_re_data)): ?>
            <div class="card">
                <div class="card-header"><h5 class="card-title">Notification Details</h5></div>
                <div class="card-body">
                    <div class="card-item"><strong>የኬዝ ቁጥር:</strong> <?php echo htmlspecialchars($notification_data['case_no']); ?></div>
                    <div class="card-item"><strong>የአመልካች ስም:</strong> <?php echo htmlspecialchars($afesasem_re_data['amelkach']); ?></div>
                    <div class="card-item"><strong>የአመልካች አባት ስም:</strong> <?php echo htmlspecialchars($afesasem_re_data['amelkach_father']); ?></div>
                    <div class="card-item"><strong>የተጠሪ ስም:</strong> <?php echo htmlspecialchars($afesasem_re_data['teteri']); ?></div>
                    <div class="card-item enter-task-box"><strong>ማመልከቻ:</strong>
                        <p><?php echo nl2br(htmlspecialchars($afesasem_re_data['enter_task'])); ?></p>
                    </div>

                    <?php if (!empty($afesasem_re_data['pdf'])): ?>
                        <div class="card-item pdf-link">
                            <strong>PDF File:</strong>
                            <div class="pdf-actions">
                                <a href="view_pdf.php?afesasem_re_id=<?php echo urlencode($afesasem_re_id); ?>" target="_blank" class="btn btn-primary"><i class="icon-button fas fa-eye" title="View"></i></a>
                                <a href="view_pdf.php?afesasem_re_id=<?php echo urlencode($afesasem_re_id); ?>" download class="btn btn-secondary"><i class="icon-button fas fa-download" title="Download"></i></a>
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
                <?php if (!empty($update_message)) echo "<div class='alert alert-info mt-3'>{$update_message}</div>"; ?>
            </form>

            <!-- Submit Notification Form -->
            <div class="text-center mt-4">
                <a href="fi.php?id=<?php echo urlencode($notification_id); ?>" class="btn btn-primary">Fill Form</a>
                <form method="post" class="d-inline">
                    <input type="hidden" name="notification_id" value="<?php echo htmlspecialchars($notification_id); ?>">
                    <button type="submit" class="btn btn-success">Submit</button>
                </form>
                <?php if (!empty($update_message_status)) echo "<div class='alert alert-info mt-3'>{$update_message_status}</div>"; ?>
            </div>

        <?php else: ?>
            <p class="text-center"><?php echo $update_message; ?></p>
        <?php endif; ?>

    </div>
</div>

<?php include("side.php"); ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script>
</body>
</html>

<?php
// Close connection at the very end
$dbcon->close();
?>
