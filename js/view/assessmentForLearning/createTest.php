<!--Top Heading out of Row Class-->
<h1 style="margin-top:65px;color:#7387a8">Create Test</h1>
<hr/>
<!--/Top Heading out of Row Class-->


<form ng-submit="submitTest();" class="teacherFormPalat">
  <div class="row">
    <div class="col-md-6 col-sm-6 col-xs-12">

      <div class="row">
          <div class="col-md-6 col-sm-6 col-xs-12">
            <label>Title</label>
            <input type="text" class="form-control" ng-model="test.title" required>
          </div><!--End col-md-12-->
          <div class="col-md-6 col-sm-6 col-xs-12">
            <label>Class</label>
            <select class="form-control"  ng-model="test.class" ng-change="getSectionValue(test.class)" required>
              <option value="">-Select-</option>
              <option ng-repeat="class in allClass">{{class}}</option>
            </select>
          </div><!--End col-md-12-->
      </div><!--End row-->
      <br/>

      <div class="row">
          <div class="col-md-6 col-sm-6 col-xs-12">
            <label>Subject</label>
            <select class="form-control"  ng-model="test.sub" required>
              <option value="">-Select-</option>
              <option ng-repeat="subject in subjData">{{subject}}</option>
            </select>
          </div><!--End col-md-6-->
          <div class="col-md-6 col-sm-6 col-xs-12">
            <label>Section</label>
            <select class="form-control"  ng-model="test.section" required>
              <option value="">-Select-</option>
              <option value="all">All</option>
              <option ng-repeat="section in classSectionData">{{section}}</option>
            </select>
          </div><!--End col-md-6-->
      </div><!--End row-->
      <br/>

      <div class="row">
          <div class="col-md-6 col-sm-6 col-xs-12">
            <label>Total Marks</label>
            <input type="number" class="form-control" ng-model="test.totalMarks" min="1" max="100" required>
          </div><!--End col-md-6-->
          <div class="col-md-6 col-sm-6 col-xs-12">
            <label>Passing Marks</label>
            <input type="number" class="form-control" ng-model="test.passingMarks" min="1" max="100" required>
          </div><!--End col-md-6-->
      </div><!--End row-->
      <br/>

      <div class="row">
          <div class="col-md-6 col-sm-6 col-xs-12">
            <label>Test/Examination Type:</label>
            <select class="form-control" ng-model="test.examType">
              <option value="">-Select-</option>
              <option ng-repeat="tList in testList">{{tList}}</option>
            </select>
          </div><!--End col-md-6-->
          <div class="col-md-3 col-sm-6 col-xs-12">
            <label>Month:</label>
            <select class="form-control" ng-model="test.month" required>
              <option value="">-Select-</option>
              <option ng-repeat="m in months">{{m}}</option>
            </select>
          </div><!--End col-md-3-->
          <div class="col-md-3 col-sm-6 col-xs-12">
            <label>Year:</label>
            <select class="form-control" ng-model="test.year" required>
              <option value="">-Select-</option>
              <option ng-repeat="y in years">{{y}}</option>
            </select>
          </div><!--End col-md-3-->
      </div><!--End row-->


      <br/>
    </div><!--End col-md-6-->
    <div class="col-md-6 col-sm-6 col-xs-12">
        <label>Description</label>
        <textarea class="form-control" ng-model="test.description" style="height:253px" required></textarea>
    </div><!--End col-md-6-->
  </div><!--end row-->
    <hr/>
    <div style="text-align:right">
      <button type="submit" ng-hide="showEditBtn" class="btn btn-primary" style="width:20%">Submit</button>
      <button type="button" ng-show="showEditBtn" ng-click="updateTestRecord(test.id)" class="btn btn-primary" style="width:20%">Update</button>
    </div>
</form>

<hr/>

<div  class="teacherFormPalat">
  <table class="table table-striped" style="font-size:12px">
    <tr>
      <th>Title</th>
      <th>Class</th>
      <th>Subject</th>
      <th>Total Marks</th>
      <th>Passing Marks</th>
      <th>Month</th>
      <th>Edit</th>
      <th>Delete</th>
    </tr>
    <tr ng-repeat="list in createdTestList">
      <td>{{list.title}}</td>
      <td>{{list.class}}{{list.section}}</td>
      <td>{{list.sub}}</td>
      <td>{{list.totalMarks}}</td>
      <td>{{list.passingMarks}}</td>
      <td>{{list.month}}, {{list.year}}</td>
      <td><button class="btn btn-primary btn-xs" ng-click="getSpecificDate(list.id)">Edit</button></td>
      <td><button class="btn btn-danger btn-xs" ng-click="deleteSpecificData(list.id)">Delete</button></td>
    </tr>
  </table>
</div><!--end div-->
