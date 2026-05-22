<?php session_start();
	//error_reporting(0);
	include "../../../includes/connection.php";
	if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {$_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));}

		$id = $_POST['submitData']['id'];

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


	$sql = "UPDATE $studentTest SET
  title = '$title',
  class = '$class',
  sub = '$sub',
  section = '$section',
  totalMarks = '$totalMarks',
  passingMarks = '$passingMarks',
  examType = '$examType',
  month = '$month',
  year = '$year',
  description = '$description',
	ref_id = '$_SESSION[id_ct]',
	ref_role = '$_SESSION[ct_role]',
	createdDate = '$cDate'
  WHERE id = '$id'";
	if(mysqli_query($conn, $sql)){
    echo "Update";
  }else{
    echo mysqli_error($conn);
  }

?>
