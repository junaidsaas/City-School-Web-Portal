<!--Top Heading out of Row Class-->
<h1 style="margin-top:65px;color:#7387a8">Student Marks</h1>
<hr/>
<!--/Top Heading out of Row Class-->

<div class="teacherFormPalat">
	<div class="row">
		<div class="col-md-2 col-ms-3 col-xs-6">
			<label>Class:</label>
			<select class="form-control" ng-model="sClass" ng-change="getSectionByIndex(sClass);getSubjectByIndex(sClass);">
				<option value="">-Select-</option>
				<option ng-repeat="class in classList" value="{{$index}}">{{class}}</option>
			</select>
		</div><!--col-ms-3-->
		<div class="col-md-2 col-ms-3 col-xs-6">
			<label>Section:</label>
			<select class="form-control" ng-model="sSection" ng-change="getTestList(sClass,sSubject,sSection,testExamType,month,year);">
				<option value="">-Select-</option>
				<option ng-repeat="section in sectionList">{{section}}</option>
			</select>
		</div><!--col-ms-3-->
		<div class="col-md-2 col-ms-3 col-xs-6">
			<label>Test/Exam Type:</label>
			<select class="form-control" ng-model="testExamType" ng-change="getTestList(sClass,sSubject,sSection,testExamType,month,year);">
				<option value="">-Select-</option>
				<option ng-repeat="ext in testExamList">{{ext}}</option>
			</select>
		</div><!--col-ms-2-->
		<div class="col-md-2 col-ms-3 col-xs-6">
			<label>Month:</label>
			<select class="form-control" ng-model="month" ng-change="getTestList(sClass,sSubject,sSection,testExamType,month,year);">
				<option value="">-Select-</option>
				<option ng-repeat="month in months">{{month}}</option>
			</select>
		</div><!--col-ms-2-->
		<div class="col-md-2 col-ms-3 col-xs-6">
			<label>Year:</label>
			<select class="form-control" ng-model="year" ng-change="getTestList(sClass,sSubject,sSection,testExamType,month,year,testName);">
				<option value="">-Select-</option>
				<option ng-repeat="year in years">{{year}}</option>
			</select>
		</div><!--col-ms-2-->
		<div class="col-md-2 col-ms-3 col-xs-6">
			<label>Test:</label>
			<select class="form-control" ng-model="testName" ng-change="getStudentList(testName,sClass);">
				<option value="">-Select-</option>
				<option ng-repeat="test in testList" value="{{$index}}">{{test.title}}</option>
			</select>
		</div><!--col-ms-3-->
	</div><!--Row-->

	<input type="hidden" class="form-control" ng-model="sSubject" readonly>






	<span ng-show="list.length > 0">
		<hr/>
			<div class="row">
				<div class="col-md-6 col-sm-12 col-xs-12">
					<h4>Test/Exam : {{testNameShow}} | Subject : {{sSubject}}</h4>
				</div><!--end col-md-6-->
				<div class="col-md-6 col-sm-12 col-xs-12" style="text-align:right">
					<button class="btn btn-primary" ng-click="submitAllMarks(testName,sClass);">Submit All</button>
				</div><!--end col-md-6-->
			</div><!--End row-->

		<hr/>
		<table class="table table-striped" style="font-size:12px">
			<tr>
				<th width="5%">Sr</th>
				<th width="8%">Reg No</th>
				<th width="35%">Name</th>
				<th width="7%">Gender</th>
				<th width="25%">Email</th>
				<th width="15%">Obtained Marks</th>
				<th width="5%">Action</th>
			</tr>
			<tr ng-repeat="data in list | filter:{ section: sSection }">
				<td colspan="7">
					<form ng-submit="addStudentMarks(data.obtainedMarks,data.id,data.regNo,testName,sClass);">
					<table border='0' width="100%" style="font-size:12px">
						<tr>
							<td width="5%">{{$index+1}}</td>
							<td width="8%">{{data.regNo}}</td>
							<td width="35%">{{data.name}} {{data.fname}}</td>
							<td width="7%">&nbsp;&nbsp;&nbsp;&nbsp;{{data.gender}}</td>
							<td width="25%">{{data.emails.split('=>')[0]}}</td>
							<td width="15%">
								&nbsp;&nbsp;&nbsp;&nbsp;
								<input type="number" ng-show="data.btnStatus != 'dbExists'" ng-model="data.obtainedMarks" class="" style="width:50px" max="{{totalMarks}}" min="0" required>
								<span ng-show="data.btnStatus == 'dbExists'">{{data.obtainedMarks}}</span>
								 / {{totalMarks}}
							</td>
							<td width="5%">
								<button type="submit" ng-show="!data.btnStatus" class="btn btn-primary btn-xs">Add</button>
								<button type="button" ng-show="data.btnStatus == 'dbExists'" ng-click="data.btnStatus = 'update'" class="btn btn-success btn-xs">Edit</button>
								<button type="submit" ng-show="data.btnStatus == 'update'" class="btn btn-info btn-xs">Update</button>
							</td>
						</tr>
					</table>
					</form>
				</td>
			</tr>
		</table>
	</span>
	<span ng-show="!(list.length > 0)">
		<hr/>
		<div style="text-align:center;font-size:16px"><b>No Record Found</b></div>
	</span>
	<div ng-show="list.length > 0" style="text-align:right">
		<hr/>
		<button class="btn btn-primary" ng-click="submitAllMarks(testName,sClass);">Submit All</button>
	</div><!--end col-md-6-->
</div>
