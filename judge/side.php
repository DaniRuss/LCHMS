<!-- <!DOCTYPE html>
<html lang="en"> -->

<!-- <head> -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">

    <!-- Font Awesome CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <!-- Custom CSS for sidebar -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        /* Adjustments for the sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            padding: 48px 0 0;
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, 0.1);
            width: 250px; 
            height: 100%; /* Ensure sidebar covers entire height */
            overflow-y: auto; /* Enable vertical scrolling */
        }
        .sidebar-image {
            position: relative;
            padding-top: 20px;
            overflow-x: hidden;
            overflow-x: hidden;
            overflow-y: auto;
            margin-top: -60px;
            margin-left: -50px;
            background-color: #f8f9fa;
        }
        .sidebar-sticky {
            position: relative;
            top: 0;
            height: calc(100vh - 48px);
            padding-top: 20px;
            overflow-x: hidden;
            overflow-y: auto;
            margin: -20px;
            
        }

        .sidebar .nav-link {
            font-weight: 500;
            color: #333;
        }

        .sidebar .nav-link.active {
            color: #007bff;
            margin-top: -50px;
        }

        .sidebar .nav-link:hover {
            color: #007bff;
        }

        /* Adjust main content to make space for sidebar */
        .main-content {
            margin-left: 250px; /* Same width as sidebar */
            padding: 20px;
            padding-top: 68px; /* Adjusted to account for the height of the fixed navbar */
        }

        .submenu {
            display: none;
            list-style: none;
            padding-left: 0;
        }

        .submenu li {
            padding: 8px 0;
            margin-left: 20px;
        }

        .submenu li a {
            color: #555;
            text-decoration: none;
        }

        .submenu li a:hover {
            color: #007bff;
        }

        /* Styling for the image */
        .sidebar-image {
            width: 100%;
            padding: 20px;
            text-align: center;
        }
    </style>

    <title>Pharmacy Table</title>
<!-- </head> -->

<!-- <body> -->
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
                <div class="sidebar-image">
                    <img src="..\img\images-removebg-preview.png" alt="Sidebar Image">
                </div>
                <div class="position-sticky">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="#" onclick="toggleSubMenu('dashboard_submenu')">
                                <i class="fas fa-tachometer-alt"></i> Dashboard <i class="fas fa-chevron-down"></i>
                            </a>
                            <ul id="dashboard_submenu" class="submenu">
                                <li><a href="today.php"><i class="fas fa-circle"></i> የዛሬ የፍርድ ውሎ</a></li>
                                <!-- <li><a href="edit_stage_of_case.php"><i class="fas fa-circle"></i> Level2</a></li> -->
                                <!-- <li><a href="cc.php"><i class="fas fa-circle"></i> Level3</a></li> -->
                                <!-- <li><a href="#"><i class="fas fa-circle"></i> Level4</a></li> -->
                            </ul>
                        </li>
                        <!-- <li class="nav-item">
                            <a class="nav-link" href="#" onclick="toggleSubMenu('cases_submenu')">
                                <i class="bi bi-bank"></i> Cases <i class="fas fa-chevron-down"></i>
                            </a>
                            <ul id="cases_submenu" class="submenu">
                                <li><a href="cases.php"><i class="fas fa-circle"></i> All Cases</a></li>
                                <li><a href="pending_cases.php"><i class="fas fa-circle"></i> pending Cases</a></li>
                                <li><a href="closed_cases.php"><i class="fas fa-circle"></i> Closed Cases</a></li>
                                
                            </ul>
                        </li> -->
                        <!-- <li class="nav-item">
                            <a class="nav-link" href="judges.php">
                                <i class="fas fa-store"></i> ዳኛ
                            </a>
                        </li> -->
                        <!-- <li class="nav-item">
                            <a class="nav-link" href="damage_list.php">
                                <i class="bi bi-gear"></i></i> Settings
                            </a>
                        </li> -->
                        <!-- <li class="nav-item">
                            <a class="nav-link" href="manage_types.php">
                                <i class="fas fa-exclamation-triangle"></i> Case Type
                            </a>
                        </li> -->
                        <!-- <li class="nav-item">
                            <a class="nav-link" href="appointment.php">
                                <i class="bi bi-calendar-week"></i> Appointment
                            </a>
                        </li> -->
                        <!-- <li class="nav-item">
                            <a class="nav-link" href="final.php">
                                <i class="bi bi-calendar-week"></i> Final
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="client.php">
                                <i class="bi bi-person-add"></i> Client
                            </a>
                        </li> -->
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="main-content col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <!-- Content goes here -->
            </main>
        </div>
    </div>

    <!-- Bootstrap JS (Optional, if needed) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script>
    <script>
        function toggleSubMenu(submenuId) {
            var submenu = document.getElementById(submenuId);
            if (submenu.style.display === "none" || submenu.style.display === "") {
                submenu.style.display = "block";
            } else {
                submenu.style.display = "none";
            }
        }
    </script>
<!-- </body>

</html> -->
