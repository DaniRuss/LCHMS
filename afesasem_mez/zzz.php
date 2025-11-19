

<style>
        .cl_container {
            width: 100% !important;
            /* padding-top: -100px; */
            padding-left: 20% !important;
        }
        .custom-card {
            padding: 20px;
            margin-top: -40px !important;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 10px;
            
        }
        .custom-card h2 {
            padding-left: 300px;
        }
    </style>
    


<div class="cl_container">
    <div class="custom-card">
        <h2>የተዘጉ ክሶች</h2>
        <div class="table-responsive">
            <table class="table table-striped table-dark">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th>መዝገብ ቁጥር</th>
                        <th>Case Sub Type</th>
                        <!-- <th>ክስ ያለበት ደረጃ</th> -->
                        <th>ክሱ የተመዘገበበት ቀን</th>
                        <th>የ ችሎቱ ቀን</th>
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
                    
                    // SQL query to retrieve data from the 'afesasem_mez' table where stage_of_case is 'Closed'
                    $sql = "SELECT case_no, case_sub_type, stage_of_case, registration_date, first_hearing_date, mlash FROM afesasem_mez ORDER BY id ASC";
                    
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        // Output data of each row
                        $row_number = 1; // Initialize a row counter
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<th scope='row'>". $row_number++ ."</th>";
                            echo "<td>". $row["case_no"]. "</td>";
                            // echo "<td>". $row["case_sub_type"]. "</td>";
                            echo "<td>". $row["stage_of_case"]. "</td>";
                            echo "<td>". $row["registration_date"]. "</td>";
                            echo "<td>". $row["first_hearing_date"]. "</td>";
                        
                            // Check the value of 'mlash' and print the corresponding text
                            if ($row["mlash"] == 'yesena') {
                                echo "<td>የ ጰና</td>"; // Display የ ጰና for 'yesena'
                            } elseif ($row["mlash"] == 'ye_teshare') {
                                echo "<td>የ ተሻረ</td>"; // Display የ ተሻረ for 'ye_teshare'
                            } else {
                                echo "<td>". $row["mlash"]. "</td>"; // If no match, display the original value
                            }
                        
                            echo "</tr>";
                        }
                        
                    } else {
                        echo "<tr><td colspan='7'>No closed cases found</td></tr>";
                    }
                    
                    $conn->close();
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


 


