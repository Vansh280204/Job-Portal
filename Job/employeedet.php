<?php
/*$servername = "localhost";
$username = "root"; 
$password = "";
$dbname = "intern1";*/

// Create connection
$conn = new mysqli($servername = "localhost" ,$username = "root", $password = "",$dbname = "intern1");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL query to fetch all data from the 'users' table
$sql = "SELECT * FROM emp";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
	
<title>User Details</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="" name="keywords">
  <meta content="" name="description">

  
   <link href="img/InternSpot.png" rel="icon">
   <link href="img/InternSpot.png" rel="apple-touch-icon">

  
  	<link href="css/style.css" rel="stylesheet">
    <style>
		
		
        body{
            background: url("img/background.jpg");
            background-size:cover;
            background-repeat:no-repeat;
            color:white;
        }
		
		table,th,td{
			margin: auto;
			border: none;
			/* border-radius: 20px; */
			border-collapse: collapse;
			text-align: center;
			font-size: 16px;
			table-layout: auto;
			background-color: #e8edf0;
			color: black;
			margin-top: 100px;
		}
		
		th,td{
			padding: 20px;
			opacity: 0.9;
			color: black;
			
		}
		
		th{
			background-color: cornflowerblue;
			color: white;	
		}
		
		
		td:hover
		{
			background-color: rgb(174, 175, 177);
			color: black;
		}
		
		tr:hover{
			background-color: black;
		}
		
		
		.pic{
	width:250px;
	height:250px;
}
.picbig{
	position: relative;
	width:0px;
	-webkit-transition:width 0.3s linear 0s;
	transition:width 0.3s linear 0s;
	z-index:10;
}
.pic:hover + .picbig{
	width:500px;
	height: 500px;
}
		
		
		
    </style>
</head>

<body id="back">
	<br><br><br><br>
	<header id="header">
    <div class="container-fluid">

      <div id="logo" class="pull-left">
        <h1><a href="#intro" class="scrollto" >User Details</a></h1>
      </div>
		
       <nav id="nav-menu-container">
        <ul class="nav-menu">
          <li><a href="empwelcome.php">Home</a></li>
          <li><a href="jobpost.php">Post A Job</a></li>
          <li><a href="empjobstatus.php">Job Application Status</a></li>
		  <li class="menu-active"><a href="employeedet.php">User Details</a></li>
		  <li><a href="logout.php">Logout</a></li>
        </ul>
      </nav>
    </div>
	</header>	
	
	
	
	
    <div style="text-align:center">

<div align="center">
    <button type="button" class="btn btn-primary" onClick="window.print();"><span class="glyphicon glyphicon-print"></span>  Print Details </button></div>
		<form method="POST">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    <div style="text-align: center" class="mt-5">
	<label>Search:</label>	
    
    <input type="text" placeholder="Type To Search" name="key" autocomplete="off" style="border-right:none; border-left: none; border-top:none;outline: none;border-bottom: 1px solid white;background-color:transparent; color: black"  >
			
			 <button type="submit" class="btn btn-light btn-xs" name="sub" >
     			 <span class="glyphicon glyphicon-search"></span> Search
   					 </button>
		</form>
		
		
		</div>
    </div>
<table style="width:100%;" class="mt-5"> 
	   
       <thead>
           <tr>
               <th style="width:10%;"><h4>Name</h4></th>
               <th style="width:10%;"><h4>Mobile</h4></th>
               <th style="width:10%;"><h4>User Id</h4></th>
               <th style="width:10%;"><h4>10th Marks</h4></th>
               <th style="width:10%;"><h4>12th Marks</h4></th>
               <th style="width:10%;"><h4>Graduation Marks</h4></th>
               <th style="width:10%;"><h4>Gender</h4></th>
               <th style="width:10%;"><h4>Marital Status</h4></th>
               <th style="width:10%;"><h4>Partner Name</h4></th>
               <th style="width:10%;"><h4>Username</h4></th>
           </tr>
       </thead>

    <?php
    // Check if any rows are returned
    if ($result->num_rows > 0) {
        // Output data of each row
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["Ename"] . "</td>";
            echo "<td>" . $row["Mobile"] . "</td>";
            echo "<td>" . $row["eid"] . "</td>";
            echo "<td>" . $row["10th_marks"] . "</td>";
            echo "<td>" . $row["12th_marks"] . "</td>";
            echo "<td>" . $row["grad_marks"] . "</td>";
            echo "<td>" . $row["Gender"] . "</td>";
            echo "<td>" . $row["m_status"] . "</td>";
            echo "<td>" . $row["partner_name"] . "</td>";
            echo "<td>" . $row["username"] . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='10'>No results found.</td></tr>";
    }

    // Close the database connection
    $conn->close();
    ?>

</table>

</body>
</html>
