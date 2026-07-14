
<!DOCTYPE html>
<html>
	
<head>
	
 
	<meta charset="utf-8">
  <title>User Registration</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="" name="keywords">
  <meta content="" name="description">

  
  <link href="img/InternSpot.png" rel="icon">
   <link href="img/InternSpot.png" rel="apple-touch-icon">

  
  +
  
  <link href="css/style.css" rel="stylesheet">
    <style>
        body{
            background: url("img/background.jpg");
            background-size:cover;
            background-repeat:repeat-y;
            color:white;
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
	url: "check2.php",
	data:'username='+$("#uname").val(),
	type: "POST",
	success:function(data){
		$("#user-availability-status").html(data);
		$("#loaderIcon").hide();
		
	},
	
	error:function (){}
	});
}
</script>
	
	
	
	<script>
			
		function fun()
			{
				 document.getElementById("marriael").style.display="none";
				 document.getElementById("marriage").style.display="none";
				 var x=document.getElementById("male").checked;
				
				  	if(x==true)
										{
										var a = document.getElementById("marriage").value;
										if(a=="Married")
										{
										document.getElementById("lb1").style.display="none";
										document.getElementById("lb2").style.display="block";
										document.getElementById("pname").style.display="block";
										}
										else
										{
										document.getElementById("lb1").style.display="none";
										document.getElementById("lb2").style.display="none";
										document.getElementById("pname").style.display="none";
										}
										}
				
				 var y=document.getElementById("female").checked;
				
					if(y==true)
										{
										var a = document.getElementById("marriage").value;
										if(a=="Married")
										{
										document.getElementById("lb2").style.display="none";
										document.getElementById("lb1").style.display="block";
										document.getElementById("pname").style.display="block";
										}
										else
										{
										document.getElementById("lb1").style.display="none";
										document.getElementById("lb2").style.display="none";
										document.getElementById("pname").style.display="none";
										}
										}
					
				
				 var z=document.getElementById("others").checked;
				
					if(z==true)
										{
											document.getElementById("marriael").style.display="none";
											document.getElementById("marriage").style.display="none";
											document.getElementById("lb1").style.display="none";
											document.getElementById("lb2").style.display="none";
											document.getElementById("pname").style.display="none";
										}
									else
										{
											document.getElementById("marriael").style.display="block";
											document.getElementById("marriage").style.display="block";
										}
			}
			
			
		</script>
	
	
    
