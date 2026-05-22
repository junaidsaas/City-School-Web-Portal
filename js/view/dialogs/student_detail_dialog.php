<?php
	
	include "../../../includes/connection.php";
	include "../../../includes/function_PHP.php";
	
	$id = $_GET['id'];

	$sql = "SELECT * FROM $studentInfo WHERE id = '$id'";
	$result = mysqli_query($conn, $sql);
	$row = mysqli_fetch_assoc($result);

	$nameOfSib = getDataInArray($row['nameOfSibPAF'],"=>");
	$email = getDataInArray($row['emails'],"=>");
	$mobileNos = getDataInArray($row['mobileNos'],"=>");
?>
<style type="text/css">
	#confirmDialog{
		width:800px;
	}

  .customTable th{
    font-size:14px;
  }
  .customTable td{
   font-size:12px; 
  }

</style>


	<md-toolbar>
      <div class="md-toolbar-tools" style="background:#757575">
        <h2>Student View</h2>
        <span flex></span>
        <md-button class="md-icon-button" ng-click="cancel()" aria-label="Settings">
         <span class="glyphicon glyphicon-remove-sign"></span>
        </md-button>
      </div>
    </md-toolbar>

<div id="confirmDialog" style="padding:5px 5px;">





<!--[Preview Covering Note]-->
    <div class="panel panel-default panel-primary" id="panel">
        <div class="panel-heading"><h1 class="panel-title">Registration No. <?php echo $row['regNo']?></h1></div><!--Panel Heading Close-->
        <div class="panel-body" id="panelBody">

        <div class="col-md-3">
        	<center>
        		<?php if($row['stuImage'] == ""){?>
        			<img src="img/user-icon.jpg" width="165px" style="margin-top:25px;border:2px solid #cfcfcf;border-radius:10px">
    			<?php }else{?>
    				<img src="uploads/<?php echo $row['stuImage'];?>" width="165px" style="margin-top:0px;border:2px solid #cfcfcf;border-radius:10px">
    			<?php }?>
    		</center>
    	</div>

        <div class="col-md-9">
        	

          <table border="0" class="table table-striped customTable" style="margin:0px">
            <tr>
              <td width="25%"><b>Name</b></td>
              <td width="25%"><?php echo $row['name']." ".$row['fname'] ?></td>
              <td width="25%"><b>Gender</b></td>
              <td width="25%"><?php echo $row['gender']?></td>              
            </tr>
            <tr>
              <td><b>School</b></td>
              <td><?php echo $row['school']?></td>            
              <td><b>Class</b></td>
              <td><?php echo $row['class']?></td>
            </tr>
            <tr>
              <td><b>Section</b></td>
              <td><?php echo $row['section']?></td>
              <td><b>Class / Section of Sibling</b></td>
              <td><?php echo $row['classSecSib']?></td>
          	</tr>
          	<tr>
              <td><b>Name of Sibling in PAF</b></td>
              <td>
		              	<ul style="margin:0px;padding:0px;list-style-type:none">
		              	<?php 
							foreach ($nameOfSib as $value) {
								echo "<li>".$value."</li>";
			              	}              	
		              	?>
		              	</ul>
              </td>
			  <td><b>Email Address</b></td>
              <td>
		              	<ul style="margin:0px;padding:0px;list-style-type:none">
		              	<?php 
							foreach ($email as $value) {
								echo "<li>".$value."</li>";
			              	}              	
		              	?>
		              	</ul>
              </td>              
            </tr>
            <tr>
              <td><b>Mobile No.</b></td>
			  <td>
		              	<ul style="margin:0px;padding:0px;list-style-type:none">
		              	<?php 
							foreach ($mobileNos as $value) {
								echo "<li>".$value."</li>";
			              	}              	
		              	?>
		              	</ul>			  	
			  </td>
			  <td></td>
			  <td></td>
            </tr>            
           </table>

        </div>




        </div><!--Panel Body Close-->
    </div><!--Main Panel Close-->
    <!--[Preview Covering Note]-->





</div>