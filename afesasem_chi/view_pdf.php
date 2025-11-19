<?php
include("../db/dbcon.php"); // This already includes db/dbcon.php and initializes the connection

if (isset($_GET['afesasem_re_id'])) {
    $afesasem_re_id = $_GET['afesasem_re_id'];

    // Fetch the PDF filename from the database
    $sql_fetch_pdf = "SELECT pdf FROM afesasem_re WHERE id = ?";
    $stmt = $dbcon->prepare($sql_fetch_pdf);
    $stmt->bind_param("i", $afesasem_re_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $pdf_filename = $row['pdf'];

        if ($pdf_filename) {
            // Path to the PDF file
            $pdf_path = "../Registration/uploads/" . $pdf_filename;

            if (file_exists($pdf_path)) {
                // Set headers to display PDF in the browser
                header('Content-Type: application/pdf');
                header('Content-Disposition: inline; filename="' . basename($pdf_filename) . '"');
                header('Content-Transfer-Encoding: binary');
                header('Content-Length: ' . filesize($pdf_path));
                header('Cache-Control: private, must-revalidate');
                header('Pragma: public');

                // Output the PDF file
                readfile($pdf_path);
                exit;
            } else {
                echo "PDF file not found.";
            }
        } else {
            echo "No PDF available.";
        }
    } else {
        echo "No PDF found with the provided ID.";
    }
} else {
    echo "No afesasem_re ID provided.";
}

$dbcon->close();
?>