</head>
<body> 
	<br><br><br><br><br>
	<header id="header">
    <div class="container-fluid">

      <div id="logo" class="pull-left">
        <h1><a href="#intro" class="scrollto">New User Registration</a></h1>
      </div>
		
      <nav id="nav-menu-container">
        <ul class="nav-menu">
          <li><a href="index.php">Home</a></li>
          
          <li  class="menu-active"><a href="studentreg.php">User Registration</a></li>
		 <li class="menu-has-`children"><a href="studentlogin.php">User Login</a>
           
          </li>
        </ul>
      </nav>
    </div>
	</header>	
	
	<br><br>
	
	
    

    
    <div style="text-align:center">
    <h3 class="page-header">Let's Welcome a new Member</h3>
    </div>
    <br><br>
    
    <div class="container add_employee_form">
        <form action="studentreg.php" method="POST"><center>
        <h4 class="page-header" align="center">Fill The Form</h4>
        <div class="box">
            <div class="form-group">  
                  <div class="row">

                    <label id="luname">&nbsp;&nbsp;Username<span>&#42;</span></label>
                     <input type="text" class="form-control" id="uname" placeholder="Enter Username" name="uname" style="width:270px;" onBlur="usernamecheck()" required>
						 <span id='user-availability-status'></span>
							&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span id="right"></span> <br><br>                
                    <label id="lEname">&nbsp;User Name<span>&#42;</span></label>
                     <input type="text" class="form-control" id="Ename" placeholder="Enter Your name" name="Ename" pattern=[A-Za-z]{2,30} title="Only alphabet" style="width:270px" required></div>    
                        <br><br>
            </div>
                
                  <div class="row">
                        
                      <p id="errfname"></p>
                        <p id="errlname"></p>
                  </div>
            <div class="form-group">
                <div class="row">
                    <label id="lEid">User ID<span>&#42;</span></label> 
                    <input type="text" class="form-control" id="Eid" placeholder="Enter user id" name="eid" onkeypress="return( event.charCode >47 && event.charCode < 58)" style="width:270px;" required> <br><br></div> 
                    <label id="lmark1">10th Marks<span>&#42;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></label>
                    <input type="text" class="form-control" id="mark1" placeholder="Total marks in number" name="mark1" onkeypress="return( event.charCode >47 && event.charCode < 58)"style="width:270px" required>
             <br><br>
            <div class="form-group">
                <div class="row">
                   <label id="lmark2">12th Marks<span>&#42;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></label>
                    <input type="text" class="form-control" id="mark2" placeholder="Total marks in number" name="mark2" onkeypress="return( event.charCode >47 && event.charCode < 58)" required style="width:270px";>
                    <br><br>
            <div class="form-group">
                <div class="row"> 
                   <label id="lmark3">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Graduation Marks<span>&#42;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></label>
                   <input type="text" class="form-control" id="mark3" placeholder="Total marks in number" name="mark3" onkeypress="return( event.charCode >47 && event.charCode < 58)" required style="width:270px;"></div>
                 <br><br>
                <div class="row">
                   
                    <p id="errmobile"></p>
                    
                    <p id="errdob"></p>
                </div>
            
			
			 <div class="form-group">
                <div class="row">
                   
                        <table id="gender">
                            <tr><th style="padding-top:10px;"><label id="lgender">&nbsp;&nbsp;Gender:&nbsp;&nbsp;&nbsp;&nbsp;</label></th>
                                <td><label class="radio radio-inline" id="lmale" ><input type="radio" name="gender" value="male" id="male" onClick="fun()">Male&nbsp;&nbsp;</label></td>
                                <td><label class="radio radio-inline" id="lfemale"><input type="radio" name="gender" id="female" value="female" onClick="fun()"/>Female</label></td>
								<td><label class="radio radio-inline" id="lothers"><input type="radio" name="gender" id="others" value="others" onClick="fun()"/>Others</label></td>
                            </tr>
                        </table>
                        <br><br>						
						<label id="marriael">Marital Status: </label>
						<select id="marriage" name="marriage" onChange="fun()" class="form-control" style="width:270px;">
						<option value="Unmarried" id="Unmarried" class="form-control" selected>Unmarried</option>
						<option value="Married" id="Married" class="form-control">Married</option>
						</select>
						<br><br>
		
						<label id="lb1" style="width:270px;" >Enter Husband's Name:</label>
						<label id="lb2" style="width:270px;">Enter Wife's Name:</label>
						<input type="text" id="pname" name="pname" class="form-control">
						

									</div> 
								 </div> <br><br>
			<div class="form-group">
                <div class="row">
					 <br><br><label id="lmob">Mobile Number<span>&#42;</span></label>
					
					<input type="text" name="mob" id="mob" class="form-control" placeholder="Phone Number" minlength="10" maxlength="10" style="width:270px;" onkeypress="return( event.charCode >47 && event.charCode < 58)" required> </div>
					 <br><br>
                   <label id="lpass">Password<span>&#42;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></label>
                    <input type="password" class="form-control" id="pass" placeholder="Enter your password" name="pass" required style="width:270px;"> </div>
                     <br><br>
            <div class="form-group">
            <div class="row"> <br><br>
                
                <button class="btn btn-success btn-lg btn-outline-* btn-block" id="submit" name="submit">Register</button>
                </div>
				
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
    $eid = $_POST['eid'];
    $Ename = $_POST['Ename'];
    $mob = $_POST['mob'];
    $ten = $_POST['mark1'];
    $tentwo = $_POST['mark2'];
    $grad = $_POST['mark3'];
    $gender = $_POST['gender'];
    $m_status = $_POST['marriage'];
    $pname = $_POST['pname'];
	$uname= $_POST['uname'];
    $pass = $_POST['pass'];
	//$scu='ghjklcvbnm';
	//$su='qwertyuiopedfvbnpojhg';
	//$pd=$su.sha1($_POST['pass']).$scu;
	
    $conn = mysqli_connect("localhost","root","","intern1") or die("failed to connect database");

    $eid = mysqli_real_escape_string($conn,$eid);
	$Ename = mysqli_real_escape_string($conn,$Ename);
	$mob = mysqli_real_escape_string($conn,$mob);
	$ten = mysqli_real_escape_string($conn,$ten);
	$tentwo = mysqli_real_escape_string($conn,$tentwo);
	$grad = mysqli_real_escape_string($conn,$grad);
	$gender = mysqli_real_escape_string($conn,$gender);
	$m_status = mysqli_real_escape_string($conn,$m_status);
	$pname = mysqli_real_escape_string($conn,$pname);
	$uname = mysqli_real_escape_string($conn,$uname);
	$pass = mysqli_real_escape_string($conn,$pass);

    $result = mysqli_query($conn,"insert into emp values ('$Ename','$mob','$eid','$ten','$tentwo','$grad','$gender','$m_status','$pname','$uname','$pass')") or die("Query Failed".mysqli_error($conn));
	echo "<script>alert('Registration Successfull')</script>";
	echo "<script>location.href='studentlogin.php'</script>";
}

?>
