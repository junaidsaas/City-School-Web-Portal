<?php
error_reporting(0);
include "../../includes/connection.php";


	$date = $_GET['date'];
	$class = $_GET['class'];
	$section = $_GET['section'];
	$sql = "SELECT * FROM $stuAttendance WHERE stuClass = '$class' AND stuSection = '$section' AND attDate = '$date' ORDER BY id";




//$sql = "SELECT * FROM $parentInfo";
//$sql = "SELECT * FROM $teacherInfo WHERE class LIKE '%".$class."%' AND section LIKE '%".$sec."%'";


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