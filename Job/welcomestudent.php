<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("location:emplogin.php");
}
?>
<!doctype html>
<html>

<head>
  <meta charset="utf-8">
  <title>User Home</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="" name="keywords">
  <meta content="" name="description">


  <link href="img/InternSpot.png" rel="icon">
  <link href="img/InternSpot.png" rel="apple-touch-icon">


    <link href="css/style.css" rel="stylesheet">

  <style>
    body {
      background-color: rgb(4, 85, 85);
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

    .findinternbtn button {
      background: white;
      border-radius: 30px;
      margin-top: 230px;
      font-weight: bold;
    }

    .findinternbtn button:hover {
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
        <h1><a href="#intro" class="scrollto">
        <?php
        if (isset($_SESSION['username'])) {
            echo "Welcome " . htmlspecialchars($_SESSION['username']);
        } else {
            echo "Welcome Guest";
        }
        ?>
</a></h1>
      </div>

      <nav id="nav-menu-container">
        <ul class="nav-menu">
          <li class="menu-active"><a href="#">User Home</a></li>
          <li><a href="mainjobs.php">Find Job</a></li>
          <li><a href="appliedjobs.php">Applied Jobs</a></li>
          <li><a href="logout2.php">Logout</a></li>
        </ul>
      </nav>
    </div>
  </header>
  

  <div class="findinternbtn text-center"><center>
          <a href="mainjobs.php"><button type="button" class="btn btn-lg">Find Job</button></a></center>>
  </div>


 
</body>

</html>