<?php
// Database connection (update the credentials with your own)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "registral";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL query to count yesena and ye_teshare
$sql = "SELECT 
            SUM(CASE WHEN mlash = 'yesena' THEN 1 ELSE 0 END) AS yesena_count,
            SUM(CASE WHEN mlash = 'ye_teshare' THEN 1 ELSE 0 END) AS ye_teshare_count
        FROM afesasem_mez";
$result = $conn->query($sql);

// Fetch the result
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $yesena_count = $row['yesena_count'];
    $ye_teshare_count = $row['ye_teshare_count'];
} else {
    $yesena_count = 0;
    $ye_teshare_count = 0;
}

$conn->close();
?>




    <style>
        .containerx {
          padding-top: 2% !important;
          margin-left: 20% !important;
          border-left: 20% !important;
          overflow: hidden;
        }
        .card-custom {
            border-radius:0%;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            
        }
        .card-header.card-header-custom {
            background-color: #007bff;
            color: white;
            border-radius: 0;
        }
        .card-footer-custom {
            background-color: #3c8dbc;
            border-radius: 0;
        }
        .card-text-custom {
            font-size: 1.2rem;
            font-weight: bold;
        }
    </style>


<div class="containerx">
    <div class="row">
        <div class="col-lg-6 col-md-12 col-sm-12">
            <!-- Total Types Card -->
            <div class="card card-custom">
                <div class="card-header card-header-custom">
                    <h3>የፀና</h3>
                </div>
                <div class="card-body">
                <div><?php echo $yesena_count; ?></div>
                </div>
                <div class="card-footer card-footer-custom">
                    <a href="#" class="btn btn-primary">More <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div><!-- ./col -->

        <div class="col-lg-6 col-md-12 col-sm-12">
            <!-- Type Names Card -->
            <div class="card card-custom">
                <div class="card-header card-header-custom">
                    <h3>የተሻረ</h3>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                    <div><?php echo $ye_teshare_count; ?></div>  
                    </ul>
                </div>
                <div class="card-footer card-footer-custom">
                    <a href="#" class="btn btn-primary">More <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div><!-- ./col -->
    </div><!-- /.row -->
</div><!-- /.container -->

<!-- Include Bootstrap CSS and JS -->



