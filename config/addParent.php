<?php
	error_reporting(E_ERROR | E_PARSE); session_start();
	echo "<center><img src='../img/744.gif' style='margin-top:200px'><br/><br/>Please wait</center>";

	include "../includes/connection.php";
	if(!$_POST['addParentSubmit']){die("Access denied");}//Denied direct access to URL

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

	$studentImage 		= addslashes($final_file);
	$regNo 			= addslashes($_POST['regNo']);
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


$sql = "INSERT INTO $parentInfo (
		regNo,
		parImage,
		fatherName,
		gurdianName,
		gender,
		occup,
		desig,
		organization,
		nic,
		school,
		class,
		section,
		stuName,
		stuRegNo,
		phone,
		mobNo,
		email
	)
	VALUES (
		'$regNo',
		'$studentImage',
		'$fatherName',
		'$guardianName',
		'$gender',
		'$occupation',
		'$designation',
		'$organization',
		'$nic',
		'$school',
		'$class',
		'$section',
		'$studentName',
		'$stuRegNo',
		'$phoneNo',
		'$mobNo',
		'$emails'
	)";	

	if(!mysqli_query($conn, $sql)){
		echo mysqli_error($conn);
	}else{

			$lastId = mysqli_insert_id($conn);
			/*================Insert Teacher as a user===============*/
				$userImg = $studentImage;
				$fname = $fatherName;
				$lname = "";
				$roleU  = "Parent";
				$username = addslashes($_POST['userEmailId']);
				$password = addslashes($_POST['userPassword']);

				$date = date('d-m-Y');

				$sql = "INSERT INTO $users (
							firstName,
							latName,
							username,
							password,
							registerDate,
							role,
							user_img,
							varcode,
							refId
					)
					VALUES (
						'$fname',
						'$lname',
						'$username',
						'$password',
						'$date',
						'$roleU',
						'$userImg',
						'',
						'$lastId'
					)";	

				if(!mysqli_query($conn, $sql))
				{mysqli_error($conn);}
			/*================/End Insert Teacher as a user===============*/
        


				$_SESSION['ct_par_seccess'] = "success";

				if($_POST['accountSet'])
				{echo "<script type='text/javascript'>window.location.href='../cms/cms_cts.php#/addParent';</script>";}
				else
				{echo "<script type='text/javascript'>window.location.href='../app.php#/addParent';</script>";}

       
          

		
	


       }


    
?>