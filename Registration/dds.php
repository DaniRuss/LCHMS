<?php
session_start();
if (isset($_SESSION['storesession'])) {
    include("../db/dbcon.php");

    // Handle form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $action = $_POST['action'];

        // Adding a new type
        if ($action == 'add') {
            $new_type = $dbcon->real_escape_string(trim($_POST['new_type']));
            if (!empty($new_type)) {
                $sql = "INSERT INTO types (type_name) VALUES ('$new_type')";
                if ($dbcon->query($sql) === TRUE) {
                    echo '<script>alert("New type added successfully.");</script>';
                } else {
                    echo "Error: " . $sql . "<br>" . $dbcon->error;
                }
            } else {
                echo '<script>alert("Type name cannot be empty.");</script>';
            }

        // Deleting a type
        } elseif ($action == 'delete') {
            $id = intval($_POST['id']);
            $sql = "DELETE FROM types WHERE id = $id";
            if ($dbcon->query($sql) === TRUE) {
                echo '<script>alert("Type deleted successfully.");</script>';
            } else {
                echo "Error: " . $sql . "<br>" . $dbcon->error;
            }

        // Editing a type
        } elseif ($action == 'edit') {
            $id = intval($_POST['id']);
            $edited_type = $dbcon->real_escape_string(trim($_POST['edited_type']));
            if (!empty($edited_type)) {
                $sql = "UPDATE types SET type_name = '$edited_type' WHERE id = $id";
                if ($dbcon->query($sql) === TRUE) {
                    echo '<script>alert("Type edited successfully.");</script>';
                } else {
                    echo "Error: " . $sql . "<br>" . $dbcon->error;
                }
            } else {
                echo '<script>alert("Type name cannot be empty.");</script>';
            }
        }
    }

    // Fetch existing types from the database
    $types_result = $dbcon->query("SELECT * FROM types");
?>
    <!DOCTYPE html>
    <html lang="en">
    

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Manage Types</title>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
        <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
        <!-- Datatables CSS -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap4.min.css">

        <style>
            body {
                display: flex;
                flex-direction: column;
                height: 100%;
                margin: 0;
            }

            .wrapper {
                display: flex;
                flex-grow: 1;
                width: 100%;
            }

            .sidebar {
                width: 250px;
                background-color: #f0ead6;
                position: fixed;
                top: 0;
                bottom: 0;
                overflow-y: auto;
                padding: 0; /* Remove padding */
            }

            .sidebar img {
                width: 100%; /* Full width image */
                padding-top: -1000% !important;
                
                
            }
            
            .sidebar li {
                padding-top: -10% !important;
            }
            .main-content {
                flex-grow: 1;
                margin-left: 250px; /* Align with sidebar */
                padding: 20px;
                height: 100%;
                
            }

            .container {
                padding-top: 20px;
                width: 100%;
            }
        </style>
    </head>

    <body class="skin-black">
        <?php include("top.php"); ?>
        <div class="wrapper">
            <div class="sidebar">
                <!-- Add your sidebar image here -->
                <img src="path/to/your/image.jpg" alt="Dashboard Image">
                <?php include("sidebare.php"); ?>
            </div>

            <div class="main-content">
                <section class="content">
                    <div class="container">
                        <h1>የክስ አይነቶች</h1>
                        <!-- Add new type form -->
                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                            <div class="form-group">
                                <label for="new_type">አዲስ የክስ አይነቶች:</label>
                                <input type="text" class="form-control" id="new_type" name="new_type" required>
                            </div>
                            <button type="submit" class="btn btn-primary" name="action" value="add">Add Type</button>
                        </form>

                        <!-- Display existing types -->
                        <h2>የክስ አይነቶች</h2>
                        <table id="typesTable" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Type Name</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $types_result->fetch_assoc()) { ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><?php echo htmlspecialchars($row['type_name']); ?></td>
                                        <td>
                                            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" style="display:inline;">
                                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal" data-id="<?php echo $row['id']; ?>" data-name="<?php echo htmlspecialchars($row['type_name']); ?>">Edit</button>
                                                <button type="submit" class="btn btn-danger btn-sm" name="action" value="delete">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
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

                </section><!-- /.content -->
            </div><!-- /.main-content -->
        </div><!-- /.wrapper -->

        <!-- Scripts -->
        <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
        <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

        <script>
        // Datatables initialization
        $(document).ready(function() {
            $('#typesTable').DataTable();
        });

        // Edit Modal handling
        $('#editModal').on('show.bs.modal', function(event) {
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
} else {
    header("location:../index.php");
    exit();
}
?>
