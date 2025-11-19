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
    } elseif ($action == 'edit') {
        $id = intval($_POST['id']);
        $edited_type = $conn->real_escape_string($_POST['edited_type']);
        $sql = "UPDATE types SET type_name = '$edited_type' WHERE id = $id";
        if ($conn->query($sql) === TRUE) {
            echo '<script>alert("Type edited successfully.");</script>';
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
<?php include("../link/csslink.php"); ?>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Types</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<?php include("top.php"); ?>
<style>
    .container {
        padding-top: 50px;
        width: 800px !important;
    }
</style>
<?php include("sidebare.php"); ?>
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
                    <button type='button' class='btn btn-warning btn-sm' data-toggle='modal' data-target='#editModal' data-id='" . $row['id'] . "' data-name='" . htmlspecialchars($row['type_name']) . "'>Edit</button>
                    <button type='submit' class='btn btn-danger btn-sm' name='action' value='delete'>Delete</button>
                </form>
            </li>";
        }
        ?>
    </ul>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Type</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="form-group">
                        <label for="edited_type">Type Name:</label>
                        <input type="text" class="form-control" id="edited_type" name="edited_type" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" name="action" value="edit">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
    $('#editModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); 
        var id = button.data('id'); 
        var name = button.data('name'); 
        
        var modal = $(this);
        modal.find('#edit_id').val(id);
        modal.find('#edited_type').val(name);
    });
</script>
</body>
</html>

<?php
$conn->close();
?>
