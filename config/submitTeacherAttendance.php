<?php
error_reporting(0);
include "../includes/connection.php";


	date_default_timezone_set("Asia/Karachi"); 
	$date = date('d-m-Y');
    $time = date('h:i:s a');
		


	$teaRegNo = $_POST['teaRegNo'];
	$status = $_POST['status'];
	$teaRefId = $_POST['teaRefId'];
	$teaDate = $_POST['teaDate'];
	$timeIn = $_POST['timeIn'];
	$timeOut = $_POST['timeOut'];
	$teaSchool = $_POST['teaSchool'];

/*	echo "<pre>";
		print_r($stuRegNo);
		print_r($status);
		print_r($stuRefId);
		print_r($attDate);
		print_r($attTime);
	echo "</pre>";

*/

//echo $timeIn[1];

	$i = 0;
	foreach ($teaRegNo as $key => $value) {
	


				$sql = "INSERT INTO $teacheratten (
					teaRegNo,
					status,
					teaRefId,
					attDate,
					attTime,
					teaSchool,
					teaInTime,
					teaOutTime
				)
				VALUES (
					'$teaRegNo[$i]',
					'$status[$i]',
					'$teaRefId[$i]',
					'$teaDate[$i]',
					'$time',
					'$teaSchool[$i]',
					'$timeIn[$i]',
					'$timeOut[$i]'
					
				)";	
				if(!mysqli_query($conn, $sql)){
					echo mysqli_error($conn);
				};
				$i++;
	}//End Foreach Loop




	echo "
		<script type='text/javascript'>
 			window.location.href='../app.php#/teacherAttendance';
			//history.back();
		</script>
	  ";












?>
