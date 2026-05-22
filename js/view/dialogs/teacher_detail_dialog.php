<?php
	
	include "../../../includes/connection.php";
	include "../../../includes/function_PHP.php";
	
	$id = $_GET['id'];

	$sql = "SELECT * FROM $teacherInfo WHERE id = '$id'";
	$result = mysqli_query($conn, $sql);
	$row = mysqli_fetch_assoc($result);

	







	//print_r($row);
	$school = getDataInArray($row['school'],'=>');
	$class = getDataInArray($row['class'],'=>');
	$section = getDataInArray($row['section'],'=>');
	$subjects = getDataInArray($row['subject'],'=>');

	$emails = getDataInArray($row['emails'],'=>');
	$phone = getDataInArray($row['phoneNos'],'=>');
	$mobile = getDataInArray($row['mobNos'],'=>');

	$lastDegLevel = getDataInArray($row['lastDegLevel'],'=>');
	$lastDegTitle = getDataInArray($row['lastDegTitle'],'=>');
	$majorSub = getDataInArray($row['majorSub'],'=>');
	$endIns = getDataInArray($row['endIns'],'=>');
	$year = getDataInArray($row['year'],'=>');
	$resultIn = getDataInArray($row['resultIn'],'=>');
	$gpaOutIn = getDataInArray($row['gpaOutIn'],'=>');
	$gpa_4 = getDataInArray($row['gpa_4'],'=>');
	$gpa_5 = getDataInArray($row['gpa_5'],'=>');
	$grade = getDataInArray($row['grade'],'=>');
	$percent = getDataInArray($row['percent'],'=>');



	$empName = getDataInArray($row['empName'],'=>');
	$design = getDataInArray($row['design'],'=>');
	$joinDate = getDataInArray($row['joinDate'],'=>');
	$leavDate = getDataInArray($row['leavDate'],'=>');
	$reasontoLeave = getDataInArray($row['reasontoLeave'],'=>');

	
	
?>
<style type="text/css">
	#confirmDialog{
		width:800px;
		padding:100px;
	}

  .customTable th{
    font-size:12px;
  }
  .customTable td{
   font-size:12px; 
  }

  .teacherFormPalat{
    background:#fff;
    padding:20px;
    margin:20px 10px;
    border:1px solid #e6e6e6;
    box-shadow: 5px 5px 5px #cfcfcf;
  }

.sapratorHr{
  border: 1px dashed rgba(221, 221, 221, 0.42);
  margin:0px;
  margin-bottom:10px;
}


</style>


	<md-toolbar>
      <div class="md-toolbar-tools" style="background:#757575">
        <h2>Teacher View</h2>
        <span flex></span>
        <md-button class="md-icon-button" ng-click="cancel()" aria-label="Settings">
         <span class="glyphicon glyphicon-remove-sign"></span>
        </md-button>
      </div>
    </md-toolbar>

<div id="confirmDialog" style="padding:5px 5px;">

















<!--=== Teacher Personal Information Section===-->
<div class="teacherFormPalat">
  <h2 style="margin:-5px 0px">Teacher Details</h2>
  <hr style="border:1px dotted #d8d8d8"/>
<div class="row" style="border-bottom:0px dotted #c5c5c5">
  <div class="col-md-2 col-sm-2 col-xs-12">

        	<div style="border:0px dashed #999;height:100px;">
        		<?php if($row['teaImage'] == ""){?>
        			<img id="showSelectedImage" src="img/user-icon.jpg" alt="image type error" style="width:100%;height:100px;"/>
    			<?php }else{?>
    				<img src="uploads/<?php echo $row['teaImage'];?>" width="100%" height="100px" style="margin-top:0px;border:2px solid #cfcfcf;">
    			<?php }?>
    		</div>

  </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
  <div class="col-md-10 col-sm-10 col-xs-12">
    <!--Row 1 of Side Image-->
      	<table class="table table-striped customTable">
      		<tr>
      			<th>Employee No:</th>
      			<td><?php echo $row['empNo']; ?></td>
      			<th>Teacher Name:</th>
      			<td><?php echo $row['tname']; ?></td>

      		</tr>
      		<tr>
      			<th>Father Name:</th>
      			<td><?php echo $row['tfname']; ?></td>
      			<th>Role:</th>
      			<td><?php echo $row['role']; ?></td>      			
      		</tr>
      		<tr>
      			<th>NIC:</th>
      			<td><?php echo $row['nic']; ?></td>
      			<th>Date of Birth:</th>
      			<td><?php echo $row['dateOfBirth']; ?></td>
      		</tr>      		      		
      	</table>
    <!--/End Row 2 of Side Image-->    
  </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
  </div><!--/End main Row-->
</div>
<!--=== /Teacher Personal Information Section===-->












  <!--=== Classes and Sections Section===-->
