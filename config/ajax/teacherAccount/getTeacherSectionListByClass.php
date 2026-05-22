<?php session_start();
//error_reporting(0);

	include "../../../includes/connection.php";

	$class = $_GET['class'];

			//--=========== Get All Student Data according to Teacher assigned Classes ============--//
			$id = $_SESSION['refId_ct'];
			$sql = "SELECT class,section FROM $teacherInfo WHERE id = '$id'";
			$result = mysqli_query($conn, $sql);
			$row = mysqli_fetch_array($result);
			$allClasses = explode('=>', $row['class']);
			$allSection = explode('=>', $row['section']);
				

			$arr = array();
			//--======================= Assigning values on Main array ======================--//
			for ($countArray = 1; $countArray < sizeof($allClasses); $countArray++) { 
					
				if($class == trim($allClasses[$countArray])){

					$filteredSectionStringArray = explode(',',str_replace(']','', str_replace('[','', str_replace('"','', $allSection[$countArray]))));
					
					for ($sectionCountAr = 0; $sectionCountAr < sizeof($filteredSectionStringArray); $sectionCountAr++) { 
						
						$sectionValue = $filteredSectionStringArray[$sectionCountAr];
						if (!in_array(trim($sectionValue), $arr)) { $arr[] = trim($sectionValue); }

					}// end inner for condition

				}



			}// end for condition
			//--==================== /End Assigning values on Main array ====================--//


   
			# JSON-encode the response
			$json_response = json_encode($arr);
			# Return the response
			echo $json_response;
			//--=========== /End Get All Student Data according to Teacher assigned Classes ============--//

?>
