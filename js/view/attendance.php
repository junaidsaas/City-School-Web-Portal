<style type="text/css">
  .customTable th{
    font-size:14px;
  }
  .customTable td{
   font-size:12px; 
  }
  .stydent_log_container{
    border:1px solid #dcdcdc;
  }


.present md-radio-button.md-checked .md-off {border-color: green;}
.present md-radio-button.md-checked .md-on {background: green;}

.absent md-radio-button.md-checked .md-off {border-color: red;}
.absent md-radio-button.md-checked .md-on {background: red;}

.exemption md-radio-button.md-checked .md-off {border-color: #c63405;}
.exemption md-radio-button.md-checked .md-on {background: #c63405;}

.leave md-radio-button.md-checked .md-off {border-color: orange;}
.leave md-radio-button.md-checked .md-on {background: orange;}

</style>

<!--Top Heading out of Row Class-->
<h1 style="margin-top:65px;color:#7387a8">Student Attendance</h1>
<hr/>
<!--/Top Heading out of Row Class-->

<div class="container">

<h4 style="float:left">Manage Daily Attendance</h4>

<button type="button" class="btn btn-success" ng-show="showAttTable" ng-click="showAttTable = !showAttTable" style="float:right">Back</button>
<br/><br/>
<table class="table customTable" border="0" ng-hide="showAttTable">
	<tr style="background:#e9e9ea;">
		<th>Current Date</th>
		<th>Current Time</th>
		<th>Select Class</th>
		<th>Select Section</th>
		<th>Manage Attendance</th>
	</tr>
	<tr>
		<td><input type="text" id="single_cal5" class="form-control" ng-model="cDate" readonly></td>
		<td><input type="text" class="form-control" value="{{clock | date:'hh:mm:ss a'}}" readonly></td>
		<td>
			<select class="form-control" ng-model="selectedClass" ng-mouseleave="getSectionValue(selectedClass);" name="selectClass">
				<option>-Select Class-</option>
				<option ng-repeat="class in classData">{{class}}</option>
			</select>
		</td>
		<td>
			<select class="form-control" ng-model="selectedSection" name="selectSection">
				<option>-Select Section-</option>
				<option ng-repeat="sec in sectionData">{{sec}}</option>
			</select>
		</td>		
		<td>
			<button type="button" class="btn btn-primary" ng-disabled="(selectedClass == '-Select Class-' || selectedSection == '-Select Section-')" ng-click="getStudentsByClass(selectedClass,selectedSection); getAttExistingData(currentDate,selectedClass,selectedSection);" style="width:100%;">Manage</button>
		</td>
	</tr>
</table>












<span ng-show="showAttTable" style="background:#fff;display: block;padding: 18px;border: 2px solid rgba(127, 127, 127, 0.33);">

	<div ng-show="studentData == ''" style="text-align:center">
		<h2 style="color:#7387a8">Addendance is submitted</h2>
	</div>

<form ng-show="studentData != ''" action="config/submitStudentAttendance.php" method="POST">



<div style="width:100%;border: 1px solid #bfbfbf;padding:10px;margin-bottom:10px;text-align:center;background: linear-gradient(#fefefe,#f8f8f8);">
	<h3>Attendance of class {{selectedClass}}</h3>
	{{currentDate}} <br/>
	{{clock | date:'hh:mm:ss a'}} <br/>
</div><!--Box hHeader-->

		<table class="table table-striped customTable" style="border: 1px solid #bfbfbf;">
			<tr style="background:#e9e9ea;">
				<th width="5%">Sr #</th>
				<th width="15%">Registration No.</th>
				<th width="15%">Student Image</th>
				<th width="20%">Full Name</th>
				<th width="45%">Status</th>
			</tr>
			<tr ng-repeat="stuData in studentData">
				<td>{{$index+1}}</td>
				<td>{{stuData.regNo}}</td>
				<td>
                  <span ng-show="stuData.stuImage == ''">
                      <img src="img/user-icon.jpg" class="img-circle" style="width:30px;height:30px;border:1px solid #cecece">
                  </span>
                  <span ng-show="stuData.stuImage != ''">
                      <img src="uploads/{{stuData.stuImage}}" class="img-circle" style="width:30px;height:30px;border:1px solid #cecece">
                  </span>					
				</td>
				<td>{{stuData.name}} {{stuData.fname}}</td>
				<td>

		                    <md-radio-group ng-model="ansType" flex="md-row" style="margin:0px;padding:0px"  layout="row">
		                      <span class="present"><md-radio-button value="Present" style="margin-top:0px;margin-bottom:0px">Present</md-radio-button></span>
		                      <span class="absent"><md-radio-button value="Absent" style="margin-top:0px;margin-bottom:0px">Absent</md-radio-button></span>
		                      <span class="exemption"><md-radio-button value="Exemption" value="exemption" style="margin-top:0px;margin-bottom:0px">Exemption</md-radio-button></span>
		                      <span class="leave"><md-radio-button value="Leave" style="margin-top:0px;margin-bottom:0px">Leave</md-radio-button></span>
		                    </md-radio-group>
		                    <input type="hidden" name="status[]" required value="{{ansType}}">

		                    <input type="hidden" name="stuRegNo[]" value="{{stuData.regNo}}">
		                    <input type="hidden" name="stuRefId[]" value="{{stuData.id}}">
							<input type="hidden" name="attDate[]" value="{{currentDate}}">
							<input type="hidden" name="attTime[]" value="{{clock | date:'hh:mm:ss a'}}">
							<input type="hidden" name="stuClass[]" value="{{selectedClass}}">
							<input type="hidden" name="stuSection[]" value="{{selectedSection}}">

				</td>
			</tr>
		</table>
		<div style="width:100%;text-align:right">
			<input type="submit" name="stuAttSub" class="btn btn-primary" value="Submit">
		</div>
</form>

</span>


</div><!--End Container-->

