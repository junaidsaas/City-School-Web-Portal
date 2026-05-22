<?php session_start();

	include "../../../includes/connection.php";

	
			$id = $_SESSION['refId_ct'];
			$sql = "SELECT stuRegNo FROM $parentInfo WHERE id = '$id'";
			$result = mysqli_query($conn, $sql);
			

			if(mysqli_num_rows($result) > 0){

				$stuRegNoFromTable = mysqli_fetch_assoc($result);
				$reg = explode('=>', $stuRegNoFromTable['stuRegNo']);



				$json_response = json_encode($reg);
				# Return the response
				echo $json_response;

			}else{

				$arr = [];
				$json_response = json_encode($arr);
				# Return the response
				echo $json_response;
			}
?>