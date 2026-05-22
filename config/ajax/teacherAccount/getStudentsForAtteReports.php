<?php session_start();

	include "../../../includes/connection.php";
	include "teacher_includes/getTeacherClassAndSection.php";




	$sql = "SELECT * FROM $studentInfo WHERE class = '$firstClass' AND section = '$firstSection' ORDER BY regNo";
	$result = mysqli_query($conn, $sql);


	$arr = array();
	if(mysqli_num_rows($result) > 0){
		while($row = mysqli_fetch_assoc($result)) {
			$arr[] = $row;	
		}	
	}
	# JSON-encode the response
	


	$json_response = json_encode($arr);

	# Return the response
	echo $json_response;
	

?>