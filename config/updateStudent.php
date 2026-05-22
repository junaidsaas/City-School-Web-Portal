<?php error_reporting(E_ERROR | E_PARSE); session_start();

	echo "<center><img src='../img/744.gif' style='margin-top:200px'><br/><br/>Please wait</center>";
	include "../includes/connection.php";
	if(!$_POST['addStudenUpdate']){die("Access denied");}//Denied direct access to URL


	$id = $_GET['id'];

	$sql = "SELECT stuImage FROM $studentInfo WHERE id = '$id'";
	$result = mysqli_query($conn, $sql);
	$row = mysqli_fetch_assoc($result);


	//Checking if user didnot upload any file than update previous file
	if($_FILES['uploadPic']['tmp_name'] == ''){
		$final_file = $row['stuImage'];
	}else{//If user upload new file than delete old one and upload new
		unlink('../uploads/'.$row['stuImage']);
			/*--------------------------------------------------------*/
			//Config of attached files
			$file = rand(1000000,10000000000)."-".$_FILES['uploadPic']['name'];
		    $file_loc = $_FILES['uploadPic']['tmp_name'];
			$folder="../uploads/";
			$new_file_name = strtolower($file);
			$final_file=str_replace(' ','-',$new_file_name);
			//Move file from temp folder to uploads folder
			if(!move_uploaded_file($file_loc,$folder.$final_file)){
				//if there is no upload file of could not be move, save empty value
				$final_file = "";
			};
			/*--------------------------------------------------------*/
	}




	$studentImage 		= addslashes($final_file);
	$regNo 				= addslashes($_POST['regNo']);
	$studentName 		= addslashes($_POST['studentName']);
	$studentFatherName 	= addslashes($_POST['studentFatherName']);
	$gender 			= addslashes($_POST['gender']);
	$class 				= addslashes($_POST['class']);
	$classSection 		= addslashes($_POST['classSection']);
	$classSibling 		= addslashes($_POST['classSibling']);
	$school 			= addslashes($_POST['school']);

	$nameOfSibling = "";
	foreach($_POST['nameOfSibling'] as $aa){	
		$nameOfSibling .= $aa . "=>";
	}// End For Each

	$emails = "";
	foreach($_POST['email'] as $aa){	
		$emails .= $aa . "=>";
	}// End For Each

	$mobile = "";
	foreach($_POST['mobile'] as $aa){	
		$mobile .= $aa . "=>";
	}// End For Each

	
//$sql = "UPDATE MyGuests SET lastname='Doe' WHERE id=2";
$sql = "UPDATE $studentInfo SET
			stuImage 		= '$studentImage',
			regNo			= '$regNo',
			name 			= '$studentName',
			fname 		= '$studentFatherName',
			gender 		= '$gender',
			class 		= '$class',
			section 		= '$classSection',
			classSecSib	= '$classSibling',
			school 		= '$school',
			nameOfSibPAF	= '$nameOfSibling',
			emails		= '$emails',
			mobileNos 	= '$mobile'
		WHERE id = '$id'  
	";	

	if(mysqli_query($conn, $sql)) {
	    $_SESSION['ct_update_stu'] = "seccess";
		echo "
			<script type='text/javascript'>
	 			//window.location.href='../app.php#/addStudent';
				history.back();
			</script>
		  ";

	}else {
    	echo "Error updating record: " . mysqli_error($conn);
	}


    
?>