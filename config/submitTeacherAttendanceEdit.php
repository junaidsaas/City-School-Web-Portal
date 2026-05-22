<?php //error_reporting(E_ERROR | E_PARSE); 
session_start();

if(!$_POST['editTeaAttSubmit']){die('Access denied!');}

include "../includes/connection.php";

$newStatus = $_POST['changeStatus'];
$id = $_POST['idRef'];

$sql = "UPDATE $teacheratten SET status = '$newStatus' WHERE id = '$id'";

$result = mysqli_query($conn, $sql);
		
		$_SESSION['edit_tea_atte'] = "success";
		echo "
			<script type='text/javascript'>
				window.location.href='../app.php#/teacherEditAttendance';
			</script>
			";

?>