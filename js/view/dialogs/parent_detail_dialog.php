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

	$phone = explode("=>", $row['phone']);
	$mobNo = explode("=>", $row['mobNo']);
	$email = explode("=>", $row['email']);

	
	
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
        <h2>Parent View</h2>
        <span flex></span>
        <md-button class="md-icon-button" ng-click="cancel()" aria-label="Settings">
         <span class="glyphicon glyphicon-remove-sign"></span>
        </md-button>
      </div>
    </md-toolbar>

<div id="confirmDialog" style="padding:5px 5px;">




<!--=== Teacher Personal Information Section===-->
<div class="teacherFormPalat">
  <h2 style="margin:-5px 0px">Parent Details</h2>
  <hr style="border:1px dotted #d8d8d8"/>
<div class="row" style="border-bottom:0px dotted #c5c5c5">
		  <div class="col-md-2 col-sm-2 col-xs-12">

		        	<div style="border:0px dashed #999;height:100px;">
		        		<?php if($row['parImage'] == ""){?>
		        			<img id="showSelectedImage" src="img/user-icon.jpg" alt="image type error" style="width:100%;height:100px;"/>
		    			<?php }else{?>
		    				<img src="uploads/<?php echo $row['parImage'];?>" width="100%" height="100px" style="margin-top:0px;border:2px solid #cfcfcf;">
		    			<?php }?>
		    		</div>

		  </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
		  <div class="col-md-10 col-sm-10 col-xs-12">
		    <!--Row 1 of Side Image-->
		      	<table class="table table-striped customTable">
		      		<tr>
		      			<th>Reg No:</th>
		      			<td><?php echo $row['regNo']; ?></td>
		      			<th>Father Name:</th>
		      			<td><?php echo $row['fatherName']; ?></td>

		      		</tr>
		      		<tr>
		      			<th>Guardian Name:</th>
		      			<td><?php echo $row['gurdianName']; ?></td>
		      			<th>Gender:</th>
		      			<td><?php echo $row['gender']; ?></td>      			
		      		</tr>
		      		<tr>
		      			<th>Occupation:</th>
		      			<td><?php echo $row['occup']; ?></td>
		      			<th>Designation:</th>
		      			<td><?php echo $row['desig']; ?></td>      			
		      		</tr>
		      		<tr>
		      			<th>Organization:</th>
		      			<td><?php echo $row['organization']; ?></td>      			
		      			<th>NIC:</th>
		      			<td><?php echo $row['nic']; ?></td>      			
		      		</tr>
		      	</table>
		    <!--/End Row 2 of Side Image-->    
		  </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
  </div><!--/End main Row-->
</div><!-- /End class 'teacherFormPalat'-->
<!--=== /Teacher Personal Information Section===-->




	  <!--=== Select Student Section ===-->
	<div class="teacherFormPalat">
	  <h2 style="margin:-5px 0px">Select Students</h2>
	  <hr style="border:1px dotted #d8d8d8"/>
	      	<table border="0" class="table table-striped customTable">
			      	<tr>
	  					<th>School:</th>
	  					<th>Class:</th>
	  					<th>Section:</th>
	  					<th>Student Name:</th>
	  					<th>Student Reg No.:</th>
	  				</tr>
		      	<?php
		      		for ($i=0; $i <= sizeOf($school)-1; $i++) { 
	      				$sectionParts = getDataInArray($section[$i],',');
		      			echo "
		      				<tr>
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


	<!--=== Contact Information Section===-->
	<div class="teacherFormPalat">
	  <h2 style="margin:-5px 0px">Contact Information</h2>
	  <hr style="border:1px dotted #d8d8d8"/>
	  <table border="0" class="table table-striped customTable">
	  	<tr>
	  		<th>Phone No:</th>
	  		<td><?php foreach ($phone as $value) {echo "<spa style='display:block'>".$value."</span>";} ?></td>
	  		<th>Mobile No.:</th>
	  		<td><?php foreach ($mobNo as $value) {echo "<spa style='display:block'>".$value."</span>";} ?></td>
	  		<th>Emails:</th>
	  		<td><?php foreach ($email as $value) {echo "<spa style='display:block'>".$value."</span>";} ?></td>
	  	</tr>
	  </table>
	 </div>
	 <!--=== Contact Information Section===-->


</div><!-- /End class 'teacherFormPalat'-->

