<?php include ('header.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Justice Bureau Dashboard</title>
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <style>
    
    .aa {
      padding-left: 200px;
      margin-inline-end: auto;
    }
    .container-fluid {
      padding-top: 20px;
      
    }

    .card {
      margin-bottom: 20px;
    }

    .card-header {
      background-color: #004d7a;
      color: #fff;
    }

    .card-header h3 {
      margin-bottom: 0;
    }

    /* Style for links */
    .card-header a {
      color: #fff;
      text-decoration: none;
    }

    .card-header a:hover {
      color: #20c997; /* Change color on hover */
      text-decoration: underline; /* Underline on hover */
    }
  </style>
</head>
<body>
<?php include ('sidebare.php'); ?>
<div class="aa">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-6">
        <div class="card">
          <div class="card-header">
            <h3><a href="mezgeb_record.php">MEzgeb_bat</a></h3>
          </div>
          <div class="card-body">
            <p>This section can display your tasks or to-do list.</p>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card">
          <div class="card-header">
            <h3><a href="mezgeb_metria.php">chelot</a></h3>
          </div>
          <div class="card-body">
            <p>This section can display notifications or alerts.</p>
          </div>
        </div>
      </div>
  </div>
</div>


  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
