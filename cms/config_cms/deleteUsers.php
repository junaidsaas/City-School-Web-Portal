<?php

	$id = $_GET['id'];
	
	include "../../includes/connection.php";

	$sql = "DELETE FROM $users WHERE id = '$id'";


if(!mysqli_query($conn, $sql)){
	echo mysqli_error($conn);
}else{
	//echo "Done";
	//$_SESSION['teacherAddSuccess'] = "success";
	echo "
		<script type='text/javascript'>
 			window.location.href='../cms_cts.php#/userLog';
 			//history.back();
		</script>
	  ";

};

?>