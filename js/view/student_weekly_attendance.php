<link rel="stylesheet" type="text/css" href="styles/attendance.css">
<style type="text/css">
	.status{
		margin:-8px;
		padding:5px 10px;
	}
</style>

              <!--Top Heading out of Row Class-->
              <h3 style="margin-top:65px;">Student Weekly Attendance</h3>
              <hr/>
              <!--/Top Heading out of Row Class-->

<div class="teacherFormPalat">

		<div class="row">
			<div class="col-md-9 col-sm-9 col-xs-12">

				<!--========  Select Student Area  ========-->
				<br/>
					<div class="row">
						<div class="col-md-4 col-sm-4 col-xs-12">
							<label>Select School</label>
							<select ng-model="school" class="form-control"  ng-mouseleave="getClassValue(school)">
								<option value="">-Select-</option>
								<option ng-repeat="sc in schoolData">{{sc}}</option>
							</select>
						</div><!--End col-md-4-->
						<div class="col-md-4 col-sm-4 col-xs-12">
							<label>Select Class</label>
							<select ng-model="class" class="form-control" ng-mouseleave="getSectionValue(class)">
								<option value="">-Select-</option>	
								<option ng-repeat="cl in classData">{{cl}}</option>
							</select>		
						</div><!--End col-md-4-->
						<div class="col-md-4 col-sm-4 col-xs-12">
							<label>Select Section</label>
							<select ng-model="section" class="form-control">
								<option value="">-Select-</option>
								<option value="all">All</option>
								<option ng-repeat="se in sectionData">{{se}}</option>
							</select>		
						</div><!--End col-md-4-->
					</div><!--End Row-->
					<br/><br/>
					<div class="row">
						<div class="col-md-4 col-sm-4 col-xs-12">
							<label>Start Date</label>
							<input type="text" id="startDate" ng-model="d" class="form-control" readonly/>{{d}}
						</div><!--End col-md-6-->
						<div class="col-md-4 col-sm-4 col-xs-12">
							<label>End Date</label>
							<input type="text" id="endDate"  class="form-control" readonly/>
						</div><!--End col-md-6-->
						<div class="col-md-4 col-sm-4 col-xs-12">
						<label>.</label>
							<button class="btn btn-primary" style="width:100%" ng-disabled="!school || !class || !section || d" ng-click="getStuData(class,section);">Generate Report</button>
						</div><!--End col-md-6-->
					</div><!--End Row-->
				<!--========  /End Select Student Area ========-->
				
			</div><!--End Col-md-8-->
			<div class="col-md-3 col-sm-3 col-xs-12">
				<!--=========  Select week Area  ========-->	
				<label>Select Week</label>
				<div class="week-picker" style="font-size:10px"></div>
				<!--=========  /End Select week Area ==========-->
			</div><!--End Col-md-4-->
		</div><!--End Class Row-->

</div><!--Ed Class teacherFormPalat-->


<div ng-show="showAtt" class="teacherFormPalat">

<div style="text-align:center">
	<h2>Class Weekly Attendance</h2>
	<h5>{{monthFull[(sdAr.substr(3,2) | number)]}} {{sdAr.substr(6,4)}}</h5>
	<h4>Class {{class}}{{section}}</h4>
</div>
	

