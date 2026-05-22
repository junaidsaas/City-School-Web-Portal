<?php
	error_reporting(0);
	include "../../../includes/connection.php";	

	$stuRefId = $_GET['stuRefId'];
	$stuRegNo = $_GET['stuRegNo'];
	$examType = $_GET['examType'];
	$month = $_GET['month'];
	$year = $_GET['year'];

	$sql = "SELECT * FROM $studentTest WHERE examType = '$examType' AND month = '$month' AND year = '$year'";
	$request = mysqli_query($conn, $sql);

	$arr = array();
	while($row = mysqli_fetch_assoc($request)){$arr[] = $row;}//End while loop

	

	foreach($arr as $value) {
		$id = $value['id'];
		$sql = "SELECT * FROM $studentTestMarks WHERE stu_RefId = '$stuRefId' AND stu_RegNo = '$stuRegNo' AND test_RefId = '$id'";
		$request = mysqli_query($conn, $sql);

		$arr2 = array();
		while($row = mysqli_fetch_assoc($request)){
			$row['sub'] = $value['sub'];
			$row['totalMarks'] = $value['totalMarks'];
			$row['passingMarks'] = $value['passingMarks'];
			$precent = round(($row['obtainMarks'] / $value['totalMarks'])*100);
			$row['precent'] = $precent;

			if($precent >= '90'){
				$row['grade'] = "A+";
				$row['comment'] = "Excellent Academic Performance. Keep it Up!";
			}else if($precent >= '80'){
				$row['grade'] = "A";
				$row['comment'] = "A little effort can make you achieve A+";
			}else if($precent >= '70'){
				$row['grade'] = "B";
				$row['comment'] = "Extra efforts can help bear a higher grade";
			}else if($precent >= '60'){
				$row['grade'] = "C";
				$row['comment'] = "Extra ordinary efforts required for an improved performance";
			}else{
				$row['grade'] = "F";
				$row['comment'] = "Extra ordinary hard work required";
			}


			$arr2[] = $row;
		}//End while loop

	}//End foreach

	echo json_encode($arr2);

?>