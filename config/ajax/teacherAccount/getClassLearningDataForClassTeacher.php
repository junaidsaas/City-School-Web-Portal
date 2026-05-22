<?php session_start();

	include "../../../includes/connection.php";
	include "teacher_includes/getTeacherClassAndSection.php";
	//$firstClass


$sql = "SELECT * FROM $classLearning WHERE class = '$firstClass' AND status = 'Active' ORDER BY id DESC";
if(!($result = mysqli_query($conn,$sql))){
	echo mysqli_error($conn);
};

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