<?php error_reporting(0);

	if(!$_POST['cms_addUsers']){die('Access Denied!');}
	
	include "../../includes/connection.php";	


	/*--------------------------------------------------------*/
	//Config of attached files
	$file = rand(1000000,10000000000)."-".$_FILES['uploadPic']['name'];
    $file_loc = $_FILES['uploadPic']['tmp_name'];
	$folder="../../uploads/";
	$new_file_name = strtolower($file);
	$final_file=str_replace(' ','-',$new_file_name);
	//Move file from temp folder to uploads folder
	if(!move_uploaded_file($file_loc,$folder.$final_file)){
		//if there is no upload file of could not be move, save empty value
		$final_file = "";
	};
	/*--------------------------------------------------------*/


		

		if($_GET['existUser'] == 'yes'){
			$userImg = $_POST['existUserImg'];
		}else{
			$userImg = $final_file;	
		}

		$fname = addslashes($_POST['fname']);
		$lname = addslashes($_POST['lname']);
		$role  = addslashes($_POST['role']);
		$username = addslashes($_POST['username']);
		$password = addslashes($_POST['password']);
		$refId = addslashes($_POST['refId']);
		

		$date = date('d-m-Y');

$sql = "INSERT INTO $users (
			firstName,
			latName,
			username,
			password,
			registerDate,
			role,
			user_img,
			varcode,
			refId
	)
	VALUES (
		'$fname',
		'$lname',
		'$username',
		'$password',
		'$date',
		'$role',
		'$userImg',
		'',
		'$refId'
	)";	

if(!mysqli_query($conn, $sql)){
	mysqli_error($conn);
}else{
	//echo "Done";
	//$_SESSION['teacherAddSuccess'] = "success";
	echo "
		<script type='text/javascript'>
 			window.location.href='../cms_cts.php#/userLog';
 			//history.back();
		</script>
	  ";

};


?>