<?php //error_reporting(0);

	echo "<center><img src='../img/744.gif' style='margin-top:200px'><br/><br/>Please wait</center>";

	if(!$_POST['class_timeTable_Upload']){die("Access denied!");}

	include "../includes/connection.php";

	//echo "<pre>";
		//print_r($_FILES['timeTable']['name'][0]);
	//echo "</pre>";
	
	$school = $_POST['school'];
	$class = $_POST['classVal'];
	$sec = $_POST['sectionVal'];




	$i = 0;
	foreach ($sec as $key => $value) {

	$sql = "SELECT id,stuTimeTable FROM $sectionTimeTable WHERE class = '$class[$i]' AND section = '$sec[$i]'";
	$result = mysqli_query($conn, $sql);
	$row = mysqli_fetch_assoc($result);
	
	echo "<h1>".$row['stuTimeTable']."</h1>";

	if($row['id']){//if data exists than updae data

		//echo "<h1>Update</h1>";

				//Checking if user didnot upload any file than update previous file
				if($_FILES['timeTable']['tmp_name'][$i] == ''){
				$final_file = $row['stuTimeTable'];
				}else{//If user upload new file than delete old one and upload new

					unlink('../uploads/class_timetable/'.$row['stuTimeTable']);
					/*--------------------------------------------------------*/
					//Config of attached files
					$file = rand(1000000,10000000000)."-".$_FILES['timeTable']['name'][$i];
				    $file_loc = $_FILES['timeTable']['tmp_name'][$i];
					$folder="../uploads/class_timetable/";
					$new_file_name = strtolower($file);
					$final_file=str_replace(' ','-',$new_file_name);
					//Move file from temp folder to uploads folder
					if(!move_uploaded_file($file_loc,$folder.$final_file)){
						//if there is no upload file of could not be move, save empty value
						$final_file = "";
					};
					/*--------------------------------------------------------*/
				}//File upload condition

				$sql = "UPDATE $sectionTimeTable SET
							school = '$school[$i]',
							class = '$class[$i]',
							section = '$sec[$i]',
							stuTimeTable = '$final_file'
						WHERE class = '$class[$i]' AND section = '$sec[$i]'
					";	

				if(!mysqli_query($conn, $sql)){
					echo mysqli_error($conn);
				}

				//Update into Student Table
				$sqlStuInsert1 = "UPDATE $studentInfo SET stuTimeTable = '$final_file' WHERE school = '$school[$i]' AND class = '$class[$i]' AND section = '$sec[$i]'";	
				if(!mysqli_query($conn, $sqlStuInsert1)){
					echo mysqli_error($conn);
				}else{
					//echo "<hr/>Update Upeate<hr/>";
				}
				//End Update into Student Table


	}else{//if not exists than insert new data

	//echo "<h1>Insert</h1>";

					/*--------------------------------------------------------*/
					//Config of attached files
					$file = rand(1000000,10000000000)."-".$_FILES['timeTable']['name'][$i];
				    $file_loc = $_FILES['timeTable']['tmp_name'][$i];
					$folder="../uploads/class_timetable/";
					$new_file_name = strtolower($file);
					$final_file=str_replace(' ','-',$new_file_name);
					//Move file from temp folder to uploads folder
					if(!move_uploaded_file($file_loc,$folder.$final_file)){
						//if there is no upload file of could not be move, save empty value
						$final_file = "";
					};
					/*--------------------------------------------------------*/

				//Insert into SectionTimeTable
				$sql = "INSERT INTO $sectionTimeTable (school,class,section,stuTimeTable)
						VALUES ('$school[$i]','$class[$i]','$sec[$i]','$final_file')";	

				if(!mysqli_query($conn, $sql)){
					echo mysqli_error($conn);
				}
				//Insert into SectionTimeTable

				//Update into Student Table
				$sqlStuUpdate2 = "UPDATE $studentInfo SET stuTimeTable = '$final_file' WHERE school = '$school[$i]' AND class = '$class[$i]' AND section = '$sec[$i]'";	
				if(!mysqli_query($conn, $sqlStuUpdate2)){
					echo mysqli_error($conn);
				}else{
					//echo "<hr/>Insert Upeate<hr/>";
				}
				//End Update into Student Table


	}//end if condition





		$i++;
	}//End Foreach Loop






	


	echo "
		<script type='text/javascript'>
 			//window.location.href='../app.php#/timetable_teacher';
			history.back();
		</script>
	  ";





?>