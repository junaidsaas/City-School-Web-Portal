<!--Top Heading out of Row Class-->
<h1 style="margin-top:65px;color:#7387a8">Home Learning</h1>
<hr/>
<!--/Top Heading out of Row Class-->


<div class="teacherFormPalat">

	<div class="row">
		<div class="col-md-3 col-sm-6 col-xs-12">
			<label>Search by Class:</label>
			<input type="text" ng-model="classSearch.class" class="form-control" placeholder="e.g. Nursery, 6, 7">
		</div><!--End Col-md-3-->
		<div class="col-md-3 col-sm-6 col-xs-12">
			<label>Search by Month:</label>
			<input type="text" ng-model="classSearch.month" class="form-control" placeholder="e.g. August, 2017">
		</div><!--End Col-md-3-->
		<div class="col-md-3 col-sm-6 col-xs-12">
			<label>Search by Subject:</label>
			<input type="text" ng-model="classSearch.subject" class="form-control" placeholder="e.g. General Science, Arts">
		</div><!--End Col-md-3-->
		<div class="col-md-3 col-sm-6 col-xs-12">
			<label>Search by week:</label>
			<input type="text" ng-model="classSearch.week" class="form-control" placeholder="e.g. week 1, week 2">
		</div><!--End Col-md-3-->
	</div><!--end Row-->


	<hr/>

	<table class="table table-striped" style="font-size:12px">
		<tr style="background:#e9e9ea;">
			<th width="5%">Sr.</th>
			<th width="10%">Class</th>
			<th width="10%">Month</th>
			<th width="10%">Week</th>
			<th width="10%">Subject</th>
			<th width="15%">Topic</th>
			<th width="15%">Details</th>
			<th width="5%">Resource</th>
			<th width="10%">Status</th>
			<th width="10%">Marked</th>
		</tr>
		<tr ng-repeat="data in homeLearningArr | filter : classSearch">
			<td>{{$index+1}}</td>
			<td>{{data.class}}</td>
			<td>{{data.month}}</td>
			<td>{{data.week}}</td>
			<td>{{data.subject}}</td>
			<td>{{data.topic}}</td>
			<td>{{data.details}}</td>
			<td align="center"><a href="uploads/homeLearning/{{data.file}}" download="{{data.file}}">Click To Download</a> </td>
			<td>
				<span ng-show="data.statusMarked == undefined">Not Submitted</span>
				<span ng-hide="data.statusMarked == undefined">{{data.statusMarked}}</span>
			</td>
			<td>
				<span ng-show="data.marks == 'null' || data.marks == 'undefined' || data.marks == undefined">
					-
				</span>
				<span ng-hide="data.marks == 'null' || data.marks == 'undefined' || data.marks == undefined">
					{{data.marks}}/100
				</span>
			</td>
		</tr>
	</table>
</div><!--End teacherFormPalat-->

	