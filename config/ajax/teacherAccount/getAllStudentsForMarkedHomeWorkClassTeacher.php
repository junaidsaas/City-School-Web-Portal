<?php session_start();
//error_reporting(0);

	include "../../../includes/connection.php";

	//Getting specific details for student marks
	$month = $_GET['month'];
	$week = $_GET['week'];
	$subject = $_GET['subject'];

			//--============== Get Class Teacher Class and Sections ==============--//
			$id = $_SESSION['refId_ct'];
			$sql = "SELECT class,section FROM $teacherInfo WHERE id = '$id'";
			$result = mysqli_query($conn, $sql);
			$row = mysqli_fetch_array($result);
			$allClasses = explode('=>', $row['class']);
			$allSection = explode('=>', $row['section']);
			//--=========== /End Get Class Teacher Class and Sections ============--//



			$classSectionArray = array();//Creating Main array of class and section for "Where" condition in query of getting student
		
			//--======================= Assigning values on Main array ======================--//
			for ($countArray = 1; $countArray < sizeof($allClasses); $countArray++) { 
					$filteredSectionStringArray = explode(',',str_replace(']','', str_replace('[','', str_replace('"','', $allSection[$countArray]))));
					for ($sectionCountAr = 0; $sectionCountAr < sizeof($filteredSectionStringArray); $sectionCountAr++) { 
						$classSectionTempArray = array();
						$classSectionTempArray[] = $allClasses[$countArray];
						$classSectionTempArray[] = $filteredSectionStringArray[$sectionCountAr];
						$classSectionArray[] = $classSectionTempArray;
					}// end inner for condition
			}// end for condition
			//--==================== /End Assigning values on Main array ====================--//

			//echo "<pre>";print_r($classSectionArray);echo "</pre>";
			
				//======Concanating Array values for dirrerent classes======//
				$classArray = array();
				for ($i=0; $i < sizeof($classSectionArray); $i++) { 

					$CSArray 	=	$classSectionArray[$i];
					$class 		= 	trim($CSArray[0]);
					$section 	= 	trim($CSArray[1]);
					
					$sql = "SELECT * FROM $studentInfo WHERE class = '$class' AND section = '$section' ORDER BY regNo";
					$result = mysqli_query($conn, $sql);
					
					$arr 				= array();
					$arrMarked = array();
					if(mysqli_num_rows($result) > 0){
						while($stuClassArray = mysqli_fetch_assoc($result)){

							$stuRegNum = $stuClassArray['regNo'];
							//======= Getting Marked status of student ======//
							$sqlMarked 			= "SELECT status,marks FROM $studentMarks WHERE regNo = '$stuRegNum' AND subject = '$subject' AND month = '$month' AND week = '$week' AND tea_ref_id = '$id'";
							$resultMarked		= mysqli_query($conn, $sqlMarked);
							$stuMarkedArray = mysqli_fetch_assoc($resultMarked);
							//==== /End Getting Marked status of student ====//

							//if status is empty than save 'Not Submitted' otherwise exate value
							$stuClassArray['status'] = ($stuMarkedArray['status'] == '') ? 'Not Submitted' :  $stuMarkedArray['status'];
							$stuClassArray['marks'] = $stuMarkedArray['marks'];
							//Save custom variable for value exista or not to show 'save' button in HTML
							$stuClassArray['valueAvail'] = ($stuMarkedArray['status'] == '') ? false :  true;

							$arr[] = $stuClassArray;//Add student record in array

						}//End whole loop
					}//End num row 0
					//$studentAndMarkedArray 	= array_merge($arr,$arrMarked);//marge alla array (student record and marked of same record)
					$classArray 						= array_merge($classArray,$arr);//marge alla array (student record and marked of same record)

				}//End for loop


				//======/End Concanating Array values for dirrerent classes======//

			//Remove duplicate array values from this array
			$classArray = array_unique($classArray, SORT_REGULAR);
			# JSON-encode the response
			$json_response = json_encode($classArray);
			# Return the response
			echo $json_response;
			//--=========== /End Get All Student Data according to Teacher assigned Classes ============--//

?>