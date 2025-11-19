<?php
// include ("../db/dbcon.php");
include ("top.php");

// Fetch notifications grouped by types
$types = [
    'ቅድሚያ የማልማት መብት' => [],
    'የ ካሳ' => [],
    'ምትክ ቦታ' => []
];

// Query to fetch notifications with amelkach, teteri, and case_no
$query = mysqli_query($dbcon, "
    SELECT 
        a.id, a.type, a.amelkach, a.teteri, m.case_no
    FROM afesasem_re a
    LEFT JOIN afesasem_mez m ON a.id = m.notification_id
    WHERE a.comment_status = 1 AND a.view_status = 1
");

// Organize notifications based on type
while ($row = mysqli_fetch_assoc($query)) {
    $types[$row['type']][] = $row;
}

?>

<!-- <!DOCTYPE html>
<html lang="en"> -->
<!-- <head> -->
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notifications</title>
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<!-- </head> -->
<!-- <body> -->
  <style>
    .sss_container {
      padding-left: 22% !important;
    }
  </style>
  <div class="sss_container">
    
    <h2>Notifications</h2>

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
                      <a href="view_details.php?id=<?php echo $notification['id']; ?>" class="btn btn-info btn-sm">View</a>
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
  <?php include ("side.php") ?>
 
<!-- </body> -->
<!-- </html>  -->
