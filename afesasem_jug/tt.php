<?php
// Database connection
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

// Get the current date
$current_date = date('Y-m-d');

// SQL query to fetch data with JOIN
$sql = "SELECT 
            m.first_hearing_date, 
            m.stage_of_case, 
            a.Enter_Task, 
            a.type, 
            a.amelkach, 
            a.teteri 
        FROM 
            afesasem_mez m 
        JOIN 
            abatuta a 
        ON 
            m.notification_id = a.id 
        WHERE 
            m.first_hearing_date = '$current_date'";
$result = $conn->query($sql);

// Start HTML
?>

<style>
    .card-body {
            /* background-color: #f8f9fa; */
            padding-top: 10px !important;
            padding-left: 300px !important;
            /* padding-top: 1000px !important; */
            width: 1000px !important;
    }
    .card-body h5 {
        padding-left: 400px !important;
        

    }

    .xy {
        padding-left: 10000px !important;
        padding-top: 100px;
    }

    .card {
        margin: 20px auto;
        max-width: 1200px;
        width: 1000px;
        display: flex;
        padding-left: 10px;

    }

    .card-title {
        margin-bottom: 20px;
        
        margin-right: 20% !important;
    }

    .table th,
    .table td {
        text-align: center;
    }

    .table {
        margin-bottom: 0;
    }
</style>

        <div class="card-body">
            <h5 class="card-title">የ ዛሪ የ ፍርድ ችሎት</h5>
            <table class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th scope="col">የ ችሎት ቀን</th>
                        <!-- <th scope="col">የ ክሱ ሂደት</th> -->
                        <!-- <th scope="col">ማመልከቻ</th> -->
                        <th scope="col">የ ክሱ አይነት</th>
                        <th scope="col">አመልካች</th>
                        <th scope="col">ተተሪ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Fetch data and display in table rows
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo '<tr>
                <td>' . htmlspecialchars($row["first_hearing_date"]) . '</td>
                // <td>' . htmlspecialchars($row["stage_of_case"]) . '</td>
                // <td>' . htmlspecialchars($row["Enter_Task"]) . '</td>
                <td>' . htmlspecialchars($row["type"]) . '</td>
                <td>' . htmlspecialchars($row["amelkach"]) . '</td>
                <td>' . htmlspecialchars($row["teteri"]) . '</td>
              </tr>';
                        }
                    } else {
                        echo '<tr><td colspan="6">No data available for today</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    

<?php
// Close connection
$conn->close();
?>