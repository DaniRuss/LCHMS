<?php
include '../db/dbcon.php';
session_start();

// Check if user session is set
if (!isset($_SESSION['kpadminserssession'])) {
    header("location: ../index.php"); // Redirect to login page if session is not set
    exit; // Stop script execution
}

// Get user information from session
$user = $_SESSION['kpadminserssession'];
$query1 = mysqli_query($dbcon, "SELECT * FROM assetusers WHERE asstusername='$user'");
$rec1 = mysqli_fetch_array($query1);
$ulist = $rec1['AssetUList'];
$orgid = $rec1['org'];
$date = date('Y-m-d'); // No need for escaping as it's a simple date

// Function to make a drug request
function makeDrugRequest($dbcon, $stockID, $quantity, $patientID, $requestBy, $receivedBy, $date) {
    // Check if requested quantity is available in stock
    $checkStockQuery = "SELECT qty FROM stock WHERE stockid = $stockID";
    $stockResult = mysqli_query($dbcon, $checkStockQuery);

    if ($stockResult && mysqli_num_rows($stockResult) > 0) {
        $row = mysqli_fetch_assoc($stockResult);
        $availableStock = $row['qty'];

        if ($availableStock >= $quantity) {
            // Proceed with the request
            $insertQuery = "INSERT INTO drugrequest (patientlist, stockid, drugqty, status, requestby, recivedby, date)
                            VALUES ('$patientID', '$stockID', '$quantity', 'first', '$requestBy', '$receivedBy', '$date')";
            $result = mysqli_query($dbcon, $insertQuery);

            if ($result) {
                // Update stock quantity
                $newStockQty = $availableStock - $quantity;
                $updateStockQuery = "UPDATE stock SET qty = $newStockQty WHERE stockid = $stockID";
                mysqli_query($dbcon, $updateStockQuery);
                return true; // Request successful
            }
        }
    }
    return false; // Insufficient stock or query error
}

// Handle form submission
if (isset($_POST['submit'])) {
    $patientlist = mysqli_real_escape_string($dbcon, $_POST['patientlist']);
    $userlist = mysqli_real_escape_string($dbcon, $_POST['userlist']);

    // Loop through submitted stock items
    foreach ($_POST['stockid'] as $index => $stockid) {
        $stockID = mysqli_real_escape_string($dbcon, $stockid);
        $drugrequest = mysqli_real_escape_string($dbcon, $_POST['drugrequest'][$index]);

        // Make drug request
        if (!makeDrugRequest($dbcon, $stockID, $drugrequest, $patientlist, $ulist, $userlist, $date)) {
            // Request failed, show error message and exit loop
            echo "<script>alert('Request Unsuccessful, Please Try Again!');location.replace('requestquestions1.php');</script>";
            exit; // Stop script execution
        }
    }

    // Update ptransferlist status
    $update_query = "UPDATE ptransferlist SET status = 'traspha' WHERE patientlist = '$patientlist'";
    $update_result = mysqli_query($dbcon, $update_query);

    // Check if update was successful
    if ($update_result) {
        // All operations successful, redirect
        echo "<script>alert('Request Successful!');location.replace('requestquestions1.php');</script>";
    } else {
        // Update failed, show error message
        echo "<script>alert('Update Unsuccessful, Please Try Again!');location.replace('requestquestions1.php');</script>";
    }
}
?>
