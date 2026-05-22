<?php error_reporting(0);

	
	$email = $_GET['em'];
	$var = $_GET['var'];

	include "../includes/connection.php";	
	$sql = "SELECT varcode FROM $users WHERE username='$email'";
	if(!$result = mysqli_query($conn,$sql)){die("<br/>could not Get data | ".mysqli_error());}
	
	$Row = mysqli_fetch_assoc($result);
	//echo $Row['forget_can'];


	if(!($var == $Row['varcode'])){
		echo "<script type='text/javascript'>
				window.location.href='../index.php';
			  </script>";
	}



/*-----------------------------------------------------------------------------*/
/*-----------------------------------------------------------------------------*/



	if($_POST['resetSubmit']){

		$new_pass = $_POST['firstPass'];

		//include "../includes/connection.php";
		$sql = "UPDATE $users SET password='$new_pass' WHERE username='$email'";
		if(!mysqli_query($conn,$sql)){die("<br/>could not add data | ".mysqli_error());}

		$password = "Changed";
	}else{
		$password = "none";
	}



?>

<!DOCTYPE html>
<html ng-app="">
<head>
	<title><?php echo $companyName; ?> Reset Password - Adamye CB</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
	<link href="../lib/bootstrap.min.css" rel="stylesheet">
	<script type="text/javascript" src="../lib/angular-material/angular.min.js"></script>

	<style type="text/css">
			body,html{
			background: URL('../img/bg/final/1.jpg') no-repeat fixed center;
			background-size: 100% 100%;
			font-family: Open Sans;
		}
	#wrapper{
		//border:1px solid red;
		border-radius:5px;
		width:400px;
		margin:150px auto;
		background:rgba(255, 255, 255, 0.44);
		padding:20px 20px;
	}

#titleAndMenu{
	background:#709f16;
	color:#fff;
	text-align:center;
	height:40px;
	line-height:40px;
	font-size:24px;
}

	@media (max-width:750px) {
		#wrapper{
			width:100%;	
		}
	}

	</style>
</head>
<body>


<header>


</header>








<div id="wrapper">
<?php if($password == "none"){?>
	<form method="POST" action="<?php $_SERVER['PHP_SELF']?>">
		<center>
			<img src="../img/logo-black.png" width="250px;">
		</center>
	<hr style="margin:0px;margin-top:10px;"/>
	<h3 align="center">Reset Password</h3>
		<table border="0" width="100%">
			<tr>
				<td colspan="2"><input type="password" name="firstPass" ng-model="p1" class="form-control" placeholder="New password" required><br/></td>
			</tr>
			<tr>
				<td colspan="2"><input type="password" name="secondPass" ng-model="p2" class="form-control" placeholder="Retype password" required><br/></td>
			</tr>
			<tr>
				<td>
					<span ng-show="!(p1 == p2)" style="color:red;font-size:14px;"><i>Password did not match</i></span>
				</td>
				<td align="right">			
					<input type="submit" ng-disabled="!(p1 == p2)" class="btn" style="color:#fff;background:#709f16" name="resetSubmit" value="Update Password">
				</td>
			</tr>
		</table>
	</form>
<?php }else{?>

	<h1>Thank you</h1>
	<p>Your password has been changed successfully.</p>
	<a href="../index.php" class="btn" style="background:#709f16;color:#fff">Log in</a>


<?php } ?>
</div>



<nav class="navbar-fixed-bottom" style="border:none">
		<div style="width:100%;background:rgba(255, 255, 255, 0.44);;color:#fff;height:50px;line-height:50px;text-align:center;color:#000">&copy; Copyright <?php echo date('Y') ?> All rights reserved.
			
		</div>	
</nav>
</body>
</html>