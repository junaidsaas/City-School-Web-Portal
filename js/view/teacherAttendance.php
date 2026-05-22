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

.leave md-radio-button.md-checked .md-off {border-color: orange;}
.leave md-radio-button.md-checked .md-on {background: orange;}

</style>







                                



<!--Top Heading out of Row Class-->
<h1 style="margin-top:65px;color:#7387a8">Teacher Attendance</h1>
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
		<th>Select School</th>
		<th>Manage Attendance</th>
	</tr>
	<tr>
		<!--data-inputmask="'mask': '99-99-9999'"-->
		<td><input type="text" id="single_cal4" placeholder="DD-MM-YYYY" class="form-control" name="dateAndTime" ng-model="cDate" readonly required></td>
		<td><input type="text" class="form-control" name="dateAndTime" value="{{clock | date:'hh:mm:ss a'}}" required disabled></td>
		<td>
			<select class="form-control" ng-model="selectedSchool">
				<option value="">-Select Class-</option>
                <option ng-repeat="scd in schoolData">{{scd}}</option>
			</select>
		</td>
		<td>
			<button type="button" class="btn btn-primary" ng-disabled="selectedSchool == ''" ng-click="getTeacherBySchool(selectedSchool);" style="width:100%;">Manage</button>

		</td>
	</tr>
</table>







<span ng-if="showAttTable" style="background:#fff;display: block;padding: 18px;border: 2px solid rgba(127, 127, 127, 0.33);">

	<div ng-show="teacherData == ''" style="text-align:center">
		<h2 style="color:#7387a8">Addendance is submitted</h2>
	</div>

<form ng-show="teacherData != ''" action="config/submitTeacherAttendance.php" method="POST">


<div style="width:100%;border: 1px solid #bfbfbf;padding:10px;margin-bottom:10px;text-align:center;background: linear-gradient(#fefefe,#f8f8f8);">
	<h3>Attendance of Teachers for {{selectedSchool}}</h3>
	{{currentDate}}<br/>
	{{clock | date:'hh:mm:ss a'}}<br/>
</div><!--Box hHeader-->

		<table class="table table-striped customTable" style="border: 1px solid #bfbfbf;">
			<tr style="background:#e9e9ea;">
				<th width="5%">Sr #</th>
				<th width="15%">Reg No.</th>
				<th width="15%">Teacher Image</th>
				<th width="15%">Full Name</th>
				<!--th width="5%">Time In</th>
				<th width="5%">Time Out</th-->
				<th width="50%">Status</th>
			</tr>
			<tr ng-repeat="teaData in teacherData">
				<td>{{$index+1}}</td>
				<td>{{teaData.empNo}}</td>
				<td>
                  <span ng-if="teaData.teaImage == ''">
                      <img src="img/user-icon.jpg" class="img-circle" style="width:30px;height:30px;border:1px solid #cecece">
                  </span>
                  <span ng-if="teaData.teaImage != ''">
                      <img src="uploads/{{teaData.teaImage}}" class="img-circle" style="width:30px;height:30px;border:1px solid #cecece">
                  </span>					
				</td>
				<td>{{teaData.tname}} {{teaData.tfname}}</td>
				<!--td><input type="time" name="timeIn[]" class="form-control" ng-disabled="ansType != 'Present'" required></td>
				<td><input type="time" name="timeOut[]" class="form-control" ng-disabled="ansType != 'Present'" required></td-->
				<td>

		                    <md-radio-group ng-model="ansType" flex="md-row" style="margin:0px;padding:0px"  layout="row">
		                      <span class="present"><md-radio-button value="Present" style="margin-top:0px;margin-bottom:0px">Present</md-radio-button></span>
		                      <span class="absent"><md-radio-button value="Absent" style="margin-top:0px;margin-bottom:0px">Absent</md-radio-button></span>
		                      <md-radio-button value="Exemption" class="md-primary" style="margin-top:0px;margin-bottom:0px">Exemption</md-radio-button>
		                      <span class="leave"><md-radio-button value="Leave" style="margin-top:0px;margin-bottom:0px">Leave</md-radio-button></span>
		                      <span class="leave"><md-radio-button value="Late" style="margin-top:0px;margin-bottom:0px">Late</md-radio-button></span>
		                    </md-radio-group>
		                    <input type="hidden" name="status[]" required value="{{ansType}}">

		                    <input type="hidden" name="teaRegNo[]" value="{{teaData.empNo}}">
		                    <input type="hidden" name="teaRefId[]" value="{{teaData.id}}">
							<input type="hidden" name="teaDate[]" value="{{currentDate}}">
							<input type="hidden" name="teaSchool[]" value="{{selectedSchool}}">
				</td>
			</tr>
		</table>
		<div style="width:100%;text-align:right">
			<input type="submit" name="stuAttSub" class="btn btn-primary" value="Submit">
		</div>
	
</form>

</span>


</div><!--End Container-->

