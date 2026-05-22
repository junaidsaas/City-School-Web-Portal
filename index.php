<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-97579376-1', 'auto');
  ga('send', 'pageview');

</script>
<?php 
if ($_SERVER['HTTPS'] == "on") {
    $url = "http://". $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI'];
    header("Location: $url");
    exit;
} 
?>
<link rel="shortcut icon" type="image/x-icon" href="img/cityschool.png">
<?php 
session_start();
error_reporting(0);

include "includes/connection.php";

include "includes/settings.php";

if($_POST['forgotEmailSubmit']){
	
	echo "<span ng-init='sendEmail();'></span>";
	
	$email = $_POST['myInputEmail'];

		$num = rand(1000000,10000000000);
		$varCode = md5($num.$email);

		include "includes/connection.php";
		$sql = "UPDATE $users SET varcode='$varCode' WHERE username='$email'";
		if(!mysqli_query($conn,$sql)){die("<br/>could not add data | ".mysqli_error());}



	$preview = "
				<!DOCTYPE html>

						<html>
						<body style='background:#f4f4f6;font-size:14px;font-family: Open Sans'>

						<div style='border:0px solid #333;width:500px;height:200px;margin:0px auto;'>



							<header style='border:0px solid green;background:#f4f4f6;text-align:center'>
								<h1>City School App</h1>
							</header>

							<aside style='background:#fff;height:178px;border:0px solid red;padding:10px 50px 30px 50px'>

								<h1 style='font-size:20px'><center>Reset Password</center></h1>

								<p style='text-align:center'>

									Click the button below to reset your password

								</p>

								<center>
									<a href='resetPassword/index.php?var=".$varCode."&em=".$email."'style='border:1px solid #999;display:block;width:80%;height:30px;line-height:30px;text-align:center;text-decoration:none;background:linear-gradient(#FF825A, #FF5722);color:#fff'><b>Reset Password</b></a>
								</center>

								<br/>

								<b><center>Thank You</center></b>

							</aside>

							<footer style='font-size:12px;padding:10px 0px 30px 0px'>
							<table border='0' width='100%'>
								<tr>
									<td style='color:#333' align='center'>
										<span style='font-size:12px;color:#333'>&copy; Copyright ".date('Y')." All rights reserved.</span>
									</td>
								</tr>
							<table>
							</footer>
						</div>
						</body>
						</html>
	";


	// To send HTML mail, the Content-type header must be set
	$headers  = 'MIME-Version: 1.0' . "\r\n";
	$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
	// Additional headers
	//$headers .= 'To: Mary <mary@example.com>, Kelly <kelly@example.com>' . "\r\n";
	$headers .= 'From: City School | Reset Password <info@cityschool.com>' . "\r\n";

	//Send Email to me as a testing porpose
	mail($email, 'City School App | Reset Password', $preview, $headers);
	//Send Email to me as a testing porpose


}

?>

<!DOCTYPE html>
<html ng-app="ang_mod">
<head>
	<title>Sign in to city school</title>
	<link href="lib/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="styles/login.css"/>
	<link rel="shortcut icon" type="image/x-icon" href="img/cityschool.png">
	<script type="text/javascript" src="lib/angular-material/angular.min.js"></script>
	<style type="text/css">
		body{
			background: URL('img/bg/final/1.jpg') no-repeat fixed center;
			background-size: 100% ;
			//font-family:arial;
		}
	</style>


