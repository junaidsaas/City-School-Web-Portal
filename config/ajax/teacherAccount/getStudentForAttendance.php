<?php session_start();
error_reporting(0);



	include "../../../includes/connection.php";

	if($_GET['class'] AND $_GET['sec'] AND $_GET['date']){
		$firstClass 	= $_GET['class'];
		$firstSection 	= $_GET['sec'];
		$currentDate 	= $_GET['date'];
	}else{

		date_default_timezone_set("Asia/Karachi"); 
		$currentDate = date('d-m-Y');		
		include "teacher_includes/getTeacherClassAndSection.php";	
	}



	


	//======Checking if Attendance data is available on same date than do not return Student list=======//
	$sql1 = "SELECT * FROM $stuAttendance WHERE attDate = '$currentDate' AND stuClass = '$firstClass' AND stuSection = '$firstSection'";
	$result1 = mysqli_query($conn, $sql1);
	$attAvail = mysqli_fetch_array($result1);
	//====/End Checking if Attendance data is available on same date than do not return Student list====//



		//--=========== Get All Student Data according to Teacher assigned Classes ============--//
		if(!$attAvail){

			$sql = "SELECT * FROM $studentInfo WHERE class = '$firstClass' AND section = '$firstSection' ORDER BY regNo";
			$result = mysqli_query($conn, $sql);
			$arr = array();if(mysqli_num_rows($result) > 0){while($stuData = mysqli_fetch_assoc($result)){$arr[] = $stuData;}}
				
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