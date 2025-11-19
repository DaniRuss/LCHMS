<!DOCTYPE html>
<html>
<head>
    <title>Check ID and Type</title>
</head>
<body>
    <h2>Enter ID and Type</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <label for="id">ID:</label>
        <input type="text" id="id" name="id" required><br><br>

        <label for="type">Type:</label>
        <input type="text" id="type" name="type" required><br><br>

        <?php
        // Check if form is submitted and ID and Type match
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Connect to MySQL database
            $servername = "localhost"; // Change this if your database is hosted elsewhere
            $username = "root"; // Your MySQL username
            $password = ""; // Your MySQL password
            $database = "registral"; // Your database name
            $conn = new mysqli($servername, $username, $password, $database);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Retrieve form data
            $id = $_POST['id'];
            $type = $_POST['type'];

            // Check if ID and Type match in the database
            $sql = "SELECT * FROM abatuta WHERE id='$id' AND type='$type'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                echo '<label for="comment">Comment:</label>';
                echo '<input type="text" id="comment" name="comment" required><br><br>';
                
                // If comment is submitted, insert into 'kireta' table
                if(isset($_POST['submit_comment']) && isset($_POST['comment'])){
                    $comment = $_POST['comment'];
                    $sql_insert = "INSERT INTO kireta (kireta) VALUES ('$comment')";
                    if ($conn->query($sql_insert) === TRUE) {
                        echo "Comment added successfully.";
                    } else {
                        echo "Error: " . $sql_insert . "<br>" . $conn->error;
                    }
                }
            } else {
                echo "ID and Type do not match.";
            }

            // Close MySQL connection
            $conn->close();
        }
        ?>
        
        <input type="submit" name="submit_comment" value="Submit Comment">
    </form>
</body>
</html>