<script type="text/javascript">
		var ang_mod = angular.module("ang_mod",[]);

		ang_mod.controller("ctrl",function($scope,$http){
			$scope.loginArea = true;
			$scope.fgp = false;
			$scope.success = false

			$scope.forgotPassword = function(){
				$scope.loginArea = false;
				$scope.success = false;
				$scope.fgp = true;
			}

			$scope.sendEmail = function(){
				$scope.loginArea = false;
				$scope.success = true;
				$scope.fgp = false;
			}

			$scope.home = function(){
				$scope.loginArea = true;
				$scope.success = false;
				$scope.fgp = false;
			}

		$http.get('config/ajax/getEmails.php').success(function(data){
        	$scope.list = data;
        	console.log($scope.list);
        });

			//Checking Email available---------------//
			        $scope.checkEmail = function(){
			            var i = null;
			            for(i=0; i < $scope.list.length; i++){
			                //alert($scope.list[i].userId);
			                if($scope.list[i].username == $scope.inputEmail){
			                    $scope.emailError = "";
			                    $scope.emailValid = "false";
			                    break;
			                }else{
			                    $scope.emailError = "This email address is not exists.";
			                    $scope.emailValid = "true";
			                }
			            }
			        }
			//Checking Email available---------------//


	});
</script>



</head>
<body style="overflow:hidden;" ng-controller="ctrl">
<header style="padding:0px;">
	<!--h1>Spend Guru App</h1-->
	<center></center>
	<table border="0" width="100%;">
		<tr>
			<td width="33%"><img src="img/logo2.png" width="230px"/></td>
			<td width="33%"></td>
			<td width="33%" align="right">&nbsp;&nbsp;</td>
		</tr>
	</table>
</header>
<br/>

