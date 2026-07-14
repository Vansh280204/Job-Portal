<?php

session_start();
if (isset($_SESSION['username'])) {
  header("location:welcomestudent.php");
}

?>

<!doctype html>
<html>

<head>
  <meta charset="utf-8">
  <title>User Login</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="" name="keywords">
  <meta content="" name="description">


  <link href="img/InternSpot.png" rel="icon">
  <link href="img/InternSpot.png" rel="apple-touch-icon">

  <link href="css/style.css" rel="stylesheet">

  <style>
    body {
      /* background-color: #b61924; */
      background-color: rgb(4, 85, 85); 
    }

    h1,
    h2,
    h3,
    h4 {
      font-family: "Montserrat", sans-serif;
      font-weight: 400;
      margin: 0 0 20px 0;
      padding: 0;
      text-align: center;
      color: cyan;
    }



    .login-box {
      width: 360px;
      height: 420px;
      background: rgba(0, 0, 0, 0.6);
      color: #fff;
      top: 200%;
      left: 50%;
      position: absolute;
      transform: translate(-50%, -50%);
      box-sizing: border-box;
      padding: 70px 40px;
    }

  


    .login-box p {
      margin: 0;
      padding: 0;
      font-weight: bold;
      font-family: Segoe, "Segoe UI", "DejaVu Sans", "Trebuchet MS", Verdana, "sans-serif";
      color: cyan;
      ;
    }

    .login-box input {
      width: 100%;
      margin-bottom: 20px;
    }

    .login-box input[type="text"],
    input[type="password"] {
      border: none;
      border-bottom: 1px solid #fff;
      border-top: 0;
      border-left: 0;
      border-right: 0;
      background: transparent;
      outline: none;
      height: 25px;
      color: #fff;
      font-size: 16px;
    }

    .login-box input[type="submit"] {
      border: none;
      outline: none;
      height: 40px;
      background: cyan;
      color:black;
      font-size: 18px;
      border-radius: 20px;
      top: 30px;
    }

    .login-box input[type="submit"]:hover {
      cursor: pointer;
      background: #30DC59;
      color:white;
    }

    .login-box a {
      text-decoration: none;
      font-size: 14px;
      color: #fff;
    }

    .login-box a:hover {
      color: #1c8adb;
    }

    .modal {
      top: 180px;
    }
  </style>



</head>

<body>

  <header id="header">
    <div class="container-fluid">

      <div id="logo" class="pull-left">
        <h1><a href="#intro" class="scrollto">User Login</a></h1>

      </div>

      <nav id="nav-menu-container">
        <ul class="nav-menu">
          <li><a href="index.php">Home</a></li>
          <li> <a href="emplogin.php">Admin Login</a> </li>
          <li class="menu-active"><a href="#intro">User Login</a></li>
          <li><a href="jobs.php">Find Jobs</a></li>
        </ul>
      </nav>
    </div>
    <div class="login-box">
      <!-- <img src="img/employee.png" class="avatar" alt="Image Not Found"> -->
      <h2><b>User</b></h2>
      <form action="#" method="POST">
        <br>
        <p> Username </p>
        <input type="text" name="user" id="user" placeholder="Enter Username" autocomplete="off">
        <br><br>
        <p> Password </p>
        <input data-toggle="password" data-placement="after" class="form-control" type="password" placeholder="Enter Password" data-eye-class="material-icons" data-eye-open-class="visibility" data-eye-close-class="visibility_off" data-eye-class-position-inside="true" name="pass" id="pass">
        <br><br>
        <input type="submit" id="btn" name="submit" value="Login">
        <ul class="nav-menu">
        <center><a href="studentreg.php"> New User Registration</a></center>
  </ul>

        <!-- <u><a href="#" data-toggle="modal" data-target="#myModal"> Have you forgot password</u> ? </a> -->






        <script>
          $('[data-attr="show-password"]').password({
            placement: 'before',
            eyeClass: 'material-icons',
            eyeOpenClass: 'visibility',
            eyeCloseClass: 'visibility_off',
            eyeClassPositionInside: true
          })
        </script>

      </form>
    </div>

  </header>

</body>

</html>
<?php
if (isset($_POST['submit'])) {
  $username = $_POST['user'];
  $password = $_POST['pass'];

  // Removed the encryption code

  $link = mysqli_connect("localhost", "root", "", "intern1") or die($link);
  $username = mysqli_real_escape_string($link, $username);
  $password = mysqli_real_escape_string($link, $password);

  $result = mysqli_query($link, "select * from emp where username='$username' and Pass='$password'") or die("failed to query database" . mysqli_error($link));

  if (mysqli_num_rows($result) > 0) {
    session_start();
    $_SESSION["username"] = $username;
    if (!isset($_SESSION['username'])) {
      echo "<script>alert('wrong')</script>";
    } else {
      echo "<script>alert('Login Successful')</script>";
      echo "<script>location.href='welcomestudent.php'</script>";
    }
  } else {
    echo "<script>alert('Invalid ID or Password.')</script>";
  }

  mysqli_close($link);
}
?>