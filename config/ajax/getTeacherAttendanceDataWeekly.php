<?php

	include "../../includes/connection.php";


	$school = $_GET['school'];
	
	//Getting month1 with year
	$monthPlus1 = substr($_GET['month'],3,2);
	$yearPlus1 = substr($_GET['month'],6,4);
	$month1 = $monthPlus1."-".$yearPlus1;

	//echo "<br/>";

	//Getting month2 with year
	$monthPlus2 = (substr($_GET['month'],3,2)+1);
	$month2 = $monthPlus2."-".$yearPlus1;




				
		$sql = "SELECT * FROM $teacheratten WHERE teaSchool = '$school' AND (attDate LIKE '%".$month1."%' OR attDate LIKE '%".$month2."%')";

	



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