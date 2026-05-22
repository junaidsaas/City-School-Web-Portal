<?php session_start();

	include "../../../includes/connection.php";
	if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {$_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));}
	$title = $_POST['submitData']['title'];
	$class = $_POST['submitData']['class'];
	$sub = $_POST['submitData']['sub'];
	$section = $_POST['submitData']['section'];
	$totalMarks = $_POST['submitData']['totalMarks'];
	$passingMarks = $_POST['submitData']['passingMarks'];
	$examType = $_POST['submitData']['examType'];
	$month = $_POST['submitData']['month'];
	$year = $_POST['submitData']['year'];
	$description = $_POST['submitData']['description'];
	$cDate = date('d-m-Y');

	$sql = "INSERT INTO $studentTest(
				title,
				class,
				sub,
				section,
				totalMarks,
				passingMarks,
				examType,
				month,
				year,
				description,
				ref_id,
				ref_role,
				createdDate
		)VALUES(
			'$title',
			'$class',
			'$sub',
			'$section',
			'$totalMarks',
			'$passingMarks',
			'$examType',
			'$month',
			'$year',
			'$description',
			'$_SESSION[id_ct]',
			'$_SESSION[ct_role]',
			'$cDate'
		)";

if(!mysqli_query($conn, $sql)){
	echo mysqli_error($conn);
}else{
	echo "Yes";
}
?>
