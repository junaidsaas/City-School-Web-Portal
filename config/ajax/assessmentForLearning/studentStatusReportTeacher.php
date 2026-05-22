<?php
	//error_reporting(0);
	include "../../../includes/connection.php";

	$class = $_GET['class'];
	$section = $_GET['section'];
	$statusDate = $_GET['status_date'];
	$sql = "SELECT * FROM $studentStatus WHERE class = '$class' AND section = '$section' AND status_date = '$statusDate'";
	if(!($request = mysqli_query($conn, $sql))){
		echo mysqli_error($conn);
	};

	$arr = array();
	while($stuMarksData = mysqli_fetch_assoc($request)){
		$arr[] = $stuMarksData;
	}//End while loop

	echo json_encode($arr);

?>
