<!DOCTYPE html>
<html>

<head>


    <meta charset="utf-8">
    <title>Admin Registration</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">


    <link href="img/InternSpot.png" rel="icon">
    <link href="img/InternSpot.png" rel="apple-touch-icon">


   

    <link href="css/style.css" rel="stylesheet">
    <style>
        body {
            background: url("img/background.jpg");
            background-size: cover;
            background-repeat: repeat-y;
            color: white;
        }

        .box {
            background: rgba(0, 0, 0, 0.1);
        }

        .add_employee_form span {
            color: red;
        }


        p {
            color: red;
        }

        .form-control input[type="text"] {
            color: blue;
        }


        .box {
            border: 1px solid lightgrey;
            padding: 20px;
            border-radius: 5px;
        }

        .box-sm {
            border: 1px solid lightgrey;
            padding: 5px;
            border-radius: 5px;
            background-color: white;
        }
    </style>


   
    <script>
        function usernamecheck() {

            $("#loaderIcon").show();
            jQuery.ajax({
                url: "check.php",
                data: 'username=' + $("#eid").val(),
                type: "POST",
                success: function(data) {
                    $("#user-availability-status").html(data);
                    $("#loaderIcon").hide();

                },

                error: function() {}
            });
        }
    </script>



</head>

<body>
    <br><br><br><br><br>
    <header id="header">
        <div class="container-fluid">

            <div id="logo" class="pull-left">
                <h1><a href="#intro" class="scrollto">New Admin Registration</a></h1>
            </div>

            <nav id="nav-menu-container">
                <ul class="nav-menu">
                    <li><a href="index.php">Home</a></li>
                    <li class="menu-active"><a href="empreg.php">Admin Registration</a></li>
                    <li><a href="studentreg.php">User Registration</a></li>
                    <li class="menu-has-`children"><a href="studentlogin.php">Login</a>
                        <ul>
                            <li><a href="emplogin.php">Admin</a></li>
                            <li><a href="studentlogin.php">User</a></li>
                        </ul>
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
        <form action="" method="POST">
            <div class="box">
            <center>
            <h4 class="page-header" align="center">Fill The Form</h4>
                          
                           
                      <label id="leid">Company ID<span>&#42;</span></label>
                        <input type="text" class="form-control" id="eid" placeholder="Enter company ID" name="eid" style="width:270px" onBlur="usernamecheck()" required>
                            <span id='user-availability-status'></span><br>
                    <br>
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span id="right"></span>
                    
                       <label id="lename"   >&nbsp;&nbsp; Company Name<span>&#42;</span></label>
                       <input type="text" class="form-control" id="ename" placeholder="Enter company name" name="ename" pattern=[A-Za-z]{2,30} title="Only alphabet" style="width:270p " required>                
                    
                    <br>
                    <br>
                   
              

                <div class="form-group">
                    
                        <label id="lcname"   >&nbsp;&nbsp;Email id<span>&#42;</span></label>
                        <input type="text" class="form-control" id="cname" placeholder="Enter email id" name="cname" style="width:270px;    " required>
                        <br>
                    <br>


                        <!-- &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; -->
                        <label id="lpos"   >&nbsp;&nbsp;Contact No<span>&#42;</span></label>
                       <input type="text" class="form-control" id="pos" placeholder="Enter contact number" name="pos" required style=" width:270px; ">
                       <br>
                    <br>
                                  
                </div>
                <div class="form-group">
                    
                            <label id="lcity"   >Company Location<span>&#42;</span></label>
                       
                        
                            <input list="country_list" name="city" id="city" class="form-control" placeholder="Enter location" required style="width:270px;">
                            <datalist id="country_list">
                                <?php include("city_list.php"); ?>
                            </datalist>
                                                <br>                    <br>


                        <label id="lpass"   >Password<span>&#42;</span></label> 
                       <input type="password" class="form-control" name="pass" id="pass" placeholder="Enter password" style="width:270px;" required></label>
                                    <br>
                    <br>

                </div>   
                
           

            <br><br>

            <div class="form-group">
                <div class="row">
                   
                        <button class="btn btn-success btn-lg btn-outline-* btn-block" id="submit" name="submit">Register</button>
                   
                </div>
            </div>
               
        </center>
     </div>
        </form>



</body>

</html>
<?php

if (isset($_POST['submit'])) {
    $eid = $_POST['eid'];
    $ename = $_POST['ename'];

    $cname = $_POST['cname'];

    $pos = $_POST['pos'];

    $city = $_POST['city'];

    $pass = $_POST['pass'];
    
   // $scu = 'ghjklcvbnm';
    //$su = 'qwertyuiopedfvbnpojhg';
    //$pd = $su . sha1($_POST['pass']) . $scu;

    $conn = mysqli_connect("localhost", "root", "", "intern1") or die("failed to connect database");

    $eid = mysqli_real_escape_string($conn, $eid);
    $ename = mysqli_real_escape_string($conn, $ename);

    $cname = mysqli_real_escape_string($conn, $cname);

    $pos = mysqli_real_escape_string($conn, $pos);

    $city = mysqli_real_escape_string($conn, $city);

    $pass = mysqli_real_escape_string($conn, $pass);

    $result = mysqli_query($conn, "insert into employee values ('$eid','$ename','$cname','$pos','$city','$pass')") or die("Query Failed" . mysqli_error($conn));
    echo "<script>alert('Registration Successfull')</script>";
    echo "<script>location.href='emplogin.php'</script>";
}

?>