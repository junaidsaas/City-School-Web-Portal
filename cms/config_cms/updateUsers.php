<?php

	if(!$_POST['cms_addUsers']){die('Access Denied!');}
	
	include "../../includes/connection.php";	

	$id = $_POST['id'];


	$sql = "SELECT user_img FROM $users WHERE id = '$id'";
	$result = mysqli_query($conn, $sql);
	$row = mysqli_fetch_assoc($result);


	//Checking if user didnot upload any file than update previous file
	if($_FILES['uploadPic']['tmp_name'] == ''){
		$final_file = $row['user_img'];
	}else{//If user upload new file than delete old one and upload new
		unlink('../../uploads/'.$row['user_img']);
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
	}


		$userImg = $final_file;
		$fname = addslashes($_POST['fname']);
		$lname = addslashes($_POST['lname']);
		$role  = addslashes($_POST['role']);
		$username = addslashes($_POST['username']);
		$password = addslashes($_POST['password']);
		

		$date = date('d-m-Y');

$sql = "UPDATE $users SET
			firstName = '$fname',
			latName = '$lname',
			username = '$username',
			password = '$password',
			registerDate = '$date',
			role = '$role',
			user_img = '$userImg'
			WHERE id = '$id'";


if(!mysqli_query($conn, $sql)){
	echo mysqli_error($conn);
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