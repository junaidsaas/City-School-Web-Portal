<?php session_start();
//error_reporting(0);

	include "../../../includes/connection.php";
	include "teacher_includes/getTeacherClassAndSection.php";

		

	//======Getting Students for Class Teacher for comparing them registration number with parents table=======//
	$sql = "SELECT * FROM $studentInfo WHERE class = '$firstClass' AND section = '$firstSection' ORDER BY regNo";
	$result = mysqli_query($conn, $sql);
	//======Getting Students for Class Teacher for comparint them registration number with parents table=======//



		//--=========== Get All Student Data according to Teacher assigned Classes ============--//

			//$sql = "SELECT * FROM $studentInfo WHERE class = '$firstClass' AND section = '$firstSection' ORDER BY regNo";
			//$result = mysqli_query($conn, $sql);
			//$stuData = mysqli_fetch_assoc($result);

			$arr = array();
			if(mysqli_num_rows($result) > 0){

				while($stuData = mysqli_fetch_assoc($result)){

					$stuRegistrationNo = $stuData['regNo'];
					$sql2 = "SELECT * FROM $parentInfo WHERE stuRegNo = '$stuRegistrationNo'";
					$result2 = mysqli_query($conn, $sql2);
					$parentData = mysqli_fetch_assoc($result2);

					
					if($parentData){
						$arr[] = $parentData;
					}
				}

			}
				
			//echo "<pre>";
			//print_r($arr);
			//echo "</pre>";

				# JSON-encode the response
				$json_response = json_encode($arr);
				# Return the response
				echo $json_response;			


		//--=========== /End Get All Student Data according to Teacher assigned Classes ============--//					






			

?>