<?php
// Database connection
$servername = "localhost"; // Assuming your MySQL server is on the same machine
$username = "root"; // Change this to your MySQL username
$password = ""; // Change this to your MySQL password
$dbname = "registral";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if notification_id is set
if(isset($_GET['notification_id'])) {
    $notification_id = $_GET['notification_id'];

    // Check if form is submitted
    if(isset($_POST['submit'])) {
        $case_no = $_POST['case_no'];
        $registration_date = $_POST['registration_date'];
        $first_hearing_date = $_POST['first_hearing_date'];
        // Update the database with the entered case_no
        $update_query = "UPDATE mezgeb SET case_no = '$case_no', registration_date = '$registration_date', first_hearing_date = '$first_hearing_date' WHERE id = $notification_id";
        if(mysqli_query($conn, $update_query)) {
            echo "Case no updated successfully!";
        } else {
            echo "Error updating case no: " . mysqli_error($conn);
        }
    }

    // Fetch notification details
    $notification_query = mysqli_query($conn, "SELECT mezgeb_signature, case_no FROM mezgeb WHERE id = $notification_id");
    if(!$notification_query) {
        echo "Error fetching notification details: " . mysqli_error($conn);
    } else {
        $notification_details = mysqli_fetch_assoc($notification_query);
    }
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification Details</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <h2>Notification Details</h2>
    <?php if(isset($notification_details)): ?>
    <div>
        <p><strong>Mezgeb Signature:</strong> <?php echo $notification_details['mezgeb_signature']; ?></p>
        <form method="post">
            <div class="form-group">
                <label for="case_no">Case No:</label>
                <input type="text" class="form-control" id="case_no" name="case_no">
                <label for="registration_date">Registration Date:</label>
                <input type="date" class="form-control" id="registration_date" name="registration_date">
                <label for="first_hearing_date">First Hearing Date:</label>
                <input type="date" class="form-control" id="first_hearing_date" name="first_hearing_date">
            </div>
            <button type="submit" class="btn btn-primary" name="submit">Submit</button>
        </form>
    </div>
    <?php endif; ?>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
