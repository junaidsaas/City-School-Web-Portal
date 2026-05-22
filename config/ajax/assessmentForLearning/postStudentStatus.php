<?php session_start();

	error_reporting(0);
	include "../../../includes/connection.php";
	$subject = $_GET['subject'];
  	$status = $_GET['status'];
	$refid = $_GET['refid'];
	$regNo = $_GET['regNo'];
  	$stuName = $_GET['stuName'];
  	$sclass = $_GET['sclass'];
  	$sSection = $_GET['sSection'];
  	$teacherName = $_SESSION['fname_ct']." ".$_SESSION['lname_ct'];
	$teacher_refId = $_SESSION['refId_ct'];
	$status_date = $_GET['status_date'];


	$sql = "SELECT * FROM $studentStatus WHERE stu_RefId = '$refid' AND stu_RegNo = '$regNo' AND teacher_refId = '$teacher_refId'";
	$request = mysqli_query($conn, $sql);
	if(!($row = mysqli_fetch_assoc($request))){
		echo mysqli_error($conn);
	};
	$id = $row['id'];

	if($id){
		$sql = "UPDATE $studentStatus SET status = '$status' WHERE id = '$id'";
		if(!mysqli_query($conn, $sql)){echo mysqli_error($conn);
		}else{echo "Update!";}

	}else{

		$sql = "INSERT INTO $studentStatus (subject,status,teacherName,studentName,class,section,stu_RefId,stu_RegNo,teacher_refId,status_date)
				VALUES ('$subject','$status','$teacherName','$stuName','$sclass','$sSection','$refid','$regNo','$teacher_refId','$status_date')";

				if(!mysqli_query($conn, $sql)){echo mysqli_error($conn);
				}else{echo "Submitted!";}

	}//end if condition




?>
