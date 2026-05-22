<?php

	include "../../includes/connection.php";


	$params = $_GET['params'];

	$sql = "SELECT * FROM $studentInfo WHERE school = '$params'";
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