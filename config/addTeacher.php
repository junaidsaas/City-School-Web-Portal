<?php error_reporting(E_ERROR | E_PARSE); session_start();

//echo "Please wait...";
echo "<center><img src='../img/744.gif' style='margin-top:200px'><br/><br/>Please wait</center>";

	include "../includes/connection.php";	

	if(!$_POST['addTeacher_form_submit']){die('Access denied!');}

		function arrayToString($array){
			$stringVar = "";
			foreach ($array as $value){$stringVar .= " => ".$value;}
			return addslashes($stringVar);
		}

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


		
		//===  <!--=== Teacher Personal Information Section===-->  ===//
		$teacherImage 	= addslashes($final_file);
		$teacherEmpNo 	= addslashes($_POST['teacherEmpNo']);
		$teacherName 	= addslashes($_POST['teacherName']);
		$teacherfname 	= addslashes($_POST['teacherfname']);
		$role 	= addslashes($_POST['role']);
		$nicNo 	= addslashes($_POST['nicNo']);
		$dateOfBirth 	= addslashes($_POST['dateOfBirth']);
		
		//===  <!--=== Teacher Personal Information Section===-->  ===//

		//echo "<hr>";

		//===  <!--=== Classes and Sections Section===-->  ===//

		$school = arrayToString($_POST['school']);
		$class = arrayToString($_POST['class']);
		$section = arrayToString($_POST['section']);
		$subject 	= arrayToString($_POST['subject']);
		$perAddress = $_POST['perAddress'];
		$curAddress = $_POST['curAddress'];
		//===  <!--=== Classes and Sections Section===-->  ===//
		
		//echo "<hr>";

		//===  <!--=== Contact Information Section===-->  ===//
		$email = arrayToString($_POST['email']);
		$phone = arrayToString($_POST['phone']);
		$mobile = arrayToString($_POST['mobile']);

		//===  <!--=== Contact Information Section===-->  ===//

		//echo "<hr>";

		//<!--=== Qualification Section===-->//
		$lastDegreeLevel = arrayToString($_POST['lastDegreeLevel']);
		//echo "<br>";
		$lastDegreeTitle = arrayToString($_POST['lastDegreeTitle']);
		//echo "<br>";
		$majorSub = arrayToString($_POST['majorSub']);
		//echo "<br>";
		$eduIns = arrayToString($_POST['eduIns']);
		//echo "<br>";
		$yearOfCom = arrayToString($_POST['yearOfCom']);
		//echo "<br>";
		$result = arrayToString($_POST['result']);
		//echo "<br>";
		$gpa_rank = arrayToString($_POST['gpa_rank']);
		//echo "<br>";
		$selGrade = arrayToString($_POST['selGrade']);
		//echo "<br>";
		$percent = arrayToString($_POST['percent']);
		//echo "<br>";
		$gpa_4 = arrayToString($_POST['gpa_4']);
		//echo "<br>";
		$gpa_5 = arrayToString($_POST['gpa_5']);
		//echo "<br>";
		//<!--=== Qualification Section===-->//

		//echo "<hr>";

		//<!--=== Employment History Section===-->//
		$emperName = arrayToString($_POST['emperName']);
		$desig = arrayToString($_POST['desig']);
		$joiningDate = arrayToString($_POST['joiningDate']);
		$leavingDate = arrayToString($_POST['leavingDate']);
		$reason = arrayToString($_POST['reason']);
		//echo "<hr>";



$sql = "INSERT INTO $teacherInfo (
			teaImage,
			empNo,
			tname,
			tfname,
			role,
			nic,
			dateOfBirth,

			school,
			class,
			section,
			subject,
			perAddress,
			curAddress,

			emails,
			phoneNos,
			mobNos,

			lastDegLevel,
			lastDegTitle,
			majorSub,
			endIns,
			year,
			resultIn,
			gpaOutIn,
			gpa_4,
			gpa_5,
			grade,
			percent,

			empName,
			design,
			joinDate,
			leavDate,
			reasontoLeave
	)
	VALUES (
		'$teacherImage',
		'$teacherEmpNo',
		'$teacherName',
		'$teacherfname',
		'$role',
		'$nicNo',
		'$dateOfBirth',
		
		'$school',
		'$class',
		'$section',
		'$subject',
		'$perAddress',
		'$curAddress',
		
		'$email',
		'$phone',
		'$mobile',
		
		'$lastDegreeLevel',
		'$lastDegreeTitle',
		'$majorSub',
		'$eduIns',
		'$yearOfCom',
		'$result',
		'$gpa_rank',
		'$gpa_4',
		'$gpa_5',		
		'$selGrade',
		'$percent',
		
		'$emperName',
		'$desig',
		'$joiningDate',
		'$leavingDate',
		'$reason'
	)";	

if(!mysqli_query($conn, $sql)){
	echo mysqli_error($conn);
}else{

	$lastId = mysqli_insert_id($conn);
			/*================Insert Teacher as a user===============*/
			
				$userImg = $teacherImage;
				$fname = $teacherName;
				$lname = $teacherfname;
				$roleU  = $role;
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

				$_SESSION['ct_tea_seccess'] = "success";

				if($_POST['accountSet'])
				{echo "<script type='text/javascript'>window.location.href='../cms/cms_cts.php#/addTeacher';</script>";}
				else
				{echo "<script type='text/javascript'>window.location.href='../app.php#/addTeacher';</script>";}

					
				
		

			


};


?>

