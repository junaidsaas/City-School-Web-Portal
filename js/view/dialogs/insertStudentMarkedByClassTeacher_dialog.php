<link href="styles/dialog.css" rel="stylesheet" >
<style type="text/css">
	#confirmDialog{
		width:800px;
		height:500px;
		padding:20px;
	}
	#confirmDialog label{
		text-align:left;
		border:0px solid red;
		display:block;
	}
</style>

	<?php $month = $_GET['month']; $week = $_GET['week']; $subject = $_GET['subject'];?>
	<span ng-init="getStudentDatawithMarked('<?php echo $month; ?>','<?php echo $week; ?>','<?php echo $subject; ?>')"></span>

	<md-toolbar>
      <div class="md-toolbar-tools" style="background:#504F4F">
        <h2>Mark HW Records</h2>
        <span flex></span>
        <md-button class="md-icon-button" ng-click="cancel()" aria-label="Settings">
         <span class="glyphicon glyphicon-remove-sign"></span>
        </md-button>
      </div>
    </md-toolbar>

<div id="confirmDialog">
	
<div class="row">
	<div class="col-md-4">
		<label>Search by RegNo:</label>
		<input type="text" ng-model="search.regNo" class="form-control">
	</div><!--End col-md-3-->
	<div class="col-md-4">
			<label>Search by Class:</label>
			<select class="form-control" ng-model="search.class" ng-change="getSection(search.class)">
				<option value="">All</option>
				<option ng-repeat="cl in classList">{{cl}}</option>
			</select>
	</div><!--End col-md-3-->
	<div class="col-md-4">
			<label>Search by Section:</label>
			<select class="form-control" ng-model="search.section">
				<option value="">All</option>
				<option ng-repeat="sec in sectionList">{{sec}}</option>
			</select>
	</div><!--End col-md-3-->
</div><!--End Row-->
<hr/>



<table border="0" class="table" style="font-size:11px">
	<tr style="background:#e9e9ea;">
		<td width="4%">Sr.</td>
		<td width="7%">Reg N.</td>
		<td width="8%">Image</td>
		<td width="18%">First Name</td>
		<td width="18%">Last Name</td>
		<td width="4%">Class</td>
		<td width="24%">Status</td>
		<td width="15%">Marks</td>
		<td width="7%">Action</td>
	</tr>
	<tr ng-repeat="stuData in studentArr | filter: search">
		<td>{{$index+1}}</td>
		<td>{{stuData.regNo}}</td>
		<td>
                      <span ng-if="stuData.stuImage == ''">
                          <img src="img/user-icon.jpg" class="img-circle" style="width:40px;height:40px;border:1px solid #cecece">
                      </span>
                      <span ng-if="stuData.stuImage != ''">
                          <img src="uploads/{{stuData.stuImage}}" class="img-circle" style="width:40px;height:40px;border:1px solid #cecece">
                      </span>
		</td>
		<td>{{stuData.name}}</td>
		<td>{{stuData.fname}}</td>
		<td>{{stuData.class}}{{stuData.section}}</td>
		<td>
					<select class="form-control" ng-change="showSavedButton(stuData.id)" ng-model="stuData.status" >
						<option>Not Submitted</option>
						<option>Submitted</option>
						<option>Checked</option>
					</select>
		</td>
		<td>
					<input ng-show="stuData.status == 'Checked'" ng-model="stuData.marks" value="{{stuData.marks}}" ng-change="showSavedButton(stuData.id)" type="number" class="form-control">
		</td>
		<td>		

					<button ng-show="(!stuData.valueAvail && showSavedBtnDisabled[stuData.id] == false) || showSavedBtnDisabled[stuData.id] == false" ng-click="postStatus(stuData.id,stuData.id,stuData.regNo,stuData.status,stuData.marks,'<?php echo $month; ?>','<?php echo $week; ?>','<?php echo $subject; ?>');" type="button" class="btn btn-primary btn-xs">Save</button>
					<button ng-show="(stuData.valueAvail && showSavedBtnDisabled[stuData.id] != false) || showSavedBtnDisabled[stuData.id]" class="btn btn-success btn-xs" disabled>Saved</button>


 					<!-- <button ng-if="showSavedBtnDisabled[stuData.id] == false" ng-click="postStatus(stuData.id,stuData.id,stuData.regNo,stuData.status,stuData.marks,'<?php echo $month; ?>','<?php echo $week; ?>','<?php echo $subject; ?>');" type="button" class="btn btn-primary btn-xs">Save 2</button> -->
					<!-- <button ng-if="!stuData.valueAvail && showSavedBtnDisabledLast[stuData.id]" class="btn btn-success btn-xs" disabled>Saved 2</button> -->

		</td>
	</tr>
</table>

</div> 