<?php session_start();

	include "../../../includes/connection.php";
	//--============== Get Class Teacher Subject ==============--//
	$id = $_SESSION['refId_ct'];
	$sql = "SELECT section FROM $teacherInfo WHERE id = '$id'";
	$result = mysqli_query($conn, $sql);
	$row = mysqli_fetch_array($result);
	$allSections = explode('=>', $row['section']);
	//--=========== /End Get Class Teacher subject ============--//
	echo json_encode($allSections);

?>