<?php

	include "../../includes/connection.php";


	$regNo= $_GET['reg'];

	$sql = "SELECT * FROM $teacherInfo WHERE empNo = '$regNo'";
	$result = mysqli_query($conn, $sql);

	//$row = mysql_fetch_assoc($result);
	

	
	$row = mysqli_fetch_assoc($result);
	

	# JSON-encode the response
	$json_response = json_encode($row);

	# Return the response
	echo $json_response;
	

?>