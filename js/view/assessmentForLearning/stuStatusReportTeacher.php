	<style>
		.masterin{color:#92d050;}
		.developing{color:#c9dc1d;}
		.emerging{color:#538dd5;}
		.securing{color:#ffc000;}
	</style>

<!--Top Heading out of Row Class-->
<h1 style="margin-top:65px;color:#7387a8">Student Status Report</h1>
<hr/>
<!--/Top Heading out of Row Class-->

<div class="teacherFormPalat">
	<div class="row">
		<div class="col-md-4 col-sm-4 col-xs-6">
			<label>Date:</label>
			<div class="input-group date">
			    <input type="text" id="single_cal6SST" class="form-control" ng-model="statusDate" ng-change="getStudentList(sClass,sSection)" readonly/>
			    <div class="input-group-addon">
			        <span class="glyphicon glyphicon-th"></span>
			    </div>
			</div>
		</div><!--col-ms-4-->
		<div class="col-md-4 col-sm-4 col-xs-6">
			<label>Class:</label>
			<select class="form-control" ng-model="sClass" ng-change="getSectionByIndex(sClass);getSubjectByIndex(sClass);getStudentList(sClass,sSection)">
				<option value="">-Select-</option>
				<option ng-repeat="class in classList" value="{{$index}}">{{class}}</option>
			</select>
		</div><!--col-ms-4-->
		<div class="col-md-4 col-sm-4 col-xs-6">
			<label>Section:</label>
			<select class="form-control" ng-model="sSection" ng-change="getStudentList(sClass,sSection)">
				<option value="">-Select-</option>
				<option ng-repeat="section in sectionList">{{section}}</option>
			</select>
		</div><!--col-ms-4-->
	</div><!--Row-->

	<div ng-show="list.length > 0" style="width:100%;overflow:auto">
		<table class="table table-striped" border='1' style="font-size:12px">
			<tr style="background:#000;color:#fff">
				<th>S. No.</th>
				<th>Student Reg. No.</th>
				<th>Student Name</th>
				<th ng-repeat="subject in subjectList">{{subject}}</th>
			</tr>
			<tr ng-repeat="stuData in list">
				<td>{{$index+1}}</td>
				<td>{{stuData.stu_RegNo}}</td>
				<td>{{stuData.studentName}}</td>
				<td ng-repeat="subject in subjectList">
					<center>
						<b>
						<span ng-show="stuData.subject == subject">
							<div ng-class="
								stuData.status == 'Mastering' ? 'masterin':
								stuData.status == 'Developing' ? 'developing':
								stuData.status == 'Emerging' ? 'emerging':
								stuData.status == 'Securing' ? 'securing': ''
								">{{stuData.status}}</div>
						</span>
						<span ng-show="stuData.subject != subject">
						-
						</span>
						</b>
					</center>
				</td>
			</tr>
		</table>
	</div>

	<span ng-show="!(list.length > 0)">
		<hr/>
		<div style="text-align:center;font-size:16px"><b>No Record Found</b></div>
	</span>
	<div ng-show="list.length > 0" style="text-align:right">
	<md-button class="md-primary md-raised" ng-click="getLegend($event)">
      LEGEND
      </md-button>
	</div><!--end col-md-6-->
</div>
