<?php

	if(!$_POST['cms_post']){die('Access Denied!');}
	
	include "../../includes/connection.php";

	$posttitle 		= addslashes($_POST['post_title']);
	$postMessage 	= addslashes($_POST['message']);
	$postStatus 	= addslashes($_POST['satus']);

	date_default_timezone_set("Asia/Karachi"); 
    $date = date('d-m-Y');
    $time = date('h:i:s a');
	
	//Config of attached files
	$file = rand(1000000,10000000000)."-".$_FILES['doc_file']['name'];
    $file_loc = $_FILES['doc_file']['tmp_name'];
	$folder="../../uploads/";
	$new_file_name = strtolower($file);
	$final_file=str_replace(' ','-',$new_file_name);
	//Move file from temp folder to uploads folder
	if(!move_uploaded_file($file_loc,$folder.$final_file)){
		//if there is no upload file of could not be move, save empty value
		$final_file = "";
	};

	$sql = "INSERT INTO $post (
			title,
			message,
			post_date,
			post_time,
			post_status,
			post_img
	)
	VALUES (
		'$posttitle',
		'$postMessage',
		'$date',
		'$time',
		'$postStatus',
		'$final_file'
	)";


if(!mysqli_query($conn, $sql)){
	mysqli_error($conn);
}else{
	//echo "Done";
	//$_SESSION['teacherAddSuccess'] = "success";
	echo "
		<script type='text/javascript'>
 			window.location.href='../cms_cts.php#/postLog';
 			//history.back();
		</script>
	  ";

};

?>