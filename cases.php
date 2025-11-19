<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Data</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        /* Additional CSS styles can be added here */
    </style>
</head>
<body>

<div class="container">
    <h2>Registered Cases</h2>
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
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Database connection parameters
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

                // SQL query to retrieve data from the 'mezgeb' table, ordered by id
                $sql = "SELECT id, case_no, case_sub_type, stage_of_case, registration_date, first_hearing_date FROM mezgeb ORDER BY id ASC";

                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    // Output data of each row
                    $row_number = 1; // Initialize a row counter
                    while($row = $result->fetch_assoc()) {
                        $status = $row["stage_of_case"] == "Closed" ? "Closed" : "Pending";
                        echo "<tr>";
                        echo "<th scope='row'>". $row_number++ ."</th>";
                        echo "<td class='case-no'>". $row["case_no"]. "</td>";
                        echo "<td>". $row["case_sub_type"]. "</td>";
                        echo "<td class='stage-of-case'>". $row["stage_of_case"]. "</td>";
                        echo "<td>". $row["registration_date"]. "</td>";
                        echo "<td>". $row["first_hearing_date"]. "</td>";
                        echo "<td class='status'>". $status ."</td>";
                        echo "<td>
                                <div class='dropdown'>
                                    <button class='btn btn-secondary dropdown-toggle' type='button' id='dropdownMenuButton' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                                        ...
                                    </button>
                                    <div class='dropdown-menu' aria-labelledby='dropdownMenuButton'>
                                        <a class='dropdown-item' href='#'>View</a>
                                        <a class='dropdown-item' href='#'>Edit</a>
                                        <a class='dropdown-item delete-action' href='#' data-case-no='". $row["case_no"] ."'>Delete</a>
                                    </div>
                                </div>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='8'>0 results</td></tr>";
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
<script>
    $(document).ready(function() {
        $('.delete-action').on('click', function(e) {
            e.preventDefault(); // Prevent default link behavior

            var caseNo = $(this).data('case-no');
            var row = $(this).closest('tr');

            $.ajax({
                type: "POST",
                url: "update_stage.php",
                data: { case_no: caseNo, stage_of_case: 'Closed' },
                success: function(response) {
                    console.log(response); // Log the response for debugging
                    if (response.trim() === 'Record updated successfully') {
                        row.find('.status').text('Closed');
                    } else {
                        console.error('Failed to update record: ' + response);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error: ' + status + error);
                }
            });
        });
    });
</script>

</body>
</html>
