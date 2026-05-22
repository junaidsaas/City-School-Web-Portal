<?php

	include "../../includes/connection.php";


	$class = $_GET['class'];
	$sec = $_GET['sec'];
	
	

	$sql = "SELECT stuTimeTable FROM $sectionTimeTable WHERE class = '$class' AND section = '$sec'";

	 
	if(!($result = mysqli_query($conn, $sql))){
		echo mysqli_error($conn);
	};

	$row = mysqli_fetch_assoc($result);
	

	/*$arr = array();
	if(mysqli_num_rows($result) > 0){
		while($row = mysqli_fetch_assoc($result)) {
			$arr[] = $row;	
		}	
	}*/
	# JSON-encode the response
	


	$json_response = json_encode($row);

	# Return the response
	echo $json_response;
	

?>