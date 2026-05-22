<?php
	error_reporting(E_ERROR | E_PARSE); session_start();
	echo "<center><img src='../img/744.gif' style='margin-top:200px'><br/><br/>Please wait</center>";

	include "../includes/connection.php";
	//echo ($_POST['submit']);
	if(!$_POST['submit']){die("Access denied");}//Denied direct access to URL


	echo $id = $_POST['id'];
	$sql = "SELECT file FROM $homeLearning WHERE id = '$id'";
	$result = mysqli_query($conn, $sql);
	$row = mysqli_fetch_assoc($result);


	//Checking if user didnot upload any file than update previous file
	if($_FILES['resource']['tmp_name'] == ''){
		$final_file = $row['file'];
	}else{//If user upload new file than delete old one and upload new
		unlink('../uploads/homeLearning/'.$row['file']);
		/*--------------------------------------------------------*/
		//Config of attached files
		$file = rand(1000000,10000000000)."-".$_FILES['resource']['name'];
	    $file_loc = $_FILES['resource']['tmp_name'];
		$folder="../uploads/homeLearning/";
		$new_file_name = strtolower($file);
		$final_file=str_replace(' ','-',$new_file_name);
		//Move file from temp folder to uploads folder
		if(!move_uploaded_file($file_loc,$folder.$final_file)){
			//if there is no upload file of could not be move, save empty value
			$final_file = "";
		};
		/*--------------------------------------------------------*/
	}//End if condition



$class = $_POST['class'];
//echo "<br/>";
$month = $_POST['month'].", ".$_POST['year'];
//echo "<br/>";
$week = $_POST['week'];
//echo "<br/>";
$topic = addslashes($_POST['topic']);
//echo "<br/>";
$details = addslashes($_POST['details']);
//echo "<br/>";
$subject = $_POST['subject'];
//echo "<br/>";
$file = $final_file;
//echo "<br/>";
$totalMarks = $_POST['totalMarks'];




$sql = "UPDATE $homeLearning SET
		class = '$class',
		month = '$month',
		week = '$week',
		topic = '$topic',
		details = '$details',
		subject = '$subject',
		file = '$file',
		totalMarks = '$totalMarks'
		WHERE id = '$id'
	";	

	if(mysqli_query($conn, $sql))
		{$_SESSION['hlu_stu_seccess'] = "success";
		echo "<script type='text/javascript'>window.location.href='../app.php#/home_learning_details';</script>";}
	else
		{echo mysqli_error($conn);}


?>