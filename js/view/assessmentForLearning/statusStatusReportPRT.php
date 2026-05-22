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

<div class="row teacherFormPalat">
  <div class="col-md-4 col-sm-4 col-xs-12">
    <label>Select Student:</label>
    <select class="form-control" ng-model="stuName" >
      <option value="">-Select-</option>
      <option ng-repeat="stu in list" value="{{$index}}">{{stu.name}}</option>
    </select>
    <br/>
  </div><!--End col-md-4-->
    <div class="col-md-4 col-sm-4 col-xs-12">
      <label>Date:</label>
      <div class="input-group date">
          <input type="text" id="single_cal6PRT" class="form-control" ng-model="statusDate" ng-change="getStudentList(sClass,sSection)" readonly/>
          <div class="input-group-addon">
              <span class="glyphicon glyphicon-th"></span>
          </div>
      </div>
    </div><!--col-ms-4-->
	<div class="col-md-3 col-sm-6 col-xs-12">
    <label>.</label>
    <br/>
    <button class="btn btn-primary" ng-click="getStuStatusReport(stuName)">Get Status</button>
	</div><!--End col-md-3-->
	
</div><!--End row-->
	


<span ng-show="statusReport.length > 0">

<div class="row teacherFormPalat">
  <center>
    <table border="1" class="table" style="font-size:12px;width:50%">
      <tr style="background:#000;color:#fff">
        <td>Student Name</td>
        <td>Class</td>
        <td>Date</td>
      </tr>
      <tr>
        <td>{{stuNameReport}}</td>
        <td>{{stuClassReport}}{{stuSectionReport}}</td>
        <td>{{statusDate}}</td>
      </tr>
    </table>
  </center>
  


  <table border='1' class="table table-striped" style="font-size:12px">
    <tr style="background:#000;color:#fff">
      <td>S. No.</td>
      <td>Subject</td>
      <td>STUDENT LEARNING LEVEL</td>
      <td>Teacher</td>
    </tr>
    <tr ng-repeat="stuData in statusReport">
      <td>{{$index+1}}</td>
      <td>{{stuData.subject}}</td>
      <td>
        
              <b>
              <div ng-class="
                stuData.status == 'Mastering' ? 'masterin':
                stuData.status == 'Developing' ? 'developing':
                stuData.status == 'Emerging' ? 'emerging':
                stuData.status == 'Securing' ? 'securing': ''
                ">{{stuData.status}}</div>
              </b>

      </td>
      <td>{{stuData.teacherName}}</td>
    </tr>
  </table>
</div>

        <md-button class="md-primary md-raised" ng-click="getLegend($event)">
        LEGEND
        </md-button>
	</span>