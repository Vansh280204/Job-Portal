<?php
	
	session_start();
if(isset($_SESSION['empname']))
{
	header("location:empwelcome.php");
}


?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
  <title>Admin Login</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="" name="keywords">
  <meta content="" name="description">

  
   <link href="img/InternSpot.png" rel="icon">
   <link href="img/InternSpot.png" rel="apple-touch-icon">
  
 <link href="css/style.css" rel="stylesheet">
	<style>
		
body{
  background-color: #134920;
}

		h1,h2,h3,h4{
   		font-family: "Montserrat", sans-serif;
  		font-weight: 400;
  		margin: 0 0 20px 0;
 	    padding: 0;
	    text-align: center;
		color: #30DC59
}
	
    .login-box{
    width: 360px;
    height: 420px;
    background: rgba(0,0,0,0.6);
    color: #fff;
    top: 200%;
    left: 50%;
    position: absolute;
    transform: translate(-50%,-50%);
    box-sizing: border-box; 
    padding: 70px 40px;
}


		
		
	.login-box p{
    margin: 0;
    padding: 0;
    font-weight: bold;
	font-family:Segoe, "Segoe UI", "DejaVu Sans", "Trebuchet MS", Verdana, "sans-serif";
	color: #30DC59;
}

.login-box input{
    width: 100%;
    margin-bottom: 20px;
}
.login-box input[type="text"],input[type="password"]
{
    border:none;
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
		

.login-box input[type="submit"]
{
    border:none;
    outline: none;
    height: 40px;
    background: #30DC59; 
    color:black;
    font-size: 18px;
    border-radius: 20px;
	top: 30px;
}

.login-box input[type="submit"]:hover
{
    cursor: pointer;
    background: cyan;
    color: white;
}
		
		input[type="password"]{
			color: #FFFFFF;
		}

.login-box a
{
    text-decoration: none;
    font-size: 14px;
    color: #fff;
}

.login-box a:hover
{
    color:#1c8adb;
}

input[type="password"]
		{
		border:none;
		border-bottom: 1px solid #fff;
		border-top: 0;
		border-left: 0;
		border-right: 0;
		background: transparent;
		outline: none;
		height: 25px;
		color: #fff;
		font-size: 16px;
		width: 5px;
		}
		
		
	</style>
	
 
</head>

<body>
	
	<header id="header">
    <div class="container-fluid">

      <div id="logo" class="pull-left">
        <h1><a href="#intro" class="scrollto">Admin Login</a></h1>
      </div>
		
      <nav id="nav-menu-container">
        <ul class="nav-menu">
          <li><a href="index.php">Home</a></li>
          <li class="menu-active"><a href="#about">Admin Login</a></li>
          <li><a href="studentlogin.php">User Login</a></li>
		 <li><a href="jobs.php">Find Jobs</a></li>
        </ul>
      </nav>
    </div>
		
		<div class="login-box">
        <!-- <img src="img/Admin.png" class="avatar" alt="Image Not Found"> -->
        <h2><b>Admin</b></h2>
        <form action="#" method="POST">
			<br>
            <p> Admin ID  </p> 
            <input type="text" id="user" placeholder="Enter Admin ID" name="user" autocomplete="off" >
			<br><br>
            <p> Admin Password </p>
            <input type="text" id="user" placeholder="Enter Password" name="pass" autocomplete="off" >
      
			<br><br>
            <input type="submit" id="btn" name="submit" value="Login">
			
			<script src="assets/jquery.min.js"></script>
  <script src="assets/bootstrap-v3/js/bootstrap.js"></script>
  <script src="bootstrap-show-password.js"></script>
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
  <script src="js/main.js"></script>
	
</body>
</html>
<?php

if(isset($_POST['submit']))
{
 
 $username= $_POST['user'];
 $password= $_POST['pass'];
 
 // Removed encryption related code
 
 $link=mysqli_connect("localhost","root","","intern1") or die($link); 
 $username = mysqli_real_escape_string($link, $username);
 $password = mysqli_real_escape_string($link, $password);

 $result=mysqli_query($link,"SELECT * FROM employee WHERE eid='$username' AND pass='$password'") or die("failed to query database" . mysqli_error($link));
 
 if(mysqli_num_rows($result) > 0)
 {
  session_start();
  $_SESSION["empname"] = $username;
  if(!isset($_SESSION['empname']))
  { 
    echo "<script>alert('Invalid ID or Password. You are in admin page if you are not admin then go to employee Login.')</script>";
  }
  else
  {
    echo "<script>location.href='empwelcome.php'</script>";
  }
 }
 else
 {
  echo "<script>alert('Invalid ID or Password. You are Employee login page if you are not employee then go to employee Login.')</script>";
 }
}
?>
