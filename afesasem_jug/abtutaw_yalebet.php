<?php
// include ("../db/dbcon.php");
// include ("top.php");

// Initialize counts for yesena and ye_teshare
$yesena_count = 0;
$ye_teshare_count = 0;

// Fetch notifications grouped by types
$types = [
    'ቅድሚያ የማልማት መብት' => [],
    'የ ካሳ' => [],
    'ምትክ ቦታ' => []
];

// Query to fetch notifications with amelkach, teteri, case_no, and mlash
$query = mysqli_query($dbcon, "
    SELECT 
        a.id, a.type, a.amelkach, a.teteri, m.case_no, m.mlash
    FROM afesasem_re a
    LEFT JOIN afesasem_mez m ON a.id = m.notification_id
    WHERE a.comment_status = 0
");

// Organize notifications based on type and count yesena and ye_teshare
while ($row = mysqli_fetch_assoc($query)) {
    // Increment count for yesena and ye_teshare
    if ($row['mlash'] === 'yesena') {
        $yesena_count++;
    } elseif ($row['mlash'] === 'ye_teshare') {
        $ye_teshare_count++;
    }
    
    // Group notifications by type
    $types[$row['type']][] = $row;
}

?>

<!DOCTYPE html>
<html lang="en">
<!-- <head> -->
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notifications</title>
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<!-- </head>
<body> -->
  <style>
    .ssi_container {
      
      padding-left: 22% !important;
    }
  </style>
  <div class="ssi_container">
    <div class="card mt-5">
      <div class="card-header bg-info text-white">
        <h2>Notifications Overview</h2>
      </div>
      <div class="card-body">
        
        <!-- Display counts for Yesena and Ye_Teshare -->
        <div class="alert alert-info">
          <strong>Yesena:</strong> <?php echo $yesena_count; ?> notifications<br>
          <strong>Ye_Teshare:</strong> <?php echo $ye_teshare_count; ?> notifications
        </div>

        <!-- Display notifications grouped by type -->
        <?php foreach ($types as $type => $notifications): ?>
          <div class="card mb-4">
            <div class="card-header bg-primary text-white">
              <?php echo $type; ?>
            </div>
            <div class="card-body">
              <?php if (count($notifications) > 0): ?>
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th>Amelkach</th>
                      <th>Teteri</th>
                      <th>Case No</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($notifications as $notification): ?>
                      <tr>
                        <td><?php echo $notification['amelkach']; ?></td>
                        <td><?php echo $notification['teteri']; ?></td>
                        <td><?php echo $notification['case_no']; ?></td>
                        <td>
                          <?php 
                            // Check mlash value and display corresponding text
                            if ($notification['mlash'] === 'yesena') {
                              echo 'Yesena';
                            } elseif ($notification['mlash'] === 'ye_teshare') {
                              echo 'Ye_Teshare';
                            } else {
                              echo 'N/A'; // If no matching value found
                            }
                          ?>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              <?php else: ?>
                <p>No notifications available for this category.</p>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

<!-- </body>
</html>  -->
