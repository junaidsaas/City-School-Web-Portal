<?php session_start();
//error_reporting(0);

	include "../../../includes/connection.php";



			//--=========== Get All Student Data according to Teacher assigned Classes ============--//
			$id = $_SESSION['refId_ct'];
			$sql = "SELECT class FROM $teacherInfo WHERE id = '$id'";
			$result = mysqli_query($conn, $sql);
			$row = mysqli_fetch_array($result);
			$allClasses = explode('=>', $row['class']);
				
			$allClasses = array_unique($allClasses, SORT_STRING);

			/*======== Create new array with unique values========*/
			$arr = array();
			for ($i=1; $i < sizeof($allClasses); $i++)
			{if (!in_array(trim($allClasses[$i]), $arr)) { $arr[] = trim($allClasses[$i]); }}
			/*======== /End Create new array with unique values========*/

    
			# JSON-encode the response
			$json_response = json_encode($arr);
			# Return the response
			echo $json_response;
			//--=========== /End Get All Student Data according to Teacher assigned Classes ============--//

?>