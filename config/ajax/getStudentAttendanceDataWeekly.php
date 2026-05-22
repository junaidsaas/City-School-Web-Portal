<?php

	include "../../includes/connection.php";


	$class = $_GET['class'];
	$sec = $_GET['sec'];
	
	//Getting month1 with year
	$monthPlus1 = substr($_GET['month'],3,2);
	$yearPlus1 = substr($_GET['month'],6,4);
	$month1 = $monthPlus1."-".$yearPlus1;

	//echo "<br/>";

	//Getting month2 with year
	$monthPlus2 = (substr($_GET['month'],3,2)+1);
	$month2 = $monthPlus2."-".$yearPlus1;



	if($sec == 'all'){
				
		$sql = "SELECT * FROM $stuAttendance WHERE stuClass = '$class' AND (attDate LIKE '%".$month1."%' OR attDate LIKE '%".$month2."%')";

	}else{
		
		$sql = "SELECT * FROM $stuAttendance WHERE stuClass = '$class' AND stuSection = '$sec' AND (attDate LIKE '%".$month1."%' OR attDate LIKE '%".$month2."%')";
	}




	if( !($result = mysqli_query($conn, $sql)) ){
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