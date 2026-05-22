<?php session_start();
error_reporting(0);

	include "../../../includes/connection.php";

	//--=========== Get Student Class From Parent's Table ============--//
			$id = $_SESSION['refId_ct'];
			$sql = "SELECT class,stuRegNo FROM $parentInfo WHERE id = '$id'";
			$result = mysqli_query($conn, $sql);
	//--=========== /End Get Student Class From Parent's Table ============--//			
			
			$arr = array();
			if(mysqli_num_rows($result) > 0){
				$stuClass = mysqli_fetch_assoc($result);

					//==== Getting Student Data according to class by Parent Table ====//
					$class = explode('=>', $stuClass['class']);
					$regNo = explode('=>', $stuClass['stuRegNo']);

						for ($i=0; $i < sizeof($class); $i++) { 
							
							$sql2 = "SELECT * FROM $homeLearning WHERE class = '$class[$i]' AND status = 'Active' ORDER BY id DESC";
							$result2 = mysqli_query($conn, $sql2);
							if(mysqli_num_rows($result2) > 0){
								$count = 0;
								while($classLearningData = mysqli_fetch_assoc($result2)){

									$stuRegNum = $regNo[$count];
									//======= Getting Marked status of student ======//
									$sqlMarked 			= "SELECT status,marks FROM $studentMarks WHERE regNo = '$stuRegNum'";
									$resultMarked		= mysqli_query($conn, $sqlMarked);
									if(mysqli_num_rows($resultMarked) > 0){
										while($stuMarkedArray = mysqli_fetch_assoc($resultMarked)){

											//if status is empty than save 'Not Submitted' otherwise exate value
											$classLearningData['statusMarked'] = ($stuMarkedArray['status'] == '') ? 'Not Submitted' :  $stuMarkedArray['status'];
											$classLearningData['marks'] = $stuMarkedArray['marks'];


											$arr[] = $classLearningData;
										};
									}else{
										$arr[] = $classLearningData;
									}//end row condition
									//==== /End Getting Marked status of student ====//
	
									$count = $count + 1;
								}//End While Loop
							}//End Inner If Condition

						}//End For Loop
					//==== End Getting Student Data according to class by Parent Table ====//
				}//End number of row condition

				/*echo "<pre>";
				print_r($arr);
				echo "</pre>";*/

				$json_response = json_encode($arr);
				# Return the response
				echo $json_response;	
?>