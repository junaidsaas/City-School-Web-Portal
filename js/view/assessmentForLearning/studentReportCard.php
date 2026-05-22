<style type="text/css">
  .left_col {
    height:900px;
  }
  .toggle a i{
    color: #5a738e;
  }
  .glyphicon {
    color: yellow;
  }



/*-----------------------------------*/
.reportingTable::-webkit-scrollbar {
      width: 2px;
      height:7px;
  }

  .reportingTable::-webkit-scrollbar-track {
      -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3);
      border-radius: 10px;
      background:#D0D0D0;
  }

  .reportingTable::-webkit-scrollbar-thumb {
      border-radius: 10px;
       -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.5);
      background:#999;
  }
/*----------------------------------*/
  .colorGreen{
    color:#92d050;
  }
  .colorYellow{
    color:#d4d01a;
  }
  .colorOrange{
    color:#ffc000;
  }
  .colorBlue{
    color:#538ed5;
  }
  .colorBlueAvg{
    color: #b2a1c7;
  }


</style>

<br/><br/><br/>


<h1 style="color:#7387a8">Student Report Card</h1>
<hr/>

<div class="row teacherFormPalat">
  <div class="row">
    <div class="col-md-4 col-md-6 col-xs-12">
      <label><b>Class</b></label>
      <select class="form-control" ng-model="class" ng-change="getSection(class);">
        <option value="">-Select-</option>
        <option ng-repeat="cl in classList">{{cl}}</option>
      </select>
      <br/>
    </div><!--end col-md-4-->
    <div class="col-md-4 col-md-6 col-xs-12">
      <label><b>Section</b></label>
      <select class="form-control" ng-model="section" ng-change="getStudentRegNo(class,section);">
        <option value="">-Select-</option>
        <option ng-repeat="se in sectionList">{{se}}</option>
      </select>
      <br/>
    </div><!--end col-md-4-->
    <div class="col-md-4 col-md-6 col-xs-12">
      <label><b>Student Reg No</b></label>
      <select class="form-control" ng-model="stuRegNo" ng-change="getStudentInfo(stuRegNo);getStuReportCardData(examType,month,year);">
        <option value="">-Select-</option>
        <option ng-repeat="reg in stuGegNoList" value="{{$index}}">{{reg}}</option>
      </select>
      <br/>
    </div><!--end col-md-4-->


  	<div class="col-md-4 col-sm-6 col-xs-12">
  		<label>Test/Exam:</label>
  		<select class="form-control" ng-model="examType" ng-change="getStuReportCardData(examType,month,year);">
  			<option value="">-Select-</option>
  			<option ng-repeat="exm in testExamList">{{exm}}</option>
  		</select>
  	</div><!--End col-md-4-->
  	<div class="col-md-4 col-sm-6 col-xs-12">
  		<label>Month:</label>
  		<select class="form-control" ng-model="month" ng-change="getStuReportCardData(examType,month,year);">
  			<option value="">-Select-</option>
  			<option ng-repeat="month in months">{{month}}</option>
  		</select>
  	</div><!--End col-md-4-->
  	<div class="col-md-4 col-sm-6 col-xs-12">
  		<label>Year:</label>
  		<select class="form-control" ng-model="year" ng-change="getStuReportCardData(examType,month,year);">
  			<option value="">-Select-</option>
  			<option ng-repeat="year in years">{{year}}</option>
  		</select>
  	</div><!--End col-md-4-->



  </div><!--End row-->
</div><!--End div-->




<span ng-show="showReport">
  <!--Report Header-->
      <div style="border:1px solid #d6d6d6;background:#fff">
    <table border="0" width="100%">
      <tr>
        <td align="center">
          <h2>Student Report Card</h2>
          <p><b>{{examType}}, {{month}} {{year}}</b></p>
        </td>
      </tr>
    </table>
        <hr style="margin:0px;margin-bottom:5px"/>
        <center>
      <table border="1" width="90%" style="font-size:12px;margin:10px 0px;text-align:center;border:1px solid #d6d6d6">
        <tr>
          <td width="22.5%"><b>Student Name</b></td>
          <td width="22.5%"><b>Student Class</b></td>
          <td width="22.5%"><b>Section</b></td>
        </tr>
        <tr>
          <td>{{stuNameReport}}</td>
          <td>{{stuClassReport}}{{stuSectionReport}}</td>
          <td>{{stuSchoolReport}}</td>
        </tr>
      </table>
        </center>
      </div>
       <!--/Report Header-->

      <table border="1" class="table table-striped" style="font-size:12px;font-weight:bold;background:#fff;border:1px solid #d6d6d6">
        <tr style="background:#e9e9ea;">
          <td><b>Subjects</b></td>
          <td><b>Obtained Marks</b></td>
          <td><b>Max Marks</b></td>
          <td><b>Percentage</b></td>
          <td><b>Grade</b></td>
          <td><b>Comments</b></td>
        </tr>
        <tr ng-repeat="repData in reportData">
          <td ng-class="repData.grade == 'A+' ? 'colorGreen' : repData.grade == 'A' ? 'colorOrange' : repData.grade == 'B' ? 'colorYellow' : repData.grade == 'C' ? 'colorBlue' : 'colorBlueAvg'">
            {{repData.sub}}
          </td>
          <td ng-class="repData.grade == 'A+' ? 'colorGreen' : repData.grade == 'A' ? 'colorOrange' : repData.grade == 'B' ? 'colorYellow' : repData.grade == 'C' ? 'colorBlue' : 'colorBlueAvg'">
            {{repData.obtainMarks}}
        </td>
          <td ng-class="repData.grade == 'A+' ? 'colorGreen' : repData.grade == 'A' ? 'colorOrange' : repData.grade == 'B' ? 'colorYellow' : repData.grade == 'C' ? 'colorBlue' : 'colorBlueAvg'">
            {{repData.totalMarks}}
        </td>
          <td ng-class="repData.grade == 'A+' ? 'colorGreen' : repData.grade == 'A' ? 'colorOrange' : repData.grade == 'B' ? 'colorYellow' : repData.grade == 'C' ? 'colorBlue' : 'colorBlueAvg'">
            {{repData.precent}}%
      </td>
          <td ng-class="repData.grade == 'A+' ? 'colorGreen' : repData.grade == 'A' ? 'colorOrange' : repData.grade == 'B' ? 'colorYellow' : repData.grade == 'C' ? 'colorBlue' : 'colorBlueAvg'">
            {{repData.grade}}
        </td>
          <td ng-class="repData.grade == 'A+' ? 'colorGreen' : repData.grade == 'A' ? 'colorOrange' : repData.grade == 'B' ? 'colorYellow' : repData.grade == 'C' ? 'colorBlue' : 'colorBlueAvg'">
            {{repData.comment}}
        </td>
        </tr>
      </table>

      <md-button class="md-primary md-raised" ng-click="getLegend($event)">
      LEGEND
      </md-button>
</span>
