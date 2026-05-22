 <?php error_reporting(E_ERROR | E_PARSE); session_start();
    if($_SESSION['edit_tea_atte'] == "success"){
      echo "<span ng-init='getSuccessMsg();'></span>";
      $_SESSION['edit_tea_atte'] = "none";
    }
 ?>

<!--Top Heading out of Row Class-->
<h1 style="margin-top:65px;color:#7387a8">Teacher Attendance Edit</h1>
<hr/>
<!--/Top Heading out of Row Class-->

<div class="container">


<form action="config/submitTeacherAttendanceEdit.php" method="POST">
	<div class="teacherFormPalat">
		

		<div class="row">
			<div class="col-md-3">
				<label>Input Emp No.</label>
				<input type="text" name="regNo" class="form-control" ng-model="teaReg" ng-change="getTeacherDataFromAttendance(teaReg)" required/>
				<br/>
			</div><!--End col-md-3-->
			<div class="col-md-3">
				<label>Teacher First Name</label>
				<input type="text" class="form-control" ng-model="teacherDataInfo.tname" readonly/>
			</div><!--End col-md-3-->
			<div class="col-md-3">
				<label>Teacher Last Name</label>
				<input type="text" class="form-control" ng-model="teacherDataInfo.tfname" readonly/>				
			</div><!--End col-md-3-->
			<div class="col-md-3">
				<label>Teacher School</label>
				<input type="text" class="form-control" value="{{teacherDataInfo.school.split('=>')[1]}}" readonly/>				
			</div><!--End col-md-3-->
		</div><!--End Row-->



		<div class="row">
			<div class="col-md-3">
				<label>Current Date</label>
				<input type="text" id="single_cal5" name="regNo" name="submittedDate"  ng-model="cDate" class="form-control" readonly/>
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
					<option>Late</option>
				</select>
			</div><!--End col-md-3-->
			<div class="col-md-3">
				<br/>
				<input type="hidden" name="idRef" value="{{teacherDataStatus.id}}">
				<input type="submit" ng-disabled="!(teacherDataInfo.tname.length > 0) || !(changeStatus.length > 0)" name="editTeaAttSubmit" class="btn btn-primary" style="width:100%"/>				
			</div><!--End col-md-3-->
		</div><!--End Row-->		


	</div><!--end teacherFormPalat Container-->
</form><!--End Form-->

</div><!--End Container-->