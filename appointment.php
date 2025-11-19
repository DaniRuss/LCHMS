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

$taskData = null;
$firstHearingDate = null;

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $unique_message = isset($_POST['message']) ? $conn->real_escape_string($_POST['message']) : '';

    // Retrieve the task data based on the unique message
    $sql = "SELECT abatuta.*, mezgeb.first_hearing_date 
            FROM abatuta 
            LEFT JOIN mezgeb ON abatuta.id = mezgeb.notification_id 
            WHERE abatuta.message = '$unique_message'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $taskData = $result->fetch_assoc();
        $firstHearingDate = $taskData['first_hearing_date'];
    } else {
        echo '<script>
                window.onload = function() {
                    alert("No data found for the provided message.");
                };
              </script>';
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
<title>Retrieve Task Details</title>
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<style>
  body {
    font-family: Arial, sans-serif;
    background-color: #f3f3f3;
  }

  .container-form {
    background-color: #f9f9f9;
    padding: 20px;
    border-radius: 10px;
    margin-top: 20px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  }
</style>
</head>
<body>
<div class="container">
  <div class="container-form">
    <h1>Retrieve Task Details</h1>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
      <div class="form-group">
        <label for="message">Enter Your Unique Message:</label>
        <input type="text" class="form-control" id="message" name="message" placeholder="Enter your unique message" required>
      </div>
      <button type="submit" class="btn btn-primary">Submit</button>
    </form>

    <?php if ($taskData): ?>
      <div class="mt-4">
        <h2>Task Details</h2>
        <p><strong>Task:</strong> <?php echo htmlspecialchars($taskData['Enter_Task']); ?></p>
        <p><strong>Type:</strong> <?php echo htmlspecialchars($taskData['type']); ?></p>
        <p><strong>Amelkach:</strong> <?php echo htmlspecialchars($taskData['amelkach']); ?></p>
        <p><strong>Teteri:</strong> <?php echo htmlspecialchars($taskData['teteri']); ?></p>
        <?php if ($taskData['pdf']): ?>
          <p><strong>PDF:</strong> <a href="uploads/<?php echo htmlspecialchars($taskData['pdf']); ?>" target="_blank">View PDF</a></p>
        <?php endif; ?>
        <?php if ($firstHearingDate): ?>
          <p><strong>First Hearing Date:</strong> <?php echo htmlspecialchars($firstHearingDate); ?></p>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
