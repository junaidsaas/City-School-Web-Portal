<?php session_start();
error_reporting(0);
	include "../../../includes/connection.php";
	include "teacher_includes/getTeacherClassAndSection.php";

	//--============== Get Class for Class Teacher ==============--//
	$id = $_SESSION['refId_ct'];
	$sql = "SELECT class,subject FROM $teacherInfo WHERE id = '$id'";
	$result = mysqli_query($conn, $sql);
	$row = mysqli_fetch_array($result);
	$allClasses = explode('=>', $row['class']);
	$allSubjects = explode('=>', $row['subject']);
	//--=========== /End Get Class for Class Teacher ============--//

		$homeLearningArray = array();
			for ($i=0; $i < sizeof($allClasses); $i++) { 

					$class 	 = trim($allClasses[$i+1]);
					$subject = trim($allSubjects[$i+1]);
					
					$sql = "SELECT * FROM $homeLearning WHERE class = '$class' AND subject = '$subject' ORDER BY id";
					$result = mysqli_query($conn, $sql);
					
					$arr = array();
							if(mysqli_num_rows($result) > 0){
								while($homeLearningAr = mysqli_fetch_assoc($result)){
									$arr[] = $homeLearningAr;
								}
							}
					$homeLearningArray = array_merge($homeLearningArray,$arr);
				}
				//======/End Concanating Array values for dirrerent classes======//


			//Remove duplicate array values from this array
				
			$homeLearningArray = array_unique($homeLearningArray, SORT_REGULAR);
			
			# JSON-encode the response
			$json_response = json_encode($homeLearningArray);
			# Return the response
			echo $json_response;
			//--=========== /End Get All Student Data according to Teacher assigned Classes ============--//



?>