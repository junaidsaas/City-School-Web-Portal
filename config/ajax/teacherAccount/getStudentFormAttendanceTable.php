<?php session_start();
//error_reporting(0);

	include "../../../includes/connection.php";
	$regNo = $_GET['reg'];
	$date = date('d-m-Y');

			
			$sql = "SELECT * FROM $stuAttendance WHERE stuRegNo = '$regNo' AND attDate = '$date'";
			$result = mysqli_query($conn, $sql);
						

			$row = mysqli_fetch_assoc($result);

			if($row){
				# JSON-encode the responses
				$json_response = json_encode($row);
				# Return the response
				echo $json_response;
			}else{
				$ar = array();
				$json_response = json_encode($ar);
				echo $json_response;			
			}

?>