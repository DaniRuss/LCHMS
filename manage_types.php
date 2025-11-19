<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "registral";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    
    if ($action == 'add') {
        $new_type = $conn->real_escape_string($_POST['new_type']);
        $sql = "INSERT INTO types (type_name) VALUES ('$new_type')";
        if ($conn->query($sql) === TRUE) {
            echo '<script>alert("New type added successfully.");</script>';
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } elseif ($action == 'delete') {
        $id = intval($_POST['id']);
        $sql = "DELETE FROM types WHERE id = $id";
        if ($conn->query($sql) === TRUE) {
            echo '<script>alert("Type deleted successfully.");</script>';
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}

// Fetch existing types from the database
$types_result = $conn->query("SELECT * FROM types");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Types</title>
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <h1>Manage Types</h1>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
        <div class="form-group">
            <label for="new_type">Add New Type:</label>
            <input type="text" class="form-control" id="new_type" name="new_type" required>
        </div>
        <button type="submit" class="btn btn-primary" name="action" value="add">Add Type</button>
    </form>
    <h2>Existing Types</h2>
    <ul class="list-group">
        <?php
        while ($row = $types_result->fetch_assoc()) {
            echo "<li class='list-group-item d-flex justify-content-between align-items-center'>" . htmlspecialchars($row['type_name']) . "
                <form action='" . htmlspecialchars($_SERVER["PHP_SELF"]) . "' method='POST' style='display:inline;'>
                    <input type='hidden' name='id' value='" . $row['id'] . "'>
                    <button type='submit' class='btn btn-danger btn-sm' name='action' value='delete'>Delete</button>
                </form>
            </li>";
        }
        ?>
    </ul>
</div>
</body>
</html>

<?php
$conn->close();
?>
