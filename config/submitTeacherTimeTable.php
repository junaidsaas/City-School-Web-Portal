<?php error_reporting(0);

	echo "<center><img src='../img/744.gif' style='margin-top:200px'><br/><br/>Please wait</center>";

	if(!$_POST['teacher_timeTable_Upload']){die("Access denied!");}

	include "../includes/connection.php";

	//echo "<pre>";
		//print_r($_FILES['timeTable']['name'][0]);
	//echo "</pre>";
	$empNo = $_POST['empNo'];
	$id = $_POST['id'];




	$i = 0;
	foreach ($empNo as $key => $value) {

	$sql = "SELECT teaTimeTable FROM $teacherInfo WHERE id = '$id[$i]'";
	$result = mysqli_query($conn, $sql);
	$row = mysqli_fetch_assoc($result);
	
		//Checking if user didnot upload any file than update previous file
	if($_FILES['timeTable']['tmp_name'][$i] == ''){
		$final_file = $row['teaTimeTable'];
	}else{//If user upload new file than delete old one and upload new

			unlink('../uploads/teacher_timetable/'.$row['teaTimeTable']);
			/*--------------------------------------------------------*/
			//Config of attached files
			$file = rand(1000000,10000000000)."-".$_FILES['timeTable']['name'][$i];
		    $file_loc = $_FILES['timeTable']['tmp_name'][$i];
			$folder="../uploads/teacher_timetable/";
			$new_file_name = strtolower($file);
			$final_file=str_replace(' ','-',$new_file_name);
			//Move file from temp folder to uploads folder
			if(!move_uploaded_file($file_loc,$folder.$final_file)){
				//if there is no upload file of could not be move, save empty value
				$final_file = "";
			};
			/*--------------------------------------------------------*/
	}//File upload condition

		$sql = "UPDATE $teacherInfo SET
					teaTimeTable = '$final_file'
				WHERE id = $id[$i]
			";	

		if(!mysqli_query($conn, $sql)){
			echo mysqli_error($conn);
		}
		$i++;
	}//End Foreach Loop






	


	echo "
		<script type='text/javascript'>
 			//window.location.href='../app.php#/timetable_teacher';
			history.back();
		</script>
	  ";





?>