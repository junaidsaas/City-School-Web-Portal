<?php
include "../../includes/connection.php";

$sql = "SELECT * FROM $classLearning";
$result = mysqli_query($conn,$sql);

$arr = array();
if(mysqli_num_rows($result) > 0){
	while($row = mysqli_fetch_assoc($result)) {
		$arr[] = $row;	
	}	
}

# JSON-encode the response
$json_response = json_encode($arr,JSON_NUMERIC_CHECK);

// # Return the response
echo $json_response;

?>