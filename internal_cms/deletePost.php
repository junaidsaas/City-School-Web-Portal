<?php

	$id = $_GET['id'];
	
	include "../includes/connection.php";

	$sql = "DELETE FROM $internalcms WHERE id = '$id'";


if(!mysqli_query($conn, $sql)){
	echo mysqli_error($conn);
}else{
	//echo "Done";
	//$_SESSION['teacherAddSuccess'] = "success";
	echo "
		<script type='text/javascript'>
 			window.location.href='http://pafiantrack.com/app.php#/postarticle';
 			//history.back();
		</script>
	  ";

};

?>