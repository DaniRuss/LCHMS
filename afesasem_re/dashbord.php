<?php
// Ensure session is started only once per script
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['storesession'])) {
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

    // Process form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Escape user inputs for security
        $task = isset($_POST['task']) ? $conn->real_escape_string($_POST['task']) : '';
        $type = isset($_POST['type']) ? $conn->real_escape_string($_POST['type']) : '';
        $amelkach = isset($_POST['amelkach']) ? $conn->real_escape_string($_POST['amelkach']) : '';
        $teteri = isset($_POST['teteri']) ? $conn->real_escape_string($_POST['teteri']) : '';
        $amelkach_father = isset($_POST['amelkach_father']) ? $conn->real_escape_string($_POST['amelkach_father']) : '';
        $Am_House_no = isset($_POST['Am_House_no']) ? $conn->real_escape_string($_POST['Am_House_no']) : '';
        $amelkach_ketema = isset($_POST['amelkach_ketema']) ? $conn->real_escape_string($_POST['amelkach_ketema']) : '';
        $amelkach_wereda = isset($_POST['amelkach_wereda']) ? $conn->real_escape_string($_POST['amelkach_wereda']) : '';
        
        $teteri_ketema = isset($_POST['teteri_ketema']) ? $conn->real_escape_string($_POST['teteri_ketema']) : '';
        $teteri_wereda = isset($_POST['teteri_wereda']) ? $conn->real_escape_string($_POST['teteri_wereda']) : '';
        $Te_House_no = isset($_POST['Te_House_no']) ? $conn->real_escape_string($_POST['Te_House_no']) : '';
        // Generate a unique message for the user
        $unique_message = uniqid();

        // File upload handling
        if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
            $file_name = $_FILES['file']['name'];
            $file_tmp = $_FILES['file']['tmp_name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION)); // Get file extension

            if ($file_ext != "pdf") {
                echo '<div class="alert alert-danger" role="alert">Please upload a PDF file.</div>';
            } else {
                if (!move_uploaded_file($file_tmp, "uploads/" . $file_name)) {
                    echo '<div class="alert alert-danger" role="alert">Failed to move uploaded file.</div>';
                } else {
                    // Insert task into the database
                    $stmt = $conn->prepare("INSERT INTO afesasem_re (Enter_Task, type, amelkach, teteri, amelkach_father, amelkach_ketema, amelkach_wereda, Am_House_no, teteri_ketema, teteri_wereda, Te_House_no, pdf, message) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("sssssssssssss", $task, $type, $amelkach, $teteri, $amelkach_father, $teteri_father, $amelkach_ketema, $amelkach_wereda, $amelkach_phone, $teteri_ketema, $teteri_wereda, $teteri_phone, $file_name, $unique_message);

                    if ($stmt->execute()) {
                        echo '<div class="alert alert-success" role="alert">Task added successfully. Your unique message is: ' . $unique_message . '</div>';
                    } else {
                        echo '<div class="alert alert-danger" role="alert">Error: ' . $stmt->error . '</div>';
                    }
                    $stmt->close();
                }
            }
        } elseif (empty($task) && empty($type)) {
            echo '<div class="alert alert-danger" role="alert">Please enter a task or upload a PDF file.</div>';
        } else {
            $stmt = $conn->prepare("INSERT INTO afesasem_re (Enter_Task, type, amelkach, teteri, amelkach_father, amelkach_ketema, amelkach_wereda, Am_House_no, teteri_ketema, teteri_wereda, Te_House_no, message) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssssssss", $task, $type, $amelkach, $teteri, $amelkach_father, $amelkach_ketema, $amelkach_wereda, $Am_House_no, $teteri_ketema, $teteri_wereda, $Te_House_no, $unique_message);

            if ($stmt->execute()) {
                echo '<div class="alert alert-success" role="alert">Task added successfully. Your unique message is: ' . $unique_message . '</div>';
            } else {
                echo '<div class="alert alert-danger" role="alert">Error: ' . $stmt->error . '</div>';
            }
            $stmt->close();
        }
    }

    // Fetch existing types from the database
    $types_result = $conn->query("SELECT * FROM types");

    if ($types_result === false) {
        echo '<div class="alert alert-danger" role="alert">Error fetching types: ' . $conn->error . '</div>';
    }

    // Close connection
    $conn->close();
} else {
    header("location:../index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasks</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f3f3f3;
            padding-top: 0px;
            width: 100%;
        }

        .container-form {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-top: 20px;
        }

        .form-row textarea {
            height: 40px;
        }

        .form-row {
            margin-bottom: 15px;
        }

        .form-group {
            /* margin-bottom: 15px; */
        }

        #task {
        height: 100px; /* Adjust this value as per your needs */
        }
        
        #type option:hover {
        background-color: #007bff; /* Bootstrap's primary color */
        color: #ffffff; /* White text when hovered */
    }
        
        .container h1, h2, h4 {
            text-align: center;
        }

        .btn-primary {
            display: block;
            margin: 0 auto;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="container-form">
        <u><h1>የአፈጻጸም ማመልከቻ ቅጽ</h1></u>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" enctype="multipart/form-data">
            <h2>አመልካች</h2>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="amelkach">የአመልካች ስም:</label>
                    <textarea class="form-control" id="amelkach" name="amelkach" placeholder="amelkach" rows="2"></textarea>
                </div>
                <div class="form-group col-md-4">
                    <label for="amelkach_father">የአመልካች የ አባት ስም:</label>
                    <textarea class="form-control" id="amelkach_father" name="amelkach_father" placeholder="amelkach_father" rows="2"></textarea>
                </div>
            </div>

            <h4>የአመልካች አድራሻ</h4>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="amelkach_ketema">የአመልካች አድራሻ ከተማ:</label>
                    <textarea class="form-control" id="amelkach_ketema" name="amelkach_ketema" placeholder="ketema" rows="2"></textarea>
                </div>
                <div class="form-group col-md-4">
                    <label for="amelkach_wereda">የአመልካች አድራሻ ወረዳ:</label>
                    <textarea class="form-control" id="amelkach_wereda" name="amelkach_wereda" placeholder="wereda" rows="2"></textarea>
                </div>
                <div class="form-group col-md-4">
                    <label for="Am_House_no">የአመልካች ቤት ቁጥር:</label>
                    <textarea class="form-control" id="Am_House_no" name="Am_House_no" placeholder="Am_House_no" rows="2"></textarea>
                </div>
            </div>

            <h2>ተጠሪ</h2>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="teteri">የተጠሪ ስም:</label>
                    <textarea class="form-control" id="teteri" name="teteri" placeholder="teteri" rows="2"></textarea>
                </div>
                <!-- <div class="form-group col-md-4">
                    <label for="teteri_father">የተጠሪ የ አባት ስም:</label>
                    <textarea class="form-control" id="teteri_father" name="teteri_father" placeholder="teteri_father" rows="2"></textarea>
                </div> -->
            </div>

            <h4>የተጠሪ አድራሻ</h4>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="teteri_ketema">የተጠሪ አድራሻ ከተማ:</label>
                    <textarea class="form-control" id="teteri_ketema" name="teteri_ketema" placeholder="ketema" rows="2"></textarea>
                </div>
                <div class="form-group col-md-4">
                    <label for="teteri_wereda">የተጠሪ አድራሻ ወረዳ:</label>
                    <textarea class="form-control" id="teteri_wereda" name="teteri_wereda" placeholder="wereda" rows="2"></textarea>
                </div>
                <div class="form-group col-md-4">
                    <label for="Te_House_no">የተጠሪ ቤት ቁጥር:</label>
                    <textarea class="form-control" id="Te_House_no" name="Te_House_no" placeholder="Te_House_no" rows="2"></textarea>
                </div>
            </div>

            

            <div class="form-group">
                <label for="type">የክሱ አይነት:</label>
                <select class="form-control" id="type" name="type">
                    <option value="">Select Type</option>
                    <?php
                    if ($types_result->num_rows > 0) {
                        while ($row = $types_result->fetch_assoc()) {
                            echo '<option value="' . $row['type_name'] . '">' . $row['type_name'] . '</option>';
                        }
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="file">Upload PDF (optional):</label>
                <input type="file" class="form-control" id="file" name="file">
            </div>
            
            <div class="form-group">
                <label for="task">ክሱ:</label>
                <input type="text" class="form-control" id="task" name="task" placeholder="Enter task">
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(document).ready(function(){
        // Your jQuery/JavaScript code here
    });
</script>
</body>
</html>
