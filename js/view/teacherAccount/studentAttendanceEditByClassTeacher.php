 <?php error_reporting(E_ERROR | E_PARSE); session_start();
    if($_SESSION['edit_stu_atte'] == "success"){
      echo "<span ng-init='getSuccessMsg();'></span>";
      $_SESSION['edit_stu_atte'] = "none";
    }
 ?>

<!--Top Heading out of Row Class-->
<h1 style="margin-top:65px;color:#7387a8">Student Attendance Edit</h1>
<hr/>
<!--/Top Heading out of Row Class-->

<div class="container">


<form action="config/ajax/teacherAccount/submitStudentAttendanceEdit.php" method="POST">
	<div class="teacherFormPalat">
		

		<div class="row">
			<div class="col-md-3">
				<label>Input reg No.</label>
				<input type="text" name="regNo" class="form-control" ng-model="stuReg" ng-change="getStudentDataFromAttendance(stuReg)" required/>
				<br/>
			</div><!--End col-md-3-->
			<div class="col-md-3">
				<label>Student First Name</label>
				<input type="text" class="form-control" ng-model="studentDataInfo.name" readonly/>
			</div><!--End col-md-3-->
			<div class="col-md-3">
				<label>Student Last Name</label>
				<input type="text" class="form-control" ng-model="studentDataInfo.fname" readonly/>				
			</div><!--End col-md-3-->
			<div class="col-md-3">
				<label>Student Class and Section</label>
				<input type="text" class="form-control" value="{{studentDataInfo.class}}{{studentDataInfo.section}}" readonly/>				
			</div><!--End col-md-3-->
		</div><!--End Row-->



		<div class="row">
			<div class="col-md-3">
				<label>Current Date</label>
				<input type="text" name="regNo" name="submittedDate" value="{{clock | date: 'dd-MM-yyyy'}}" class="form-control" readonly/>
			</div><!--End col-md-3-->
			<div class="col-md-3">
				<label>Current Status</label>
				<input type="text" class="form-control" ng-model="changeStatus" readonly/>
			</div><!--End col-md-3-->
			<div class="col-md-3">
				<label>Change Status</label>
				<select class="form-control" name="changeStatus" required>
					<option value="">-Select-</option>
					<option>Present</option>
					<option>Absent</option>
					<option>Exemption</option>
					<option>Leave</option>
				</select>
			</div><!--End col-md-3-->
			<div class="col-md-3">
				<br/>
				<input type="hidden" name="idRef" value="{{studentDataStatus.id}}">
				<input type="submit" name="editStuAttSubmit" class="btn btn-primary" style="width:100%"/>				
			</div><!--End col-md-3-->
		</div><!--End Row-->		


	</div><!--end teacherFormPalat Container-->
</form><!--End Form-->

</div><!--End Container-->