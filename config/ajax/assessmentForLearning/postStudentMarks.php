<?php session_start();
	
	error_reporting(0);
	include "../../../includes/connection.php";	
	$obtainMarks = $_GET['obtainMarks'];
	$stu_RefId = $_GET['stu_RefId'];
	$stu_RegNo = $_GET['stu_RegNo'];
	$test_RefId = $_GET['test_RefId'];
	$teacher_refId = $_SESSION['refId_ct'];


	$sql = "SELECT * FROM $studentTestMarks WHERE stu_RefId = '$stu_RefId' AND stu_RegNo = '$stu_RegNo' AND test_RefId = '$test_RefId'";
	$request = mysqli_query($conn, $sql);
	$row = mysqli_fetch_assoc($request);
	$id = $row['id'];

	if($id){
		$sql = "UPDATE $studentTestMarks SET obtainMarks = '$obtainMarks' WHERE id = '$id'";
		if(!mysqli_query($conn, $sql)){echo mysqli_error($conn);
		}else{echo "Update!";}

	}else{

		$sql = "INSERT INTO $studentTestMarks (obtainMarks,stu_RefId,stu_RegNo,test_RefId,teacher_refId)
				VALUES ('$obtainMarks','$stu_RefId','$stu_RegNo','$test_RefId','$teacher_refId')";	
		
				if(!mysqli_query($conn, $sql)){echo mysqli_error($conn);
				}else{echo "Submitted!";}

	}//end if condition


	

?>