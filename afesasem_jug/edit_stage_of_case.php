<?php
include("../db/dbcon.php");

// Handle form submission to add or edit stage_of_case values
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['new_stage'])) {
        $new_stage = $_POST['new_stage'];
        
        // You can add your logic to insert this new value into a table if you are maintaining these stages in a table.
        // For simplicity, let's assume we are displaying these values dynamically and not storing them in the database.
        echo "New stage added: " . htmlspecialchars($new_stage);
    }
}

// Close connection
$dbcon->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Stage of Case</title>
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card">
          <div class="card-header">Add or Edit Stage of Case</div>
          <div class="card-body">
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
              <div class="form-group">
                <label for="new_stage">New Stage of Case:</label>
                <input type="text" class="form-control" id="new_stage" name="new_stage" required>
              </div>
              <input type="submit" class="btn btn-primary" value="Submit">
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Bootstrap and jQuery scripts -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
