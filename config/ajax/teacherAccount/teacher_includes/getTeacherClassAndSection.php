<?php
		//--=========== Get Teacher assigned Classes ============--//
		$id = $_SESSION['refId_ct'];
		$sql = "SELECT class,section FROM $teacherInfo WHERE id = '$id'";
		$result = mysqli_query($conn, $sql);
		$row = mysqli_fetch_array($result);
		$allClasses = explode('=>', $row['class']);
		$allSection = explode('=>', $row['section']);
		



			if(strpos($allSection[1], ',')){
				$allSection = explode(',', $allSection[1]);
				$firstSection 	= trim(str_replace('"', '', str_replace('["', '', $allSection[0])));
			}else{
				$firstSection 	= trim(str_replace('"]', '', str_replace('["', '', $allSection[1])));
			}



		$firstClass  	= 	trim($allClasses[1]);//0 is empty in DB that's way 1 is first
		//$firstSection 	= trim(str_replace('"', '', str_replace('=> ["', '', $allSection[0])));
		//--=========== /End Get Teacher assigned Classes ============--//

?>