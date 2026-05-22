<?php 

	include "../../includes/connection.php";

	$class = $_GET['class'];
	$subject = $_GET['subject'];
	$section = $_GET['section'];
	$eType = $_GET['eType'];
	$eMonth = $_GET['eMonth'];
	$eYear = $_GET['eYear'];

	$sql = "SELECT * FROM $studentTest WHERE class = '$class' AND sub = '$subject' AND section = '$section' OR section = 'all' AND examType = '$eType' AND month = '$eMonth' AND year = '$eYear'";
	$result = mysqli_query($conn, $sql);
	$arr = array();
	while($row = mysqli_fetch_assoc($result)) {$arr[] = $row;}	
	echo json_encode($arr);

?>