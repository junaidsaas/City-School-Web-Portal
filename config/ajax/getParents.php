<?php
error_reporting(0);
include "../../includes/connection.php";


if($_GET['school'] == ""){
	$sql = "SELECT * FROM $parentInfo";	
}else{

	$school = $_GET['school'];
		$sql = "SELECT * FROM $parentInfo WHERE school LIKE '%".$school."%'";

}



if($_GET['class'] != ""){

	if($_GET['section'] == "all"){
		$class = $_GET['class'];
		$sql = "SELECT * FROM $parentInfo WHERE class LIKE '%".$class."%'";
	}else{
		$class = $_GET['class'];
		$sec = $_GET['section'];
		$sql = "SELECT * FROM $parentInfo WHERE class LIKE '%".$class."%' AND section LIKE '%".$sec."%'";
	}
}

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