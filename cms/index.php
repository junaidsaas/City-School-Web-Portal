<?php
session_start();
error_reporting(0);

if(!$_POST['cms_login_submit'] != "undefined"){

include "../includes/connection.php";

$username = $_POST['cms_username'];
$password = $_POST['cms_password'];


	$Query = "SELECT * FROM $users WHERE username = '$username' AND password = '$password' AND role = 'Administrator'";
	$q_Result = mysqli_query($conn,$Query) or die(mysqli_error());
	
	if($row = mysqli_fetch_assoc($q_Result)){
		
		$_SESSION['fname_cms'] = $row['firstName'];
		$_SESSION['lname_cms'] = $row['latName'];
		$_SESSION['userImage_cms'] = $row['user_img'];
		$_SESSION['id_cms'] = $row['id'];
		$_SESSION['can_emailct'] = $row['username'];
		$_SESSION['can_passwordct'] = $row['password'];

		echo "
			<script type='text/javascript'>
				window.location.href='cms_cts.php';
	  		</script>";

	}else{
		echo "
			<script type='text/javascript'>
				window.location.href='index.php?er=er';
	  		</script>";		
	}//End If condition
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>CMS Login | City School</title>
	<link rel="shortcut icon" type="image/x-icon" href="../img/cityschool.png">
	<link href="../lib/bootstrap.min.css" rel="stylesheet">
	<style type="text/css">
		body{
			background: URL('../img/bg/final/1.jpg') no-repeat fixed center;
			background-size: 100% 100%;
			
		}
		.wrapper{
			border:1px solid #999;
			border-radius:8px;
			//box-shadow:2px 2px 2px #999;
			padding:20px 20px;
			background: rgba(255, 255, 255, 0.41);
			margin:100px 0px;
		}
	</style>
</head>
<body>
<div class="container">
<div class="row">
	<div class="col-md-4 col-sm-4 col-xs-12"></div><!--End Col-md-4-->
	<div class="col-md-4 col-sm-4 col-xs-12">
		
		<form method="POST" action="<?php $_SERVER['SELF'];?>" class="wrapper">
		<center><img src="../img/logo.png" width="175px"></center>
			<hr>
			<h3 align="center">CMS Login</h3>
				<input type="text" name="cms_username" class="form-control" placeholder="Username">
				<br/>
				<input type="password" name="cms_password" class="form-control" placeholder="Password">
			<hr>
				<input type="submit" name="cms_login_submit" value="Login" class="btn btn-primary">
				<?php if($_GET['er'] == 'er'){?><span style="color:red">Invalid username or password</span><?php }?>
		</form>		

	</div><!--End Col-md-4-->
	<div class="col-md-4 col-sm-4 col-xs-12"></div><!--End Col-md-4-->
</div><!--End Row-->
</div>







</body>
</html>