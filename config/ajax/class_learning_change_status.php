<?php
	$id = $_GET['id'];
	$status = $_GET['status'];
	include "../../includes/connection.php";	
	$sql = "UPDATE $classLearning SET status = '$status' WHERE id = $id";	
	if(!mysqli_query($conn, $sql)){echo mysqli_error($conn);}	
?>