<div class="row">
	<div class="col-md-6" style="background:#4682B4;height:550px;">
	<br/>
			<h4 style="font-size:25px; color:#fff;">PAFIAN TRACK</h4>
			<span style="color:#fff;padding-bottom: 100px;">A Gateway linking you to the school as and when it happens!</span>

			<hr style="border:1px dotted #fff;width:500px;margin-left:-15px"/>
			
			
			<div class="row">
				<div class="col-md-6 col-sm-12 col-xs-12">
							<table border="0" class="textTable">
								<tr>
									<td><img src="img/1.png" width="50px"></td>
									<td>
										<b style="font-size:12px;padding-left:20px; color: #fff;">Learning and Teaching</b>
									</td>
								</tr>
								<tr>
									<td><img src="img/2.png" width="50px"></td>
									<td>
										<b style="font-size:12px;padding-left:20px; color: #fff;">Parent Engagement</b>
									</td>
								</tr>
							</table>					
				</div>
				<div class="col-md-6 col-sm-12 col-xs-12">
							<table border="0" class="textTable">
								<tr>
									<td><img src="img/3.png" width="50px"></td>
									<td>
										<b style="font-size:12px;padding-left:20px; color: #fff;">Student Progress</b>
									</td>
								</tr>
								<tr>
									<td><img src="img/4.png" width="50px"></td>
									<td>
										<b style="font-size:12px;padding-left:20px; color: #fff;">Reports and Summary</b>
									</td>
								</tr>
							</table>					
				</div>
			</div><!--End Row-->
			
			<hr style="border:1px dotted #fff;width:500px;margin-left:-15px"/>
			<h5 style="color:#fff"><b>News and Events</b></h5>

			<div style="border:0px solid red; background:#fff;padding:5px">
					<marquee onMouseOver="this.stop();" onMouseOut="this.start();" direction="up" scrollamount="4" loop="true" height="200px">

						<?php 
						//==== Getting Posts for verticle marquee ====//
						$sql = "SELECT * FROM $post WHERE `post_status` = 'Publish' ORDER BY `id` DESC LIMIT 100";
						$result = mysqli_query($conn,$sql);
						//==== Getting Posts for verticle marquee ====//
						
						$arr = array();
						if(mysqli_num_rows($result) > 0){
							while($row = mysqli_fetch_assoc($result)) {
								$arr[] = $row;	
							}	
						}

						foreach ($arr as $value) {
							echo "<div style=' border: 1px solid #999;margin: 10px;padding: 10px;border-radius: 5px;box-shadow: 2px 2px 2px #999;'>";
							echo "<b><u>".$value['title']."</u></b><br/>";
							echo $value['message']."<br/>";
							if($value['post_img'] != ""){
								echo "<a href=uploads/".$value['post_img']." target='_blank'>Download</a><br/>";
							}
							echo "<b>Date : </b>".$value['post_date'];
							echo "</div>";
						}

						?>

					</marquee>
			</div>







	</div>
	<div class="col-md-6" style="background:rgba(255, 255, 255, 0.91);height:550px;padding:0 50px;">

			<!--Form Area-->
			<span ng-if="loginArea">
			<form method="POST" method="POST" action="config/login.php">
				<table border="0" width="100%" class="signInTable">
					<tr>
						<td><h3 style="color:#404040;font-weight:none">Sign in</h3><br/></td>
					</tr>
					<tr>
						<td>
							<b>User ID</b>
							<input type="email" id="email" name="email" placeholder="Username" class="form-control" id="input" value="<?php echo $_SESSION['remember_me_user']; ?>"/>
						</td>
					</tr>
					<tr>
						<td></td>
					</tr>					
					<tr>
						<td><b>Password</b><input type="password" id="password" name="password" placeholder="Password" class="form-control" value="<?php echo $_SESSION['remember_me_pass']; ?>" /></td>
					</tr>
					<tr>
						<td>
						</td>
					</tr>						
					<tr>
						<td><input type="checkbox" class="check"  name="remember" <?php if($_SESSION['re_me']){echo 'checked="checked"';}?> /> &nbsp; Remember my user ID</td>
					</tr>					
					<tr>
						<td>
							<input type="submit" id="login" name="login" value="Sign in" class="btn btn-primary"/>
							<?php if($_GET['er'] == 'er'){?><span style="color:red">Invalid username or password</span><?php }?>
						</td>
					</tr>
					<tr>
						<td>By clicking Sign In, you agree to our <a href="#">License Agreement</a>.</td>
					</tr>
					<tr>
						<td><a href="" ng-click="forgotPassword();">I forgot my user ID or Password</a></td>
					</tr>
				</table>
			</form>
			</span>
			<!--/Form Area-->

		<!--[  Forgot Password Start ]-->
		<div ng-show="fgp">
			<div class="box-saprator" style="border-radius:5px 5px 0px 0px;margin-top:25px;margin-bottom:10px;height:50px;line-height:50px;text-align:center;font-weight:bold">
				Forgot Password?
			</div>
			<form name="myForm" method="POST" action="<?php $_SERVER['PHP_SELF']?>">
				<p>
					Enter the email address associated with your account, and we'll email you a link to reset your password.
					<hr>
					<input type="email" class="form-control" name="myInputEmail" ng-model="inputEmail" ng-change="checkEmail();" placeholder="Enter your email address" required>
					
					<span style="color:red;font-size:12px;float:right"><i>{{emailError}}</i></span>
					<!--span ng-hide="myForm.myInputEmail.$valid" style="color:red;font-size:12px;float:right"><i>Please enter valid email address</i></span-->
					<!--h1>{{myForm.myInputEmail.$valid}}</h1>
					<span-->
					<br/>
					<input type="button" class="btn btn-primary" ng-click="home();" value="Back" style="background:#c9302c;border:none;">
					<input type="submit" name="forgotEmailSubmit" ng-disabled="emailValid == 'true'" value="Reset Password" class="btn btn-primary" style="background:#709f16;border:1px solid #666;float:right">
				</p>
			</form>
		</div>
		<!--[  Forgot Password End ]-->


		<!--[  Forgot Password Start ]-->
		<div ng-show="success">
			<div class="box-saprator" style="border-radius:5px 5px 0px 0px;margin-top:25px;margin-bottom:10px;height:50px;line-height:50px;text-align:center;font-weight:bold">
				Forgot Password?
			</div>
				<p>A Reset Password link has been sent to your email. Click the link to reset your password.</p>
				<p>If you don't see the email check other places it might be like your junk,span,social or other folders.</p>
				<input type="button" ng-click="home();" value="Back" class="btn btn-primary" style="background:#c9302c;border:1px solid #666">
		</div>
		<!--[  Forgot Password End ]-->


	</div>
</div>

<br/>

<footer style="color:#fff;text-align:center">
	&copy; 2016 TCS - PAF CHAPTER
</footer>
</body>
</html>