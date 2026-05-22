<?php session_start();

	include "../../../includes/connection.php";

	//--=========== Get Student RegNo From Parent's Table ============--//
			$id = $_SESSION['refId_ct'];
			$sql = "SELECT stuRegNo FROM $parentInfo WHERE id = '$id'";
			$result = mysqli_query($conn, $sql);
	//--=========== /End Get Student RegNo From Parent's Table ============--//			
			
			$arr = array();
			if(mysqli_num_rows($result) > 0){
				while($stuRegNoFromTable = mysqli_fetch_assoc($result)){

					//==== Getting Student Data according to stuRegNo by Parent Table ====//
					$reg = explode('=>', $stuRegNoFromTable['stuRegNo']);

						for ($i=0; $i < sizeof($reg); $i++) { 
							
							$sql2 = "SELECT * FROM $studentInfo WHERE regNo = '$reg[$i]'";
							$result2 = mysqli_query($conn, $sql2);
							if(mysqli_num_rows($result2) > 0){
								$stuInfo = mysqli_fetch_assoc($result2);
								$arr[] = $stuInfo;	
							}//End Inner If Condition

						}//End For Loop





					//==== End Getting Student Data according to stuRegNo by Parent Table ====//

					
				}//End While Loop
			}//End number of row condition

				$json_response = json_encode($arr);
				# Return the response
				echo $json_response;	
?>