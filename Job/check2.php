
<style>
.green{color:#2FC332;}
.red{color:#D60202;font-weight: bold}
.g{color:green;
	font-style: italic;text-decoration: underline;}	
</style>
<?php

$link=mysqli_connect("localhost","root","","intern1") or die("Database can not be connected."); 

if(!empty($_POST['username'])){
	
	
	$result=mysqli_query($link,"select * from student where username='".$_POST["username"]."'") or die("failed to query database".mysqli_error($link));
	if(mysqli_num_rows($result)>0)
	{
		echo "<span class='glyphicon glyphicon-remove red'> Username Not Available. </span>";
		$v=$_POST["username"].mt_rand(0,10000);
		
		$select = mysqli_query($link,"select * from student where username='$v'");
		{
		if(mysqli_num_rows($select)>0)
		{
		$vv=$_POST["username"].mt_rand(0,50000);
		$select2 = mysqli_query($link,"select * from student where username='$vv'");
		{
		if(mysqli_num_rows($select2)>0)
		{
		$vvv=$_POST["username"].mt_rand(0,100000);
		echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbs&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class='g'> Try This name= &#39; $vvv &#39; </span>";
		
		echo "<script>document.getElementById('lsname') </script>";
		echo "<script>document.getElementById('sname') </script>";
		echo "<script>document.getElementById('lsid') </script>";
		echo "<script>document.getElementById('sid') </script>";
		echo "<script>document.getElementById('lmark1') </script>";
		echo "<script>document.getElementById('mark1') </script>";
		echo "<script>document.getElementById('lmark2') </script>";
		echo "<script>document.getElementById('mark2') </script>";
		echo "<script>document.getElementById('lmark3') </script>";
		echo "<script>document.getElementById('mark3') </script>";
		echo "<script>document.getElementById('lpass') </script>";
		echo "<script>document.getElementById('pass') </script>";
		echo "<script>document.getElementById('submit') </script>";
		
			
			
		
		echo "<script>document.getElementById('lgender') </script>";
		echo "<script>document.getElementById('lmale') </script>";
		echo "<script>document.getElementById('male') </script>";
		echo "<script>document.getElementById('lfemale') </script>";
		echo "<script>document.getElementById('female') </script>";
		echo "<script>document.getElementById('lothers') </script>";
		echo "<script>document.getElementById('others') </script>";
		echo "<script>document.getElementById('lmob') </script>";
		echo "<script>document.getElementById('mob') </script>";
		
		
		}
	else{		
		
		echo "<script>document.getElementById('lsname') </script>";
		echo "<script>document.getElementById('sname') </script>";
		echo "<script>document.getElementById('lsid') </script>";
		echo "<script>document.getElementById('sid') </script>";
		echo "<script>document.getElementById('lmark1') </script>";
		echo "<script>document.getElementById('mark1') </script>";
		echo "<script>document.getElementById('lmark2') </script>";
		echo "<script>document.getElementById('mark2') </script>";
		echo "<script>document.getElementById('lmark3') </script>";
		echo "<script>document.getElementById('mark3') </script>";
		echo "<script>document.getElementById('lpass') </script>";
		echo "<script>document.getElementById('pass') </script>";
		echo "<script>document.getElementById('submit') </script>";
		
		echo "<script>document.getElementById('lgender') </script>";
		echo "<script>document.getElementById('lmale') </script>";
		echo "<script>document.getElementById('male') </script>";
		echo "<script>document.getElementById('lfemale') </script>";
		echo "<script>document.getElementById('female') </script>";
		echo "<script>document.getElementById('lothers') </script>";
		echo "<script>document.getElementById('others') </script>";
		echo "<script>document.getElementById('lmob') </script>";
		echo "<script>document.getElementById('mob') </script>";
		
		}
		
		}
		echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class='g'>Try This name= &#39; $vv &#39; </span>";
		
		echo "<script>document.getElementById('lsname') </script>";
		echo "<script>document.getElementById('sname') </script>";
		echo "<script>document.getElementById('lsid') </script>";
		echo "<script>document.getElementById('sid') </script>";
		echo "<script>document.getElementById('lmark1') </script>";
		echo "<script>document.getElementById('mark1') </script>";
		echo "<script>document.getElementById('lmark2') </script>";
		echo "<script>document.getElementById('mark2') </script>";
		echo "<script>document.getElementById('lmark3') </script>";
		echo "<script>document.getElementById('mark3') </script>";
		echo "<script>document.getElementById('lpass') </script>";
		echo "<script>document.getElementById('pass') </script>";
		echo "<script>document.getElementById('submit') </script>";
			
		echo "<script>document.getElementById('lgender') </script>";
		echo "<script>document.getElementById('lmale') </script>";
		echo "<script>document.getElementById('male') </script>";
		echo "<script>document.getElementById('lfemale') </script>";
		echo "<script>document.getElementById('female') </script>";
		echo "<script>document.getElementById('lothers') </script>";
		echo "<script>document.getElementById('others') </script>";
		echo "<script>document.getElementById('lmob') </script>";
		echo "<script>document.getElementById('mob') </script>";
		}
		else
		{
		echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class='g'> Try This name= &#39; $v &#39; </span>";
		
		echo "<script>document.getElementById('lsname') </script>";
		echo "<script>document.getElementById('sname') </script>";
		echo "<script>document.getElementById('lsid') </script>";
		echo "<script>document.getElementById('sid') </script>";
		echo "<script>document.getElementById('lmark1') </script>";
		echo "<script>document.getElementById('mark1') </script>";
		echo "<script>document.getElementById('lmark2') </script>";
		echo "<script>document.getElementById('mark2') </script>";
		echo "<script>document.getElementById('lmark3') </script>";
		echo "<script>document.getElementById('mark3') </script>";
		echo "<script>document.getElementById('lpass') </script>";
		echo "<script>document.getElementById('pass') </script>";
		echo "<script>document.getElementById('submit') </script>";
			
			
		echo "<script>document.getElementById('lgender') </script>";
		echo "<script>document.getElementById('lmale') </script>";
		echo "<script>document.getElementById('male') </script>";
		echo "<script>document.getElementById('lfemale') </script>";
		echo "<script>document.getElementById('female') </script>";
		echo "<script>document.getElementById('lothers') </script>";
		echo "<script>document.getElementById('others') </script>";
		echo "<script>document.getElementById('lmob') </script>";
		echo "<script>document.getElementById('mob') </script>";
		}
		}
	}
	else
	{
		echo "<span class='glyphicon glyphicon-ok g'>Username Available.</span>";	
		
		echo "<script>document.getElementById('lsname').style.display='block'</script>";
		echo "<script>document.getElementById('sname').style.display='block'</script>";
		echo "<script>document.getElementById('lsid').style.display='block'</script>";
		echo "<script>document.getElementById('sid').style.display='block'</script>";
		echo "<script>document.getElementById('lmark1').style.display='block'</script>";
		echo "<script>document.getElementById('mark1').style.display='block'</script>";
		echo "<script>document.getElementById('lmark2').style.display='block'</script>";
		echo "<script>document.getElementById('mark2').style.display='block'</script>";
		echo "<script>document.getElementById('lmark3').style.display='block'</script>";
		echo "<script>document.getElementById('mark3').style.display='block'</script>";
		echo "<script>document.getElementById('lpass').style.display='block'</script>";
		echo "<script>document.getElementById('pass').style.display='block'</script>";
		echo "<script>document.getElementById('submit').style.display='block'</script>";
		
		
		
		echo "<script>document.getElementById('lgender').style.display='block'</script>";
		echo "<script>document.getElementById('lmale').style.display='block'</script>";
		echo "<script>document.getElementById('male').style.display='block'</script>";
		echo "<script>document.getElementById('lfemale').style.display='block'</script>";
		echo "<script>document.getElementById('female').style.display='block'</script>";
		echo "<script>document.getElementById('lothers').style.display='block'</script>";
		echo "<script>document.getElementById('others').style.display='block'</script>";
		echo "<script>document.getElementById('lmob').style.display='block'</script>";
		echo "<script>document.getElementById('mob').style.display='block'</script>";
	}
	
	
}


else
{
		
		echo "<script>document.getElementById('lsname') </script>";
		echo "<script>document.getElementById('sname') </script>";
		echo "<script>document.getElementById('lsid') </script>";
		echo "<script>document.getElementById('sid') </script>";
		echo "<script>document.getElementById('lmark1') </script>";
		echo "<script>document.getElementById('mark1') </script>";
		echo "<script>document.getElementById('lmark2') </script>";
		echo "<script>document.getElementById('mark2') </script>";
		echo "<script>document.getElementById('lmark3') </script>";
		echo "<script>document.getElementById('mark3') </script>";
		echo "<script>document.getElementById('lpass') </script>";
		echo "<script>document.getElementById('pass') </script>";
		echo "<script>document.getElementById('submit') </script>";
	
		echo "<script>document.getElementById('lgender') </script>";
		echo "<script>document.getElementById('lmale') </script>";
		echo "<script>document.getElementById('male') </script>";
		echo "<script>document.getElementById('lfemale') </script>";
		echo "<script>document.getElementById('female') </script>";
		echo "<script>document.getElementById('lothers') </script>";
		echo "<script>document.getElementById('others') </script>";
		echo "<script>document.getElementById('lmob') </script>";
		echo "<script>document.getElementById('mob') </script>";
}

?>