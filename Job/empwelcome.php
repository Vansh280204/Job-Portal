<?php
session_start();
if (!isset($_SESSION['empname'])) {
  header("location:emplogin.php");
}
?>
<!doctype html>
<html>

<head>
  <meta charset="utf-8">
  <title>Home</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="" name="keywords">
  <meta content="" name="description">


  <link href="img/InternSpot.png" rel="icon">
  <link href="img/InternSpot.png" rel="apple-touch-icon">


  <link href="css/style.css" rel="stylesheet">
  <style>
    body {
      background-color: #134920;
      height: 100%;
      width: 100%;
      overflow: hidden;
      
    }


    /* ************ Particle JS ************ */
    #particles-js {
      position: absolute;
      height: 100%;
      width: 100%;
      z-index: -10 !important;
    }

    .postinternbtn button {
      background: white;
      border-radius: 30px;
      margin-top: 230px;
      font-weight: bold;
    }

    .postinternbtn button:hover {
      background: transparent;
      border: 2px solid white;
      color: white;
    }
  </style>

</head>


<body>
  <div id="particles-js"></div>
  <header id="header">
    <div class="container-fluid">

      <div id="logo" class="pull-left">
        <h1><a href="#intro" class="scrollto">Welcome Admin</a></h1>
      </div>

      <nav id="nav-menu-container">
        <ul class="nav-menu">
          <li class="menu-active"><a href="#">Home</a></li>
          <li><a href="jobpost.php">Post Job</a></li>
          <li><a href="empjobstatus.php">Job Application Status</a></li>
          <li><a href="employeedet.php">User Details</a></li>
          <li><a href="logout.php">Logout</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <div class="postinternbtn text-center">
   
  <h3><center><a href="jobpost.php"><button type="button" class="btn btn-lg">Post Job</button></a><br> </center></h3></div>
   
  
  <!-- Template Main Javascript File -->
  <script src="js/main.js"></script>
  <script src="js/main.js"></script>

</body>

</html>