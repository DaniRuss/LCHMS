
<?php
// Establishing the database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "registral";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the 'mezgeb_signature' parameter is provided
    if(isset($_POST["mezgeb_signature"])) {
        $mezgeb_signature = $_POST["mezgeb_signature"];

        // Prepare and bind the INSERT statement
        $stmt = $conn->prepare("INSERT INTO mezgeb (mezgeb_signature) VALUES (?)");
        $stmt->bind_param("s", $mezgeb_signature);

        // Execute the statement
        $stmt->execute();

        echo "Task signed successfully.";

        // Close the statement
        $stmt->close();
    } else {
        echo "Signature is missing.";
    }
}

// Fetch 'chilot_signature' from the 'metria' table
$chilot_signature = '';
$sql = "SELECT chilot_signature FROM metria LIMIT 1";
$result = $conn->query($sql);

if ($result === false) {
    echo "Error: " . $conn->error;
} else {
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
      
        $chilot_signature = $row["chilot_signature"];
    } else {
        echo "No data found in 'metria' table.";
    }
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Read Task</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #007bff;
        }
        p {
            margin-bottom: 10px;
        }
        .print-button {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Task Details</h2>
        <p><strong>Text:</strong> <?php echo isset($_GET['text']) ? $_GET['text'] : ''; ?></p>
        <p><strong>Type:</strong> <?php echo isset($_GET['type']) ? $_GET['type'] : ''; ?></p>
        <p><strong>Chilot Signature:</strong> <?php echo $chilot_signature; ?></p>
        
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
            <label for="mezgeb_signature">Signature:</label>
            <input type="text" id="mezgeb_signature" name="mezgeb_signature" required>
            <button type="submit">Sign Task</button>
        </form>
        
        <button class="print-button" onclick="window.print()">Print</button>
        
        <a href="mezgeb.php">Back to Tasks</a>
    </div>
</body>
</html>
