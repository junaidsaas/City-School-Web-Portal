<?php
	error_reporting(E_ERROR | E_PARSE); session_start();
	echo "<center><img src='../img/744.gif' style='margin-top:200px'><br/><br/>Please wait</center>";

	include "../includes/connection.php";
	//echo ($_POST['submit']);
	if(!$_POST['submit']){die("Access denied");}//Denied direct access to URL

	//if save and active button is clicked than status is 'Active' otherwise 'deactive'
	if($_POST['submitActive'])
	{$status = "Active";}
	else{$status = "Deactive";}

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



$school = $_POST['school'];
$class = $_POST['class'];
$month = $_POST['month'];
$week = $_POST['week'];
$topic = addslashes($_POST['topic']);
$details = addslashes($_POST['details']);
$subject = $_POST['subject'];
$totalMarks = $_POST['totalMarks'];
$file = $final_file;




$sql = "INSERT INTO $homeLearning (
		school,
		class,
		month,
		week,
		topic,
		details,
		subject,
		file,
		totalMarks,
		obtainedMarks,
		status
	)
	VALUES (
		'$school',
		'$class',
		'$month',
		'$week',
		'$topic',
		'$details',
		'$subject',
		'$file',
		'$totalMarks',
		'',
		'$status'
	)";	

	if(mysqli_query($conn, $sql))
		{$_SESSION['hl_stu_seccess'] = "success";
		echo "<script type='text/javascript'>window.location.href='../app.php#/home_learning';</script>";}
	else
		{echo mysqli_error($conn);}


?>