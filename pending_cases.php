<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending Cases</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        /* Additional CSS styles can be added here */
    </style>
</head>
<body>

<div class="container">
    <h2>Pending Cases</h2>
    <div class="table-responsive">
        <table class="table table-striped table-dark">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th>Case No</th>
                    <th>Case Sub Type</th>
                    <th>Stage of Case</th>
                    <th>Registration Date</th>
                    <th>First Hearing Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Database connection parameters
                $servername = "localhost"; // Change this to your MySQL server hostname
                $username = "root"; // Change this to your MySQL username
                $password = ""; // Change this to your MySQL password
                $dbname = "registral"; // Change this to your database name

                // Create connection
                $conn = new mysqli($servername, $username, $password, $dbname);

                // Check connection
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                // SQL query to retrieve data from the 'mezgeb' table where stage_of_case is not 'Closed'
                $sql = "SELECT case_no, case_sub_type, stage_of_case, registration_date, first_hearing_date FROM mezgeb WHERE stage_of_case != 'Closed' ORDER BY case_no ASC";

                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    // Output data of each row
                    $row_number = 1; // Initialize a row counter
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<th scope='row'>". $row_number++ ."</th>";
                        echo "<td>". $row["case_no"]. "</td>";
                        echo "<td>". $row["case_sub_type"]. "</td>";
                        echo "<td>". $row["stage_of_case"]. "</td>";
                        echo "<td>". $row["registration_date"]. "</td>";
                        echo "<td>". $row["first_hearing_date"]. "</td>";
                        echo "<td>Pending</td>"; // Since we're only displaying pending cases
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>No pending cases found</td></tr>";
                }

                $conn->close();
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
