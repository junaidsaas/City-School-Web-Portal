 <?php error_reporting(E_ERROR | E_PARSE); session_start();
    if($_SESSION['hl_stu_seccess'] == "success"){
      echo "<span ng-init='getSuccessMsg();'></span>";
      $_SESSION['hl_stu_seccess'] = "none";
    }
 ?>

<!--Top Heading out of Row Class-->
<h1 style="margin-top:65px;color:#7387a8">Home Learning</h1>
<hr/>
<!--/Top Heading out of Row Class-->

<div class="teacherFormPalat">

<form name="userForm" method="POST" action="config/homeLearningResource.php" enctype="multipart/form-data">

<div class="row">
	
	<div class="col-md-3 col-sm-6 col-xs-12">
		<label>School:</label>
		<select class="form-control" name="school" ng-model="school" ng-mouseleave="getClassValue(school)" ng-blur="getClassValue(school)" required>
			<option value="">-Select-</option>
			<option ng-repeat="sc in schoolData">{{sc}}</option>
		</select>
	</div><!--End col-md-3-->
	
	<div class="col-md-3 col-sm-6 col-xs-12">
		<label>Class:</label>
		<select class="form-control" name="class" ng-model="classVal" ng-mouseleave="getSubject(classVal)" ng-blur="getSubject(classVal)" required>
			<option value="">-Select-</option>
			<option ng-repeat="class in classData">{{class}}</option>
		</select>		
	</div><!--End col-md-3-->
	
	<div class="col-md-3 col-sm-6 col-xs-12">
		<label>Month:</label>
		<input type="text" name="month" class="form-control" id="selectMonth" ng-blur="getWeekArray();" readonly>
	</div><!--End col-md-3-->
	
	<div class="col-md-3 col-sm-6 col-xs-12">
		<label>Week:</label>
		<select class="form-control" name="week" required>
			<option value="">-Select-</option>
			<option ng-repeat="wk in weekArray">{{wk}}</option>
		</select>		
	</div><!--End col-md-3-->
</div><!--End Row-->

<br/> 

<div class="row">
	<div class="col-md-6 col-sm-12 col-xs-12">
		
		<label>Topic & Details:</label>
		<textarea class="form-control" style="width:100%;height:20%" name="topic" placeholder="type your topic here" required></textarea>
		
		<br/>
		
		<label>Subject:</label>
		<select class="form-control" name="subject" required>
			<option value="">-Select-</option>
			<option ng-repeat="sb in subject">{{sb}}</option>
		</select>

		<hr style="margin-bottom:8px"/>
				<!--Total Marks for HW-->
				<div class="row">
					<div class="col-md-3 col-sm-3 col-xs-12"><md-checkbox ng-model="marks">HW Marks</md-checkbox></div>
					<div class="col-md-9 col-sm-9 col-xs-12"><input type="number" placeholder="Enter total marks here" class="form-control" name="totalMarks" ng-show="marks"></div>
				</div>
				<!--Total Marks for HW-->

	</div><!--End Col-md-6-->
	<div class="col-md-6 col-sm-12 col-xs-12">
		
		<label>Questions:</label>
		<textarea class="form-control" name="details" style="width:100%;height:20%" placeholder="type your questions here" required></textarea>
		
		<br/>
		
		<label>Resource:</label>
		<input name="resource" type="file" class="form-control">
		
		<br/>
		<input type="hidden" name="submit" value="true"/>
		<table class="table">
			<tr>
			<td width="50%">
					
			</td>
			<td width="50%">
					<input type="submit" name="submit" value="Save" class="btn btn-primary" style="width:100%">
					<!-- <input type="submit" name="submitActive" value="Save and Active" class="btn btn-primary" style="width:100%"> -->
				</td>
			</tr>
		</table>
	</div><!--End Col-md-6-->
</div><!--End Row-->
</form>


</div><!--End class teacherFormPalat-->