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

// Query to fetch notifications from the mezgeb table
$query = mysqli_query($conn, "SELECT id, mezgeb_signature FROM mezgeb");

// Check if query executed successfully
if (!$query) {
    echo "Error fetching notifications: " . mysqli_error($conn);
} 

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mezgeb Notifications</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Mezgeb Notifications</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Contact</a>
                </li>
                <!-- Notification icon -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-bell"></i>
                        <span class="badge badge-light"><?php echo mysqli_num_rows($query); ?></span>
                    </a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <?php
                        if (mysqli_num_rows($query) > 0) {
                            while($row = mysqli_fetch_assoc($query)) {
                                echo '<a class="dropdown-item" href="notification_details.php?notification_id=' . $row["id"] . '">' . $row["mezgeb_signature"] . '</a>';
                            }
                        } else {
                            echo '<a class="dropdown-item" href="#">No notifications</a>';
                        }
                        ?>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>
<div class="container">
    <div class="list-group">
        <?php
        $conn = new mysqli($servername, $username, $password, $dbname);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        
        $query = mysqli_query($conn, "SELECT id, mezgeb_signature FROM mezgeb");
        
        if (mysqli_num_rows($query) > 0) {
            while($row = mysqli_fetch_assoc($query)) {
                echo '<a href="#" class="list-group-item list-group-item-action">' . $row["mezgeb_signature"] . '</a>';
            }
        } else {
            echo '<div class="alert alert-info" role="alert">No notifications</div>';
        }
        
        $conn->close();
        ?>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
