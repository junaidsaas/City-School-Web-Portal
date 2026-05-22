<!--Top Heading out of Row Class-->
<h1 style="margin-top:65px;color:#7387a8">Student / Class Time Table</h1>
<hr/>
<!--/Top Heading out of Row Class-->


<div class="teacherFormPalat">
	<div class="row">
		<div class="col-md-4 col-sm-6 col-xs-12">
			<label>Select School</label>
			<select ng-model="school" class="form-control"  ng-mouseleave="getClassValue(school)">
				<option value="">-Select-</option>
				<option ng-repeat="sc in schoolData">{{sc}}</option>
			</select>
		</div><!--End col-md-3-->
		<div class="col-md-4 col-sm-6 col-xs-12">
			<label>Select Class</label>
			<select ng-model="class" class="form-control">
				<option value="">-Select-</option>	
				<option ng-repeat="cl in classData">{{cl}}</option>
			</select>		
		</div><!--End col-md-3-->
		<div class="col-md-4 col-sm-6 col-xs-12">
			<label>.</label>
			<button class="btn btn-primary" style="width:100%" ng-click="getSectionValue(school,class)">Get Section Data</button>			
		</div><!--/end col-md-3-->
	</div><!--/End Row-->
</div><!--/End class teacherFormPalat-->


<div ng-show="showClassArea" class="teacherFormPalat">
	<form method="POST" action="config/submitClassTimeTable.php" enctype="multipart/form-data">
		<table class="table table-striped" style="font-size:12px">
			<tr style="background:#e9e9ea;">
				<th>Sr #</th>
				<th>School</th>
				<th>Class</th>
				<th>Section</th>
				<th>View Uploaded File</th>
				<th>Upload / Update Time Table</th>
			</tr>
			<tr ng-repeat="secData in sectionData track by $index">
				<td>{{$index+1}}</td>
				<td>{{schoolUpdated}}</td>
				<td>{{classUpdated}}</td>
				<td>{{secData}}</td>
				<td>

					<span ng-init="getViewTable($index,classUpdated,secData)"></span>
					{{classUpdated}} - {{secData}}

					<span ng-show="timeTableClass[$index].stuTimeTable">
						<a class="btn btn-sm btn-success" style="width:100%" href="uploads/class_timetable/{{timeTableClass[$index].stuTimeTable}}" target="_blank">View</a>
					</span>
				</td>
				<td>
					<input type="hidden" name="school[]" value="{{schoolUpdated}}"/>
					<input type="hidden" name="classVal[]" value="{{classUpdated}}"/>
					<input type="hidden" name="sectionVal[]" value="{{secData}}"/>
					<input type="file" name="timeTable[]" class="form-control"/>
				</td>
			</tr>
		</table>
		<div style="text-align:right">
			<input type="submit" name="class_timeTable_Upload" class="btn btn-primary">
		</div>
	</form>
</div><!--/End class teacherFormPalat-->