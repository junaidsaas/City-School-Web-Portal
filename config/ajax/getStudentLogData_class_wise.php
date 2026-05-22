<?php

	include "../../includes/connection.php";


	$class = $_GET['class'];
	

	if($_GET['sec'] == 'all'){
		
		$sql = "SELECT * FROM $studentInfo WHERE class = '$class'";

	}else{
		
		$sec = $_GET['sec'];
		$sql = "SELECT * FROM $studentInfo WHERE class = '$class' AND section = '$sec' ORDER BY regNo";
	}

	
	$result = mysqli_query($conn, $sql);

	//$row = mysql_fetch_assoc($result);
	

	$arr = array();
	if(mysqli_num_rows($result) > 0){
		while($row = mysqli_fetch_assoc($result)) {
			$arr[] = $row;	
		}	
	}
	# JSON-encode the response
	


	$json_response = json_encode($arr);

	# Return the response
	echo $json_response;
	

?>