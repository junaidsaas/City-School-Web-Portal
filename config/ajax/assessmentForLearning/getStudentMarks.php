<?php
	error_reporting(0);
	include "../../../includes/connection.php";

	$test_RefId = $_GET['test_RefId'];
	$sql = "SELECT * FROM $studentTestMarks WHERE test_RefId = '$test_RefId'";
	$request = mysqli_query($conn, $sql);

	$arr = array();
	while($stuMarksData = mysqli_fetch_assoc($request)){
		$arr[] = $stuMarksData;
	}//End while loop

	echo json_encode($arr);

?>
