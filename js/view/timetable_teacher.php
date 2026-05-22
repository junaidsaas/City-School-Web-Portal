<!--Top Heading out of Row Class-->
<h1 style="margin-top:65px;color:#7387a8">Teacher Time Table</h1>
<hr/>
<!--/Top Heading out of Row Class-->


<div class="teacherFormPalat">
	<div class="row">
		<div class="col-md-3 col-sm-6 col-xs-12">
			<label>Select School</label>
			<select ng-model="school" class="form-control"  ng-mouseleave="getClassValue(school)">
				<option value="">-Select-</option>
				<option ng-repeat="sc in schoolData">{{sc}}</option>
			</select>
		</div><!--End col-md-3-->
		<div class="col-md-3 col-sm-6 col-xs-12">
			<label>Select Class</label>
			<select ng-model="class" class="form-control" ng-mouseleave="getSectionValue(class)">
				<option value="">-Select-</option>	
				<option value="all">All</option>
				<option ng-repeat="cl in classData">{{cl}}</option>
			</select>		
		</div><!--End col-md-3-->
		<div class="col-md-3 col-sm-6 col-xs-12">
			<label>Select Section</label>
			<select ng-model="section" class="form-control" ng-disabled="class == 'all'">
				<option value="">-Select-</option>
				<option value="all">All</option>
				<option ng-repeat="se in sectionData">{{se}}</option>
			</select>		
		</div><!--End col-md-3-->
		<div class="col-md-3 col-sm-6 col-xs-12">
			<label>.</label>
			<button class="btn btn-primary" style="width:100%" ng-click="getTeacherData(school,class,section);">Get Teachers Data</button>			
		</div><!--/end col-md-3-->
	</div><!--/End Row-->
</div><!--/End class teacherFormPalat-->


<div ng-show="showTeacherArea" class="teacherFormPalat">
	<form method="POST" action="config/submitTeacherTimeTable.php" enctype="multipart/form-data">
		<table class="table table-striped" style="font-size:12px">
			<tr style="background:#e9e9ea;">
				<th>Emp No.</th>
				<th>Teacher Image</th>
				<th>First Name</th>
				<th>View Uploaded File</th>
				<th>Upload / Update Time Table</th>
			</tr>
			<tr ng-repeat="teaData in teachersData">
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
				<td>
					<span ng-if="teaData.teaTimeTable">
						<a class="btn btn-sm btn-success" style="width:100%" href="uploads/teacher_timetable/{{teaData.teaTimeTable}}" target="_blank">View</a>
					</span>
				</td>
				<td>
					<input type="hidden" name="id[]" value="{{teaData.id}}">
					<input type="hidden" name="empNo[]" value="{{teaData.empNo}}">
					<input type="file" name="timeTable[]" class="form-control">
				</td>
			</tr>
		</table>
		<div style="text-align:right">
			<input type="submit" name="teacher_timeTable_Upload" class="btn btn-primary">
		</div>
	</form>
</div><!--/End class teacherFormPalat-->