<?php session_start();

	include "../../../includes/connection.php";
	$tea_id = $_SESSION['refId_ct'];

	$stu_id = trim($_GET['id']);
	$regNo = trim($_GET['regNo']);
	$status = trim($_GET['status']);
	$marks = trim(addslashes($_GET['marks']));
	$month = trim($_GET['month']);
	$week = trim($_GET['week']);
	$subject = trim($_GET['subject']);


	//Getting same data if available for insert or update query=====//
	$sql = "SELECT * FROM $studentMarks WHERE regNo = '$regNo' AND month = '$month' AND week = '$week' AND subject = '$subject' AND tea_ref_id = '$tea_id' AND stu_ref_id = '$stu_id'";
	//$sql = "SELECT * FROM $studentMarks WHERE regNo = '$regNo' AND month = '$month'";
	$result = mysqli_query($conn, $sql);
	$row = mysqli_fetch_assoc($result);
	echo "<pre>";
	print_r($row);
	echo "</pre>";
	//Getting same data if available for insert or update query=====//

	

	if(!$row['id']){//If data is not available

				$sql = "INSERT INTO $studentMarks (
						regNo,
						month,
						week,
						subject,
						status,
						marks,
						stu_ref_id,
						tea_ref_id
					)
					VALUES (
						'$regNo',
						'$month',
						'$week',
						'$subject',
						'$status',
						'$marks',
						'$stu_id',
						'$tea_id'
					)";	
					
					//Execute Query
					if(!mysqli_query($conn, $sql)){echo mysqli_error($conn);}
					echo "Insert";

	}else{//If data is available
		

				$sql = "UPDATE $studentMarks SET
						status 		= '$status',
						marks 		= '$marks'
						WHERE regNo = '$regNo' AND month = '$month' AND week = '$week' AND subject = '$subject' AND tea_ref_id = '$tea_id' AND stu_ref_id = '$stu_id'
				";	
					//Execute Query
					if(!mysqli_query($conn, $sql)){echo mysqli_error($conn);}
					echo "Update";
	
	}//End condition


?>