<?php
// Database connection
$servername = "localhost"; // Assuming your MySQL server is on the same machine
$username = "root"; // Change this to your MySQL username (default is 'root' for XAMPP)
$password = ""; // Change this to your MySQL password (default is empty for XAMPP)
$dbname = "registral";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch notification data when clicked
$notification_data = [];
if(isset($_GET['notification_id'])) {
    $notification_id = $_GET['notification_id'];
    // Mark the notification as read
    $sql_mark_read = "UPDATE abatuta SET comment_status = 1 WHERE id = $notification_id";
    $conn->query($sql_mark_read);
    
    // Fetch notification details
    $sql_fetch_notification = "SELECT * FROM abatuta WHERE id = $notification_id";
    $result = $conn->query($sql_fetch_notification);
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $notification_data = $row;
        }
    } else {
        echo "0 results";
    }
}

// Submit form data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $notification_id = $_POST['notification_id'];
    $response = $_POST['response'];

    // Insert response into the mezgeb table
    $sql_insert_response = "INSERT INTO mezgeb (notification_id, mezgeb_signature) VALUES ('$notification_id', '$response')";
    if ($conn->query($sql_insert_response) === TRUE) {
        echo "Response submitted successfully";
    } else {
        echo "Error: " . $sql_insert_response . "<br>" . $conn->error;
    }
}

// Query to fetch notification items
$query = mysqli_query($conn, "SELECT id, type, Enter_Task FROM abatuta WHERE comment_status = 0");

// Get the count of unread notifications
$unread_notification_count = mysqli_num_rows($query);

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Justice Bureau Login</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Add Font Awesome CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        /* Your CSS styles */
        .navbar {
            background-color: #004d7a;
        }

        .navbar-brand,
        .navbar-nav .nav-link {
            color: #fff;
        }

        .navbar-brand:hover,
        .navbar-nav .nav-link:hover {
            color: #ccc; /* Change to a lighter color when hovered */
        }

        /* Notification badge style */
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
        
        .dropdown-menu {
            margin-top: 8px;
        }

        /* Notification Details style */
        .notification-details {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .notification-details label {
            font-weight: bold;
        }

        .notification-details input[type="text"],
        .notification-details textarea {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .notification-details input[type="submit"] {
            background-color: #004d7a;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .notification-details input[type="submit"]:hover {
            background-color: #003e63;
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
                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Contact</a>
                </li>
                <!-- Notification icon -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-bell"></i> <!-- Font Awesome bell icon -->
                        <span class="notification-badge"><?php echo $unread_notification_count; ?></span>
                    </a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <!-- PHP code to fetch and display notification items -->
                        <?php
                            while ($row = mysqli_fetch_array($query)) {
                                echo '<a class="dropdown-item" href="?notification_id=' . $row['id'] . '">Type: ' . $row['type'] . ' - Task: ' . $row['Enter_Task'] . '</a>';
                            }
                        ?>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Display full notification data if available -->
<?php if (!empty($notification_data)): ?>
    <div class="container">
        <div class="notification-details">
            <h3>Notification Details</h3>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                <div class="form-group">
                    <label for="type">Type:</label>
                    <input type="text" class="form-control" id="type" name="type" value="<?php echo $notification_data['type']; ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="task">Task:</label>
                    <textarea class="form-control" id="task" name="task" rows="3" readonly><?php echo $notification_data['Enter_Task']; ?></textarea>
                </div>
                <div class="form-group">
                    <label for="response">Response:</label>
                    <input type="text" class="form-control" id="response" name="response">
                </div>
                <input type="hidden" name="notification_id" value="<?php echo $notification_data['id']; ?>">
                <input type="submit" class="btn btn-primary" value="Submit">
            </form>
        </div>
    </div>
<?php endif; ?>

<!-- Your HTML content -->

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
