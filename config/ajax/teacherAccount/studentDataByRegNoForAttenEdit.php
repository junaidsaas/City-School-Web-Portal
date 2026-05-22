<?php session_start();

	include "../../../includes/connection.php";
	include "teacher_includes/getTeacherClassAndSection.php";

	$regNo= $_GET['reg'];



	$sql = "SELECT * FROM $studentInfo WHERE regNo = '$regNo' AND class = '$firstClass' AND section ='$firstSection'";
	$result = mysqli_query($conn, $sql);

	//$row = mysql_fetch_assoc($result);

	
	$row = mysqli_fetch_assoc($result);
	

	# JSON-encode the response
	$json_response = json_encode($row);

	# Return the response
	echo $json_response;
	

?>