<table border="0" class="table table-striped" style="font-size:12px">
	<tr style="background:#e9e9ea;">
		<th colspan="2"><center><i style="font-size:14px">Dates</i></center></th>
		<th>{{startingAttDate1 | date:'dd-MM-yyyy'}}</th>
		<th>{{startingAttDate2 | date:'dd-MM-yyyy'}}</th>
		<th>{{startingAttDate3 | date:'dd-MM-yyyy'}}</th>
		<th>{{startingAttDate4 | date:'dd-MM-yyyy'}}</th>
		<th>{{startingAttDate5 | date:'dd-MM-yyyy'}}</th>
		<th></th>
	</tr>
	<tr style="background:#e9e9ea;">
		<th>Reg#</th>
		<th>Student Name</th>
		<th>Monday</th>
		<th>Tuesday</th>
		<th>Wednesday</th>
		<th>Thursday</th>
		<th>Friday</th>
		<th>Saturday / Sunday</th>
	</tr>	
	<tr ng-repeat="std in stuData">
		<td>{{std.regNo}}</td>
		<td>{{std.name}}</td>
		<td>
			<span ng-repeat="stuAd in stuAttData">
				<span ng-if="std.regNo == stuAd.stuRegNo">
					<span ng-if="stuAd.attDate == (startingAttDate1 | date:'dd-MM-yyyy')">
						<span ng-if="stuAd.status == 'Present'" class="present status">{{stuAd.status}}</span>
						<span ng-if="stuAd.status == 'Absent'" class="absent status">{{stuAd.status}}</span>
						<span ng-if="stuAd.status == 'Exemption'" class="exemption status">{{stuAd.status}}</span>
						<span ng-if="stuAd.status == 'Leave'" class="leave status">{{stuAd.status}}</span>
					</span>
				</span>
			</span>
		</td>
		<td>
			<span ng-repeat="stuAd in stuAttData">
				<span ng-if="std.regNo == stuAd.stuRegNo">
					<span ng-if="stuAd.attDate == (startingAttDate2 | date:'dd-MM-yyyy')">
						<span ng-if="stuAd.status == 'Present'" class="present status">{{stuAd.status}}</span>
						<span ng-if="stuAd.status == 'Absent'" class="absent status">{{stuAd.status}}</span>
						<span ng-if="stuAd.status == 'Exemption'" class="exemption status">{{stuAd.status}}</span>
						<span ng-if="stuAd.status == 'Leave'" class="leave status">{{stuAd.status}}</span>
					</span>
				</span>
			</span>
		</td>
		<td>
			<span ng-repeat="stuAd in stuAttData">
				<span ng-if="std.regNo == stuAd.stuRegNo">
					<span ng-if="stuAd.attDate == (startingAttDate3 | date:'dd-MM-yyyy')">
						<span ng-if="stuAd.status == 'Present'" class="present status">{{stuAd.status}}</span>
						<span ng-if="stuAd.status == 'Absent'" class="absent status">{{stuAd.status}}</span>
						<span ng-if="stuAd.status == 'Exemption'" class="exemption status">{{stuAd.status}}</span>
						<span ng-if="stuAd.status == 'Leave'" class="leave status">{{stuAd.status}}</span>
					</span>
				</span>
			</span>
		</td>
		<td>
			<span ng-repeat="stuAd in stuAttData">
				<span ng-if="std.regNo == stuAd.stuRegNo">
					<span ng-if="stuAd.attDate == (startingAttDate4 | date:'dd-MM-yyyy')">
						<span ng-if="stuAd.status == 'Present'" class="present status">{{stuAd.status}}</span>
						<span ng-if="stuAd.status == 'Absent'" class="absent status">{{stuAd.status}}</span>
						<span ng-if="stuAd.status == 'Exemption'" class="exemption status">{{stuAd.status}}</span>
						<span ng-if="stuAd.status == 'Leave'" class="leave status">{{stuAd.status}}</span>
					</span>
				</span>
			</span>
		</td>
		<td>
			<span ng-repeat="stuAd in stuAttData">
				<span ng-if="std.regNo == stuAd.stuRegNo">
					<span ng-if="stuAd.attDate == (startingAttDate5 | date:'dd-MM-yyyy')">
						<span ng-if="stuAd.status == 'Present'" class="present status">{{stuAd.status}}</span>
						<span ng-if="stuAd.status == 'Absent'" class="absent status">{{stuAd.status}}</span>
						<span ng-if="stuAd.status == 'Exemption'" class="exemption status">{{stuAd.status}}</span>
						<span ng-if="stuAd.status == 'Leave'" class="leave status">{{stuAd.status}}</span>
					</span>
				</span>
			</span>
		</td>
		<td class="colorWorkingDays"></td>
	</tr>
</table>

                        <md-button class="md-primary md-raised" ng-click="getLegend($event)">
                        LEGEND
                        </md-button>
</div><!--End class teacherFormPalat-->

