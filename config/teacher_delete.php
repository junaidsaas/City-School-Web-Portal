<?php 
	include "../includes/connection.php";
		
	$id = $_GET['id'];

	

	//Delete Link From Database
	$sql = "DELETE FROM $teacherInfo WHERE id = '$id'";

	if(!mysqli_query($conn, $sql)){
		echo "Could not delete.".mysqli_error($conn);
	}else{		
  		echo "
			<script type='text/javascript'>
				//window.location.href='../pages/dashboard/#/candidateLink';
				history.back();
			</script>
			";
	}
?>