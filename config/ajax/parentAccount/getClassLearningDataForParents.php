<?php session_start();

	include "../../../includes/connection.php";

	//--=========== Get Student Class From Parent's Table ============--//
			$id = $_SESSION['refId_ct'];
			$sql = "SELECT class FROM $parentInfo WHERE id = '$id'";
			$result = mysqli_query($conn, $sql);
	//--=========== /End Get Student Class From Parent's Table ============--//			
			
			$arr = array();
			if(mysqli_num_rows($result) > 0){
				$stuClass = mysqli_fetch_assoc($result);

					//==== Getting Student Data according to class by Parent Table ====//
					$class = explode('=>', $stuClass['class']);

						for ($i=0; $i < sizeof($class); $i++) { 
							
							$sql2 = "SELECT * FROM $classLearning WHERE class = '$class[$i]' AND status = 'Active'ORDER BY id DESC";
							$result2 = mysqli_query($conn, $sql2);
							if(mysqli_num_rows($result2) > 0){
								while($classLearningData = mysqli_fetch_assoc($result2)){
									$arr[] = $classLearningData;	
								}//End While Loop
							}//End Inner If Condition

						}//End For Loop
					//==== End Getting Student Data according to class by Parent Table ====//
				}//End number of row condition

				$json_response = json_encode($arr);
				# Return the response
				echo $json_response;	
?>