<?php error_reporting(E_ERROR | E_PARSE); session_start();

include "../includes/connection.php";

	$id = $_SESSION['id_cms'];

	//If id has no value than redirect to login page
	if(!$id){
		echo "
			<script type='text/javascript'>
				window.location.href='index.php?er=er';
			</script>
			";
	}
	

	$Query = "SELECT * FROM $users WHERE id = '$id'";
	$q_Result = mysqli_query($conn,$Query) or die(mysqli_error());
	$Row = mysqli_fetch_assoc($q_Result);

	if(  ($_SESSION['can_emailct']==$Row['username']) AND ($_SESSION['can_passwordct']==$Row['password'])     ){
		//echo "True";
	}else{
		echo "
			<script type='text/javascript'>
				window.location.href='index.php?er=er';
			</script>
			";
	
		exit();

	}
?>