<?php
	error_reporting(E_ERROR | E_PARSE); session_start();
	echo "<center><img src='../img/744.gif' style='margin-top:200px'><br/><br/>Please wait</center>";

	include "../includes/connection.php";
	if(!$_POST['updateParentSubmit']){die("Access denied");}//Denied direct access to URL




	$id = $_SESSION['id_ct'];
	$sql = "SELECT parImage FROM $parentInfo WHERE id = '$id'";
	$result = mysqli_query($conn, $sql);
	$row = mysqli_fetch_assoc($result);



	//Checking if user didnot upload any file than update previous file
	if($_FILES['uploadPic']['tmp_name'] == ''){
		$final_file = $row['parImage'];
	}else{//If user upload new file than delete old one and upload new
		unlink('../uploads/'.$row['parImage']);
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

	}//End if condition




	$studentImage 		= addslashes($final_file);
	$regNo 				= addslashes($_POST['regNo']);
	$fatherName 		= addslashes($_POST['fatherName']);
	$guardianName 		= addslashes($_POST['guardianName']);
	$gender 			= addslashes($_POST['gender']);
	$occupation 		= addslashes($_POST['occupation']);
	$designation 		= addslashes($_POST['designation']);
	$organization 		= addslashes($_POST['organization']);
	$nic 				= addslashes($_POST['nic']);


	$school = addslashes(implode("=>",$_POST['school']));
	$class = addslashes(implode("=>",$_POST['class']));
	$section = addslashes(implode("=>",$_POST['section']));
	$studentName = addslashes(implode("=>",$_POST['studentName']));
	$stuRegNo = addslashes(implode("=>",$_POST['stuRegNo']));

	$phoneNo = addslashes(implode("=>",$_POST['phoneNo']));
	$mobNo = addslashes(implode("=>",$_POST['mobNo']));
	$emails = addslashes(implode("=>",$_POST['emails']));


$sql = "UPDATE $parentInfo SET
		regNo = '$regNo',
		parImage = '$studentImage',
		fatherName = '$fatherName',
		gurdianName = '$guardianName',
		gender = '$gender',
		occup = '$occupation',
		desig = '$designation',
		organization = '$organization',
		nic = '$nic',
		school = '$school',
		class = '$class',
		section = '$section',
		stuName = '$studentName',
		stuRegNo = '$stuRegNo',
		phone = '$phoneNo',
		mobNo = '$mobNo',
		email = '$emails'
		WHERE id = $id
	";
	

	if(mysqli_query($conn, $sql)){
		$_SESSION['ct_parUp_seccess'] = "success";
	echo "
		<script type='text/javascript'>
 			history.back();
		</script>
	  ";        
    }else{
		echo mysqli_error($conn);
    }


    
?>