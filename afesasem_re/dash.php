<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Type Names and Count</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-custom {
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            
            
        }
        .card-header-custom {
            background-color: #007bff;
            color: white;
            border-radius: 15px 15px 0 0;
        }
        .card-footer-custom {
            background-color: #f8f9fa;
            border-radius: 0 0 15px 15px;
        }
        .card-text-custom {
            font-size: 1.2rem;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col-lg-6 col-md-12 col-sm-12">
            <!-- Total Types Card -->
            <div class="card card-custom">
                <div class="card-header card-header-custom">
                    <h3>የክስ ብዛት</h3>
                </div>
                <div class="card-body">
                    <p class="card-text card-text-custom">
                        <?php
                        $query1 = mysqli_query($dbcon, "SELECT COUNT(type_name) as type_count FROM types");
                        $row1 = mysqli_fetch_array($query1);
                        $type_count = $row1['type_count'];
                        echo number_format($type_count);
                        ?>
                    </p>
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
                    <h3>የክስ አይነት</h3>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <?php
                        $query2 = mysqli_query($dbcon, "SELECT type_name FROM types");
                        while ($row2 = mysqli_fetch_array($query2)) {
                            echo "<li class='list-group-item'>" . $row2['type_name'] . "</li>";
                        }
                        ?>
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
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
</body>
</html>
