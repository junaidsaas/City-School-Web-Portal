<?php

	if(!$_POST['cms_post']){die('Access Denied!');}
	
	include "../includes/connection.php";

	$posttitle 		= addslashes($_POST['post_title']);
	$postMessage 	= addslashes($_POST['message']);
	$postStatus 	= addslashes($_POST['satus']);

	$id 	= $_POST['id'];

	date_default_timezone_set("Asia/Karachi"); 
    $date = date('d-m-Y');
    $time = date('h:i:s a');
	
		$file = rand(1000000,10000000000)."-".$_FILES['update_file']['name'];
    $file_loc = $_FILES['update_file']['tmp_name'];
	$folder="../uploads/internalcms/";
	$new_file_name = strtolower($file);
	$final_file=str_replace(' ','-',$new_file_name);
	//Move file from temp folder to uploads folder
	if(!move_uploaded_file($file_loc,$folder.$final_file)){
		//if there is no upload file of could not be move, save empty value
		$final_file = "";
	};

	$sql = "UPDATE $internalcms SET
			title = '$posttitle',
			message = '$postMessage',
			post_date = '$date',
			post_time = '$time',
			post_status = '$postStatus',
			post_img = '$final_file'
			WHERE id = '$id'";


if(!mysqli_query($conn, $sql)){
	echo mysqli_error($conn);
	echo "Done3";
}else{
	//$_SESSION['teacherAddSuccess'] = "success";
	echo "
		<script type='text/javascript'>
 			window.location.href='http://pafiantrack.com/app.php#/postarticle';
 			//history.back();
		</script>
	  ";

};

?>