<?php session_start();
	session_destroy();
	$_SESSION[] = array();

			//$_SESSION['can_emailct'] 	= "";
			//$_SESSION['can_passwordct'] = "";
	
		echo "
			<script type='text/javascript'>
				window.location.href='../index.php';
			</script>
			";
	
	
	
	
?>