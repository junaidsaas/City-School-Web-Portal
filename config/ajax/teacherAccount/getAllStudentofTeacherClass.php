<?php session_start();
//error_reporting(0);

	include "../../../includes/connection.php";

	$class = $_GET['class'];

			//--============== Get Class Teacher Class and Sections ==============--//
			$id = $_SESSION['refId_ct'];
			$sql = "SELECT class,section FROM $teacherInfo WHERE id = '$id'";
			$result = mysqli_query($conn, $sql);
			$row = mysqli_fetch_array($result);
			$allClasses = explode('=>', $row['class']);
			$allSection = explode('=>', $row['section']);
			//--=========== /End Get Class Teacher Class and Sections ============--//

	if($class == 'all'){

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
					
					$arr = array();if(mysqli_num_rows($result) > 0){while($stuClassArray = mysqli_fetch_assoc($result)){$arr[] = $stuClassArray;}}
					$classArray = array_merge($classArray,$arr);
				}
				//======/End Concanating Array values for dirrerent classes======//

			//Remove duplicate array values from this array
			$classArray = array_unique($classArray, SORT_REGULAR);
			# JSON-encode the response
			$json_response = json_encode($classArray);
			# Return the response
			echo $json_response;
			//--=========== /End Get All Student Data according to Teacher assigned Classes ============--//


	}else{

		//Find the index of selected class in existing array
		$classIndex = array_search( (int) $class, $allClasses);
		$filteredSectionStringArray = explode(',',str_replace(']','', str_replace('[','', str_replace('"','', $allSection[$classIndex]))));
		
				//======Concanating Array values for dirrerent classes======//
				$classArray = array();
				for ($i=0; $i < sizeof($filteredSectionStringArray); $i++) { 

					$section 	= 	trim($filteredSectionStringArray[$i]);
					
					$sql = "SELECT * FROM $studentInfo WHERE class = '$class' AND section = '$section' ORDER BY regNo";
					$result = mysqli_query($conn, $sql);
					
					$arr = array();if(mysqli_num_rows($result) > 0){while($stuClassArray = mysqli_fetch_assoc($result)){$arr[] = $stuClassArray;}}
					$classArray = array_merge($classArray,$arr);
				}
				//======/End Concanating Array values for dirrerent classes======//

			//Remove duplicate array values from this array
			$classArray = array_unique($classArray, SORT_REGULAR);
			# JSON-encode the response
			$json_response = json_encode($classArray);
			# Return the response
			echo $json_response;
			//--=========== /End Get All Student Data according to Teacher assigned Classes ============--//
	}

	
	














	



?>