 <?php error_reporting(E_ERROR | E_PARSE); session_start();
    if($_SESSION['hlu_stu_seccess'] == "success"){
      echo "<span ng-init='getSuccessMsg();'></span>";
      $_SESSION['hlu_stu_seccess'] = "none";
    }
 ?>
<!--Top Heading out of Row Class-->
<h1 style="margin-top:65px;color:#7387a8">Home Learning Details</h1>
<hr/>
<!--/Top Heading out of Row Class-->


<div class="teacherFormPalat">

	<form name="userForm" method="POST" action="config/homeLearningResourceUdate.php" enctype="multipart/form-data">
	<table class="table table-striped" style="font-size:12px">
		<tr style="background:#e9e9ea;">
			<th width="3%">Sr.</th>
			<th width="10%">Class</th>
			<th width="12%">Month</th>
			<th width="12%">Week</th>
			<th width="13%">Subject</th>
			<th width="12%">Topic</th>
			<th width="12%">Details</th>
			<th width="9%">Resource</th>
			<th width="8%">Total Marks</th>
			<th width="5%">Status</th>
			<th width="4%">Action</th>
		</tr>
		<tr ng-repeat="data in homeLearningArr">
			
			<td>{{$index+1}}</td>
			
			<td>
				<span ng-if="!editFields[$index]">{{data.class}}</span>
				<select name="class" class="form-control" ng-if="editFields[$index]" ng-model="data.class" ng-mouseleave="getSubject(data.class)" ng-blur="getSubject(data.class)" required>
					<option ng-repeat="class in classData">{{class}}</option>
				</select>				
			</td>
			
			<td>
				<span ng-if="!editFields[$index]">{{data.month}}</span>
				<select name="month" ng-if="editFields[$index]" ng-model="month" class="form-control" ng-mouseleave="getWeekArray(year,month)" ng-blur="getWeekArray(year,month)">
					<option ng-repeat="mon in monthArray">{{mon}}</option>
				</select>
				<select  name="year" ng-if="editFields[$index]" ng-model="year" class="form-control" ng-mouseleave="getWeekArray(year,month)" ng-blur="getWeekArray(year,month)">
					<?php
						$currentYear = date('Y');
						for ($i=0; $i <= 10; $i++) { 
							echo "<option>".($currentYear+$i)."</option>";
							$currentYea = ($currentYea+$i);
						}
					?>
				</select>
			</td>
			<td>
				<span ng-if="!editFields[$index]">{{data.week}}</span>
				<select  name="week" class="form-control" ng-if="editFields[$index]" ng-model="week" required>
					<option ng-repeat="week in weekArray">{{week}}</option>
				</select>
			</td>
			<td>
				<span ng-if="!editFields[$index]">{{data.subject}}</span>
				<select name="subject" class="form-control" ng-if="editFields[$index]" ng-model="subject" required>
					<option ng-repeat="sub in subjectsArr">{{sub}}</option>
				</select>
			</td>
			<td>
				<span ng-if="!editFields[$index]">{{data.topic}}</span>
				<textarea name="topic" ng-if="editFields[$index]" class="form-control" ng-model="topic" required></textarea>
			</td>
			<td>
				<span ng-if="!editFields[$index]">{{data.details}}</span>
				<textarea name="details" ng-if="editFields[$index]" class="form-control" ng-model="details" required></textarea>
			</td>
			<td align="center">
				<a ng-if="!editFields[$index]" href="uploads/homeLearning/{{data.file}}" download="{{data.file}}">Click To Download</a>
				<input type="file" ng-if="editFields[$index]" name="resource" class="form-control">
				<a ng-if="editFields[$index]" href="uploads/homeLearning/{{data.file}}" target="_blank">View Resource</a>
			</td>
			<td>
				<span ng-if="!editFields[$index]">{{data.totalMarks}}</span>
				<input type="number" name="totalMarks" ng-if="editFields[$index]" class="form-control" ng-model="totalMarks"></textarea>				
			</td>
			<td>
				<span ng-if="data.status == 'Active'">
					<a href="" class="btn btn-success btn-xs" ng-click="change_status(data.id,'Deactive');">{{data.status}}</a>
				</span>
				<span ng-if="data.status == 'Deactive'">
					<a href="" class="btn btn-danger btn-xs" ng-click="change_status(data.id,'Active');">{{data.status}}</a>
				</span>
			</td>
			<td>


				<!--When it's true hide actions button-->
				<span ng-if="editFields.indexOf(true) == -1">
	                <div class="btn-group">
	                <button type="button" class="btn btn-default btn-xs dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
	                     <ul class="dropdown-menu dropdown-default pull-right" role="menu">
		                  <li><a href="" ng-click="editShowFields($index);">Edit</a></li><li>
	                      <li><a href="" ng-click="deleteHomeLearningResource($event,data.id)">Delete</a></li>
	                    </ul>
	                </div>
                </span>
                <!--/When it's true hide actions button-->

                <!--When it's true show hide Element button-->
               	<button type="button" ng-if="editFields[$index]" ng-click="editHideField($index)" class="btn btn-danger btn-xs" style="width:100%">Cancel</button>
               	<input type="hidden" ng-if="editFields[$index]" name="id" value="{{data.id}}">
               	<input type="submit" name="submit" ng-if="editFields[$index]" class="btn btn-primary btn-xs" style="width:100%" value="Save">
                <!--When it's true show hide Element button-->


			</td>
		</tr>
	</table>
	</form>
</div><!--End teacherFormPalat-->