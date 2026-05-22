<?php

include "../includes/connection.php";

	$stuRegNo = $_POST['stuRegNo'];
	$status = $_POST['status'];
	$stuRefId = $_POST['stuRefId'];
	$attDate = $_POST['attDate'];
	$attTime = $_POST['attTime'];
	$stuClass = $_POST['stuClass'];
	$stuSection = $_POST['stuSection'];

	$i = 0;
	foreach ($stuRegNo as $key => $value) {
		
				$sql = "INSERT INTO $stuAttendance (
						stuRegNo,
						status,
						stuRefId,
						attDate,
						attTime,
						stuClass,
						stuSection
				)
				VALUES (
					'$stuRegNo[$i]',
					'$status[$i]',
					'$stuRefId[$i]',
					'$attDate[$i]',
					'$attTime[$i]',
					'$stuClass[$i]',
					'$stuSection[$i]'

				)";	
				if(!mysqli_query($conn, $sql)){echo mysqli_error($conn);}
				$i++;
	}//End Foreach Loop

	echo "
		<script type='text/javascript'>
 			//window.location.href='../app.php#/attendance';
			history.back();
		</script>
	  ";



?>
