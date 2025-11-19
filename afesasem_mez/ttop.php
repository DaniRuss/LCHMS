<?php
include ('../db/dbcon.php');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <title>Header Example</title>
</head>
<body>
<header class="header">
    <a href="home.php" class="logo" style="font-family: 'Times New Roman', serif; color: #000; font-size: 24px; background-color: #17a2b8;">Justice Burue</a>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a href="#" class="navbar-brand sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Toggle</span>
            <span class="navbar-toggler-icon"></span>
        </a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ml-auto">
                <!-- User Account Dropdown -->
                <li class="nav-item dropdown user user-menu">
                    <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                        <i class="fas fa-user"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <!-- User Info -->
                        <div class="dropdown-item text-center bg-light-blue">
                            <p style="color: #f9ffdeff; font-family: Times New Roman;">
                                <?php
                                $user = $_SESSION['storesession'];
                                $query = mysqli_query($dbcon, "SELECT * FROM assetusers WHERE asstusername='$user'");
                                $users = mysqli_fetch_array($query);
                                $ulist = $users['AssetUList'];
                                $name = $users['AssetUName'];
                                $position = $users['position'];
                                $date = $users['date'];

                                echo "Name : $name <br/>";
                                echo "Position : $position <br/>";
                                echo "<small>Registration Date : $date</small>";
                                ?>
                            </p>
                        </div>
                        <!-- User Actions -->
                        <div class="dropdown-divider"></div>
                        <div class="text-center">
                            <a href="changeusername.php?AssetUList=<?php echo base64_encode($ulist); ?>" class="btn btn-info">
                                <i class="fas fa-edit"></i> Change Username
                            </a>
                            <br/><br/>
                            <button class="btn btn-info" data-toggle="modal" data-target="#pass">
                                <i class="fas fa-edit"></i> Change Password
                            </button>
                            <br/><br/>
                            <a href="../login.php" class="btn btn-warning">
                                <i class="fas fa-lock"></i> Logout
                            </a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
</header>

<!-- Include Bootstrap and jQuery scripts -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
