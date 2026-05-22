<?php session_start();

	include "../../../includes/connection.php";
	include "teacher_includes/getTeacherClassAndSection.php";


	$sql = "SELECT * FROM $teacherInfo WHERE class LIKE '%".$firstClass."%' AND section LIKE '%".$firstSection."%' ORDER BY empNo";



	
	$result = mysqli_query($conn, $sql);
	

	$arr = array();
	if(mysqli_num_rows($result) > 0){
		$kk = 0;
		while($row = mysqli_fetch_assoc($result)) {

			$classArray 	= explode('=>', $row['class']);//Split Class String into array
			$classIndex 	= array_search((int)$firstClass,$classArray); //find the Selected Class index
			$sectionArray 	= explode('=>', $row['section'])[$classIndex]; //Select the Section String in this index
			$sectionVal 	= str_replace('"','',trim(str_replace('["', '', str_replace('"]', '', $sectionArray))));//Filtering clean values
			$sectionIndex 	= array_search($firstSection,explode(',', $sectionVal));// Find the index of Selected Section

			if((string)$sectionIndex >= "0")
			{$arr[] = $row;}
		}	
	}
	# JSON-encode the response
	


	$json_response = json_encode($arr);

	# Return the response
	echo $json_response;
	

?>