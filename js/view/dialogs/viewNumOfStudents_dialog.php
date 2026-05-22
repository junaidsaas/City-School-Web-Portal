<?php
	
	include "../../../includes/connection.php";
	include "../../../includes/function_PHP.php";
	
	$id = $_GET['id'];

	$sql = "SELECT * FROM $parentInfo WHERE id = '$id'";
	$result = mysqli_query($conn, $sql);
	$row = mysqli_fetch_assoc($result);

	//print_r($row);
	$school = explode("=>", $row['school']);
	$class = explode("=>", $row['class']);
	$section = explode("=>", $row['section']);
	$stuName = explode("=>", $row['stuName']);
	$stuRegNo = explode("=>", $row['stuRegNo']);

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


</style>


	<md-toolbar>
      <div class="md-toolbar-tools" style="background:#757575">
        <h2>Parent View</h2>
        <span flex></span>
        <md-button class="md-icon-button" ng-click="cancel()" aria-label="Settings">
         <span class="glyphicon glyphicon-remove-sign"></span>
        </md-button>
      </div>
    </md-toolbar>

<div id="confirmDialog" style="padding:5px 5px;">

	  <!--=== Select Student Section ===-->
	<div class="teacherFormPalat">
	  <h2 style="margin:-5px 0px">Select Students</h2>
	  <hr style="border:1px dotted #d8d8d8"/>
	      	<table border="0" class="table table-striped customTable">
			      	<tr>
			      		<th>Sr#</th>
	  					<th>School:</th>
	  					<th>Class:</th>
	  					<th>Section:</th>
	  					<th>Student Name:</th>
	  					<th>Student Reg No.:</th>
	  				</tr>
		      	<?php
		      		for ($i=0; $i <= sizeOf($school)-1; $i++) { 
	      				$sectionParts = getDataInArray($section[$i],',');
	      				$sr = ($i +1);
		      			echo "
		      				<tr>
		      					<td>$sr</td>
		      					<td>$school[$i]</td>
		      					<td>$class[$i]</td>
				      			<td>$section[$i]</td>
			      				<td>$stuName[$i]</td>
			      				<td>$stuRegNo[$i]</td>
		      				</tr>
		      			";
		      		}
		      	?>
	      	</table>
	</div><!--=== Select Student Section ===-->

</div>