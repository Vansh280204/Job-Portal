<?php
	session_start();
	if(!isset($_SESSION['empname'])){
		header("location:emplogin.php");
	}
?>
<!DOCTYPE html>
<html>
	
<head>
	
 
	<meta charset="utf-8">
  <title>Post Job</title>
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
            background-repeat:repeat-y;
            color:White;
        }
        .box{
            background: rgba(0,0,0,0.1);
        }
        .add_employee_form span{
            color:red;
        }
		
		
        p{
            color:red;
        }
		
		.form-control input[type="text"]
		{
			color: blue;
		}
		
		
        .box{border:1px solid lightgrey;padding:20px;border-radius:5px;}
        .box-sm{border:1px solid lightgrey;padding:5px;border-radius:5px;background-color:white;}
    </style>
	

	<script>
		
		function usernamecheck() {
			
	$("#loaderIcon").show();
	jQuery.ajax({
	url: "check3.php",
	data:'username='+$("#jid").val(),
	type: "POST",
	success:function(data){
		$("#user-availability-status").html(data);
		$("#loaderIcon").hide();
		
	},
	
	error:function (){}
	});
}
</script>
	
	
    
</head>
<body> 
	<br><br><br><br><br>
	<header id="header">
    <div class="container-fluid">

      <div id="logo" class="pull-left">
        <h1><a href="#intro" class="scrollto">Post New Job</a></h1>
      </div>
		
      <nav id="nav-menu-container">
        <ul class="nav-menu">
          <li><a href="empwelcome.php">Home</a></li>
          <li class="menu-active"><a href="jobpost.php">Post Job</a></li>
          <li><a href="empjobstatus.php">Job Application Status</a></li>
          <li><a href="employeedet.php">User Details</a></li>
		  <li><a href="logout.php">Logout</a></li>
        </ul>
      </nav>
    </div>
	</header>	
	
	<br><br>
	
    <div style="text-align:center">
    <h3 class="page-header">Job Post Form</h3>
    </div>
    <br><br>
    
    <div class="container add_employee_form">
    <form action="" method="POST"><center>
        <h4 class="page-header" align="center">Fill The Form</h4>
        <div class="box">
            <div class="form-group">  
                  <div class="row">

                     <label id="ljid">Job ID<span>&#42;</span></label>
                     <input type="text" class="form-control" id="jid" placeholder="Enter Job id" name="jid" onBlur="usernamecheck()" required>
                     <br><br>
						 <span id='user-availability-status'></span><br>
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span id="right"></span>                 
                    <label id="ljname"  >&nbsp;&nbsp;&nbsp;&nbsp;Company&nbsp;Name<span>&#42;</span></label>
                    <input type="text" class="form-control" id="jname" placeholder="Enter Your Company name" name="jname" pattern=[A-Za-z]{2,30} title="Only alphabet"   required>   
                     <br><br>  
                  </div>
            </div>

            <div class="form-group">
                <div class="row">
                    <label id="ljdesc"  >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Job Description<span>&#42;</span></label>
                    <textarea class="form-control" id="jdesc" placeholder="Write About This Job" name="jdesc"   required></textarea>
                    <br><br>
					
                    <label id="lcity"  >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;City Name<span>&#42;</span></label>
                   
                        <input list="country_list" name="city" id="city" class="form-control" placeholder="Enter City name"   required >
                        <datalist id="country_list">
                        <?php  include("city_list.php"); ?>
                        </datalist>
                   	<br>			
                </div>
				
				 <div class="row">
                   <p id="erruname"></p></div>
                </div>
				<div class="form-group">
                <div class="row">
                   <label id="lpost"  >&nbsp;&nbsp;&nbsp;Job Post<span>&#42;</span></label>
                    <input type="text" name="post" id="post" class="form-control" placeholder="Enter The Post"   required >
                    <br><br>
					
                    <label id="lsal"  >Salary<span>&#42;</span></label>
                   
                        <input type="text" name="sal" id="sal" class="form-control" placeholder="Enter Salary" onkeypress="return( event.charCode >47 && event.charCode < 58)"   required >
                        
                        </datalist>
                   	<br><br>				
                </div>
				
				
				
                <div class="row">
                    <div class="col-md-1"></div>
                    <div class="col-md-5"><p id="erruname"></p></div>
                </div>
            </div>

            <div class="form-group">
                <div class="row">
                   
                    
                </div>
              
            </div>

            <div class="form-group">
                <div class="row">
                    
	
                    </div> 
					
                </div>
                
            </div>

             <div class="form-group">
                <div class="row">
                  
                 </div>
            </div>
        </div>
        
        <br><br>
        
        <div class="form-group">
            <div class="row">
               <center>
                <button class="btn btn-success btn-lg btn-outline-* btn-block" id="submit" name="submit"   >Post Job</button>
                </center>
            </div>
        </div>
          </center>
    </form>
    </div>
    
  
	
</body>
</html>



<?php

if(isset($_POST['submit']))
{
    $jid = $_POST['jid'];
    $jname = $_POST['jname'];
   
    $jdesc = $_POST['jdesc'];
    
    $post = $_POST['post'];
   
    $city = $_POST['city'];
    
    $sal = $_POST['sal'];
	$eid= $_SESSION['empname'];
	
	
    $conn = mysqli_connect("localhost","root","","intern1") or die("failed to connect database");

    $jid = mysqli_real_escape_string($conn,$jid);
	$jname = mysqli_real_escape_string($conn,$jname);
	
	$jdesc = mysqli_real_escape_string($conn,$jdesc);
	
	$post = mysqli_real_escape_string($conn,$post);
	
	$city = mysqli_real_escape_string($conn,$city);
	
	$sal = mysqli_real_escape_string($conn,$sal);
	
	$eid = mysqli_real_escape_string($conn,$eid);

    $result = mysqli_query($conn,"insert into job values ('$jid','$jname','$jdesc','$city','$post','$sal','0','$eid')") or die("Query Failed".mysqli_error($conn));
	echo "<script>alert('Job Posted Successfully')</script>";
}

?>
