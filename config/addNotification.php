<?php

	/*--------------------------------------------------------*/
	//Config of attached files
	$file = rand(1000000,10000000000)."-".$_FILES['doc_file']['name'];
    $file_loc = $_FILES['doc_file']['tmp_name'];
	$folder="../uploads/notificationFiles/";
	$new_file_name = strtolower($file);
	$final_file=str_replace(' ','-',$new_file_name);
	//Move file from temp folder to uploads folder
	if(!move_uploaded_file($file_loc,$folder.$final_file)){
		//if there is no upload file of could not be move, save empty value
		$final_file = "";
	};
	/*--------------------------------------------------------*/

	echo $_POST['post_title'];
	echo "<br/>";
	echo $_POST['message'];
	echo "<br/>";







?>