<?php
$text = $_GET['text'];
$type = $_GET['type'];
$signature = $_GET['signature'];

if (!$text || !$type || !$signature) {
    die("Task details not provided.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #007bff;
        }
        p {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Task Details</h2>
        <p><strong>Text:</strong> <?php echo $text; ?></p>
        <p><strong>Type:</strong> <?php echo $type; ?></p>
        <p><strong>Signature:</strong> <?php echo $signature; ?></p>
        <a href="index.php">Back to Tasks</a>
    </div>
</body>
</html>
