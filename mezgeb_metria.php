<?php include('header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasks</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"> <!-- Include Font Awesome CSS -->
    <style>
        body {
            background-color: #f8f9fa;
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #007bff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            background-color: #fff;
            box-shadow: 0px 0px 10px 0px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #007bff;
            color: #fff;
        }

        td a {
            color: #007bff;
            text-decoration: none;
            transition: color 0.3s; /* Added transition for smoother color change */
        }

        td a:hover {
            color: #0056b3; /* Change color on hover */
            font-weight: bold; /* Increase font weight on hover */
        }

        /* Hover effect for "Read" and "Sign" links */
        .action-link:hover {
            color: #0056b3; /* Change color on hover */
            text-decoration: underline; /* Add underline on hover */
        }

        .search-form {
            margin-bottom: 20px;
        }

        .search-input {
            width: 70%;
        }

        .search-button {
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Tasks</h1>

        <!-- Search form -->
        <form action="#" method="GET" class="search-form">
            <div class="input-group">
                <input type="text" name="id" class="form-control search-input" placeholder="Enter ID">
                <div class="input-group-append">
                    <button type="submit" class="btn btn-primary search-button"><i class="fas fa-search"></i></button> <!-- Added Font Awesome icon class -->
                </div>
            </div>
        </form>

        <?php
        // Database connection
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "registral";

        $conn = new mysqli($servername, $username, $password, $dbname);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Fetch data from abatuta table
        $sql = "SELECT * FROM abatuta";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo "<table>";
            echo "<thead>";
            echo "<tr>";
            echo "<th>text</th>";
            echo "<th>Type</th>";
            
            echo "<th>Actions</th>"; // Added column for actions
            echo "</tr>";
            echo "</thead>";
            echo "<tbody>";

            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["Enter_Task"] . "</td>";
                echo "<td>" . $row["type"] . "</td>";
                //echo "<td>" . $row["signature"] . "</td>";
                echo "<td>";
                //echo "<a href='read.php' class='action-link'>Read</a> | <a href='sign.php' class='action-link'>Sign</a>"; // Added links for "Read" and "Sign"
                echo "<a href='mezgeb_metria_read.php?text=" . urlencode($row["Enter_Task"]) . "&type=" . urlencode($row["type"]) . "' class='action-link'>Read</a> | ";
                //echo "<a href='sign.php?text=" . urlencode($row["text"]) . "&type=" . urlencode($row["type"]) . "' class='action-link'>Sign</a>";
                

                echo "</td>";
                echo "</tr>";
            }

            echo "</tbody>";
            echo "</table>";
        } else {
            echo "No tasks found.";
        }

        // Close connection
        $conn->close();
        ?>
    </div>
</body>
</html>