<div class="teacherFormPalat">
  <h2 style="margin:-5px 0px">Classes and Sections</h2>
  <hr style="border:1px dotted #d8d8d8"/>

      	<table border="0" class="table table-striped customTable">
		      	<tr>
  					<th>School:</th>
  					<th>Class:</th>
  					<th>Section:</th>
  					<th>Subject:</th>
  				</tr>
	      	<?php
	      		for ($i=1; $i <= sizeOf($school)-1; $i++) { 

      				$sectionParts = getDataInArray($section[$i],',');
	      			echo "
	      				<tr>
	      					<td>$school[$i]</td>
	      					<td>$class[$i]</td>
			      			<td>";

			      				$counter = 0;
			      				foreach ($sectionParts as $value) {
			      					$counter++;
			      					if(strstr($value,"[")){$value = substr_replace($value,"",0,2);} //Removing "["
			      					if(strstr($value,"]")){$value = substr_replace($value,"",-2,2);} //Removing "]"
			      					$value = str_replace('"', '', $value); //Removing ' " '


				      					if( 
				      						($row['role'] == 'Class Teacher' AND $counter == 1 AND $i == 1)
				      						OR
											($row['role'] == 'Subject Head + Class Teacher' AND $counter == 1 AND $i == 1)
				      					){
				      						echo "<i><b style='font-size: 15px;color:#2f2ca9;padding: 2px;'>".trim($class[$i]).$value."</b></i>, ";
				      					}else{
				      						echo trim($class[$i]).$value.", ";
				      					}
			      				}
		      				echo "</td>
		      				<td>$subjects[$i]</td>
	      				</tr>

			      		
	      			";
	      			
	      		}
	      	?>
      	</table>

	<hr class="sapratorHr">      	

      	<table border="0" class="table table-striped customTable">
      		<tr>
      			<th width="20%">Permanent Address:</th>
      			<td><?php echo $row['perAddress']?></td>
  			</tr>
  			<tr>
      			<th>Current Address:</th>
      			<td><?php echo $row['curAddress']?></td>
      		</tr>
      	</table>
</div><!--=== Classes and Sections Section===-->









<!--=== Contact Information Section===-->
<div class="teacherFormPalat">
  <h2 style="margin:-5px 0px">Contact Information</h2>
  <hr style="border:1px dotted #d8d8d8"/>
  <table border="0" class="table table-striped customTable">
  	<tr>
  		<th>Email Address:</th>
  		<td><?php foreach ($emails as $value) {echo "<spa style='display:block'>".$value."</span>";} ?></td>
  		<th>Phone No.:</th>
  		<td><?php foreach ($phone as $value) {echo "<spa style='display:block'>".$value."</span>";} ?></td>
  		<th>Mobile No:</th>
  		<td><?php foreach ($mobile as $value) {echo "<spa style='display:block'>".$value."</span>";} ?></td>
  	</tr>
  </table>
 </div>
 <!--=== Contact Information Section===-->


<!--=== Qualification Section===-->
<div class="teacherFormPalat">
  <h2 style="margin:-5px 0px">Education:</h2>
  <hr style="border:1px dotted #d8d8d8"/>
  
  	<?php 
  		for ($i=1; $i <= sizeOf($lastDegLevel)-1; $i++) { 
  			echo "
  			<table border='0' class='table table-striped customTable'>
				  	<tr>
				  		<th width='10%'>Last Degree Level:</th>
				  		<td width='20%'>$lastDegLevel[$i]</td>
				  		<th width='20%'>Last Degree Title:</th>
				  		<td width='10%'>$lastDegTitle[$i]</td>
				  		<th width='10%'>Major Subjects:</th>
				  		<td width='20%'>$majorSub[$i]</td>
				  	</tr>
				  	<tr>
				  		<th>Educational Institute:</th>
				  		<td>$endIns[$i]</td>
				  		<th>Year of Completion:</th>
				  		<td>$year[$i]</td>
				  		<th>Result In:</th>
				  		<td>
				  			".	
				  				( (trim($resultIn[$i]) == 'Grade') ? '<b>Grade</b>:'.$grade[$i] : '' ).
				  				( (trim($resultIn[$i]) == 'Percentage') ? '<b>Percentage</b>: '.trim($percent[$i]).'%' : '' ).
				  				( (trim($resultIn[$i]) == 'GPA' AND trim($gpaOutIn[$i]) == '4') ? '<b>GPA out of 4 </b>: '.$gpa_4[$i] : '' ).
				  				( (trim($resultIn[$i]) == 'GPA' AND trim($gpaOutIn[$i]) == '5') ? '<b>GPA out of 5 </b>: '.$gpa_5[$i] : '' )
			  				."
			  			</td>
				  	</tr>	
			  	</table>
			  	<hr class='sapratorHr'>
  			";
  		}
  	?>
    
 </div>
 <!--=== Qualification Section===-->








<!--=== Employment History Section===-->
<div class="teacherFormPalat">
  <h2 style="margin:-5px 0px">Employment History:</h2>
  <hr style="border:1px dotted #d8d8d8"/>
	
	<?php
		for ($i=1; $i <= sizeOf($empName)-1; $i++) {
			echo "
			<table border='0' class='table table-striped customTable'> 
					<tr>
						<th>Employer Name:</th>
						<td>$empName[$i]</td>		
						<th>Designation:</th>
						<td>$design[$i]</td>		
					</tr>
					<tr>
						<th>Joining Date:</th>
						<td>$joinDate[$i]</td>
						<th>Leaving Date:</th>
						<td>$leavDate[$i]</td>		
					</tr>
					<tr>
						<th>Reason to Leave:</th>
						<td colspan='3'>$reasontoLeave[$i]</td>
					</tr>
			</table>
			<hr class='sapratorHr'>
			";
		} 
	?>
	

</div>
<!--=== Employment History Section===-->






</div>