<?php session_start();

	include "../../../includes/connection.php";
	//--============== Get Class Teacher Subject ==============--//
	$id = $_SESSION['refId_ct'];
	$sql = "SELECT subject FROM $teacherInfo WHERE id = '$id'";
	$result = mysqli_query($conn, $sql);
	$row = mysqli_fetch_array($result);
	$allSubjects = explode('=>', $row['subject']);
	//--=========== /End Get Class Teacher subject ============--//
	echo json_encode($allSubjects);

?>