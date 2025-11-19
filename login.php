<?php
include_once 'db/dbcon.php';
session_start();

if (isset($_POST['login'])) {
  $username = trim($_POST['username']);
  $pwd = trim($_POST['password']);
  
  // Sanitize user input
  $username = stripslashes($username);
  $pwd = stripslashes($pwd);
  $username = mysqli_real_escape_string($dbcon, $username);
  $pwd = mysqli_real_escape_string($dbcon, $pwd);

  // CAPTCHA validation
  // $captcha = $_POST['captcha'];
  // if ($_SESSION['captcha'] != $captcha) {
  //   echo "<script>alert('Incorrect CAPTCHA. Please try again.');location.replace('index.php')</script>";
  // } else {
    // Query database for user credentials
    $result = mysqli_query($dbcon, "SELECT * FROM assetusers WHERE asstusername = '$username'");
    
    if ($row = mysqli_fetch_array($result)) {
      // Check if the user is active and has the correct role, password
      if ($row['status'] == 'on' && password_verify($pwd, $row['pwd'])) {
        $_SESSION['kpadminserssession'] = $row['asstusername'];
        
        // Redirect based on user role
        switch ($row['userroletype']) {
          case 'syadmin':
            header("Location:supperadminspage/home.php");
            break;
          case 'orgadmins':
            header("Location:orgadminspage/home.php");
            break;
          case 'Registration':
            $_SESSION['storesession'] = $row['asstusername'];
            header("Location:Registration/ddd.php");
            break;
          case 'Mezgeb':
            $_SESSION['storesession'] = $row['asstusername'];
            header("Location:mezgeb/home.php");
            break;
          case 'clinicuser':
            header("Location:assetrequestissue/home.php");
            break;
          case 'judge':
            $_SESSION['storesession'] = $row['asstusername'];
            header("Location:judge/home.php");
            break;
          case 'chilot':
            header("Location:chilot/home.php");
            break;
          case 'afesasem_re':
            $_SESSION['storesession'] = $row['asstusername'];
            header("Location:afesasem_re/ddd.php");
            break;
          case 'afesasem_mez':
            // $_SESSION['kpadminserssession'] = $row['asstusername'];
            header("Location:afesasem_mez/home.php");
            break;
          case 'afesasem_chi':
            // $_SESSION['kpadminserssession'] = $row['asstusername'];
            header("Location:afesasem_chi/home.php");
            break;
          case 'afesasem_jug':
            // $_SESSION['kpadminserssession'] = $row['asstusername'];
            header("Location:afesasem_jug/home.php");
            break;
          default:
            echo "<script>alert('User role not recognized.');location.replace('index.php')</script>";
        }
      } else {
        echo "<script>alert('Incorrect username or password!');location.replace('index.php')</script>";
      }
    } else {
      echo "<script>alert('Incorrect username or password!');location.replace('index.php')</script>";
    }
  }
// }
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
  <link href="css/boot.css" rel="stylesheet" type="text/css">
  <link href="css/dtboot.css" rel="stylesheet" type="text/css">
  <link href="css/font.css" rel="stylesheet" type="text/css">
  <link href="css/icons.css" rel="stylesheet" type="text/css">
  <link href="assets/css/style.css" rel="stylesheet">
  <style>
    body, html {
      margin: 0;
      padding: 0;
      height: 100%;
      font-family: Arial, sans-serif;
      overflow: hidden;
    }
    .login-background {
      background-image: url('img/lo.jpg'); /* Replace with your image path */
      background-size: cover;
      background-position: center;
      height: 100%;
      width: 100%;
      position: absolute;
      top: 0;
      left: 0;
      
    }
    .container {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 400px;
      margin: 100px auto;
      padding: 20px;
      background-color: rgba(255, 255, 255, 0.9); /* Slight white background for better readability */
      border-radius: 8px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .form-control {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 16px;
    }
    .btn {
      width: 100%;
      padding: 10px;
      background-color: #007BFF;
      color: white;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
    }
    .btn:hover {
      background-color: #0056b3;
    }
    label {
      font-size: 14px;
      color: #333;
    }
  </style>
</head>
<body>
  <div class="login-background"></div>
  <div class="container">
    <form action="" method="post">
      <div>
        <label for="username">User Name</label>
        <input type="text" id="username" name="username" class="form-control" placeholder="Enter User Name" required>
      </div>
      <div>
        <label for="password">Password</label>
        <input type="password" id="myInput" name="password" class="form-control" placeholder="Enter Password" required minlength="6">
        <input type="checkbox" onclick="togglePassword()"> Show Password
      </div>
      <div>
        <button type="submit" class="btn" name="login">Login</button>
      </div>
    </form>
  </div>
  <script>
    function togglePassword() {
      var x = document.getElementById("myInput");
      if (x.type === "password") {
        x.type = "text";
      } else {
        x.type = "password";
      }
    }
  </script>
</body>
</html>
