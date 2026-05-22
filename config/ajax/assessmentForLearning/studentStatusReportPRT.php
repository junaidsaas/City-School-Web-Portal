<?php
	//error_reporting(0);
	include "../../../includes/connection.php";

	$regNo = $_GET['regNo'];
	$statusDate = $_GET['status_date'];
	$sql = "SELECT * FROM $studentStatus WHERE stu_RegNo = '$regNo' AND status_date = '$statusDate'";
	if(!($request = mysqli_query($conn, $sql))){
		echo mysqli_error($conn);
	};

	$arr = array();
	while($stuMarksData = mysqli_fetch_assoc($request)){
		$arr[] = $stuMarksData;
	}//End while loop

	echo json_encode($arr);

?>
