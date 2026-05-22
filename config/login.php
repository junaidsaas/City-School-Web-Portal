<?php session_start();
error_reporting(0);
include "../includes/connection.php";

if(!$_POST['login']){die('Access denied');}

echo "Please wait...";

$username = $_POST['email'];
$password = $_POST['password'];
$remember = $_POST['remember'];


	$Query = "SELECT * FROM $users";
	$q_Result = mysqli_query($conn,$Query) or die(mysqli_error());



function setCookiesforLogin($rememberPara,$emailPara,$passPara){
	if($rememberPara){
 		$_SESSION['remember_me_user'] = $emailPara;
    	$_SESSION['remember_me_pass'] = $passPara;
    	$_SESSION['re_me'] = $rememberPara;
	}else{
		$_SESSION['remember_me_user'] = "";
    	$_SESSION['remember_me_pass'] = "";
    	$_SESSION['re_me'] = false;
	}
}//End setCookiesforLogin function



function setSessionAndRedirect($userRole,$paraUserImg,$paraUserName,$paraPassword,$paraid,$paraRefId,$paraFName,$paraLName,$paraRemember,$paraRemUserName,$paraUserPassword){
	$_SESSION['ct_role'] = $userRole;
	$_SESSION['ct_userImage'] = $paraUserImg;
	$_SESSION['can_emailct'] = $paraUserName;
	$_SESSION['can_passwordct'] = $paraPassword;
	$_SESSION['id_ct'] = $paraid;
	$_SESSION['refId_ct'] = $paraRefId;
	$_SESSION['fname_ct'] = $paraFName;
	$_SESSION['lname_ct'] = $paraLName;
	setCookiesforLogin($paraRemember,$paraRemUserName,$paraUserPassword);
	echo "<script type='text/javascript'>window.location.href='../app.php';</script>";
}// End setSessionAndRedirect


	//Check pass table for empty fields
	if(mysqli_num_rows($q_Result) <= 0){die ("<h3><center>No record found</center></h3>");}
			
	while($Row = mysqli_fetch_assoc($q_Result)){
		if($Row['username'] == $username AND $Row['password'] == $password AND $Row['role'] == "Administrator"){setSessionAndRedirect($Row['role'],$Row['user_img'],$Row['username'],$Row['password'],$Row['id'],$Row['refId'],$Row['firstName'],$Row['latName'],$remember,$username,$password);exit();}
		if($Row['username'] == $username AND $Row['password'] == $password AND $Row['role'] == "Class Teacher"){setSessionAndRedirect($Row['role'],$Row['user_img'],$Row['username'],$Row['password'],$Row['id'],$Row['refId'],$Row['firstName'],$Row['latName'],$remember,$username,$password);exit();}
		if($Row['username'] == $username AND $Row['password'] == $password AND $Row['role'] == "Subject Head"){setSessionAndRedirect($Row['role'],$Row['user_img'],$Row['username'],$Row['password'],$Row['id'],$Row['refId'],$Row['firstName'],$Row['latName'],$remember,$username,$password);exit();}
		if($Row['username'] == $username AND $Row['password'] == $password AND $Row['role'] == "Teacher"){setSessionAndRedirect($Row['role'],$Row['user_img'],$Row['username'],$Row['password'],$Row['id'],$Row['refId'],$Row['firstName'],$Row['latName'],$remember,$username,$password);exit();}
		if($Row['username'] == $username AND $Row['password'] == $password AND $Row['role'] == "Subject Head + Class Teacher"){setSessionAndRedirect($Row['role'],$Row['user_img'],$Row['username'],$Row['password'],$Row['id'],$Row['refId'],$Row['firstName'],$Row['latName'],$remember,$username,$password);exit();}
		if($Row['username'] == $username AND $Row['password'] == $password AND $Row['role'] == "Parent"){setSessionAndRedirect($Row['role'],$Row['user_img'],$Row['username'],$Row['password'],$Row['id'],$Row['refId'],$Row['firstName'],$Row['latName'],$remember,$username,$password);exit();}
		if($Row['username'] == $username AND $Row['password'] == $password AND $Row['role'] == "Principal"){setSessionAndRedirect($Row['role'],$Row['user_img'],$Row['username'],$Row['password'],$Row['id'],$Row['refId'],$Row['firstName'],$Row['latName'],$remember,$username,$password);exit();}
		if($Row['username'] == $username AND $Row['password'] == $password AND $Row['role'] == "Vice Principal"){setSessionAndRedirect($Row['role'],$Row['user_img'],$Row['username'],$Row['password'],$Row['id'],$Row['refId'],$Row['firstName'],$Row['latName'],$remember,$username,$password);exit();}
		if($Row['username'] == $username AND $Row['password'] == $password AND $Row['role'] == "Operations"){setSessionAndRedirect($Row['role'],$Row['user_img'],$Row['username'],$Row['password'],$Row['id'],$Row['refId'],$Row['firstName'],$Row['latName'],$remember,$username,$password);exit();}
	}//End While Loop


			//echo "no";
			echo "<script type='text/javascript'>
				window.location.href='../index.php?er=er';
		  	</script>";


?>