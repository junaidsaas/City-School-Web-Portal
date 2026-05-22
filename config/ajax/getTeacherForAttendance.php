<?php //session_start();
//error_reporting(0);



	include "../../includes/connection.php";

	$school = $_GET['school'];
	$date = $_GET['date'];

	//======Checking if Attendance data is available on same date than do not return Student list=======//
	$sql1 = "SELECT * FROM $teacheratten WHERE attDate = '$date' AND teaSchool = '$school'";
	$result1 = mysqli_query($conn, $sql1);
	$attAvail = mysqli_fetch_array($result1);
	//====/End Checking if Attendance data is available on same date than do not return Student list====//


		//--=========== Get All Student Data according to Teacher assigned Classes ============--//
		if(!$attAvail){
			
			
			$sql = "SELECT * FROM $teacherInfo WHERE school LIKE ' => ".$school."%' ORDER BY empNo";
			$result = mysqli_query($conn, $sql);
			$arr = array();if(mysqli_num_rows($result) > 0){while($teaData = mysqli_fetch_assoc($result)){$arr[] = $teaData;}}

				# JSON-encode the response


				$json_response = json_encode($arr);
				# Return the response
				echo $json_response;			


		}else{
			$ar = array();
			$json_response = json_encode($ar);
			echo $json_response;			
		}
		//--=========== /End Get All Student Data according to Teacher assigned Classes ============--//					






			

?>