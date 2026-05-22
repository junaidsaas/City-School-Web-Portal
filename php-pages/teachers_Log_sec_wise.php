<!DOCTYPE html>
<html lang="en" ng-app="myApp">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>City School App | Version 0.1</title>
    
    <!--CSS Links-->
    <?php include "includes/cssLinksTheme.php";?>
    <!--/CSS Links-->

    <!--Custom Links-->
    <link href="css/dashboard.css" rel="stylesheet">
    <!--/Custom Links-->


      <!--Angular Js Pagination-->
      <script type="text/javascript" src="lib/angular-material/angular.min.js"></script>
      <script type="text/javascript" src="lib/ui-bootstrap-tpls-0.10.0.min.js"></script>
      <!--/Angular Js Pagination-->

<script type="text/javascript">
  var app = angular.module('myApp', ['ui.bootstrap']);

app.filter('startFrom', function() {
    return function(input, start) {
        if(input) {
            start = +start; //parse to int
            return input.slice(start);
        }
        return [];
    }
});
app.controller('customersCrtl', function ($scope, $http, $timeout) {

    $http.get('ajax/teacherDemo.json').success(function(data){
        $scope.list = data;
        $scope.currentPage = 1; //current page
        $scope.entryLimit = 5; //max no of items to display in a page
        $scope.filteredItems = $scope.list.length; //Initially for no filter  
        $scope.totalItems = $scope.list.length;
    });

    $scope.setPage = function(pageNo) {
        $scope.currentPage = pageNo;
    };
    $scope.filter = function() {
        $timeout(function() { 
            $scope.filteredItems = $scope.filtered.length;
        }, 10);
    };
    $scope.sort_by = function(predicate) {
        $scope.predicate = predicate;
        $scope.reverse = !$scope.reverse;
    };


});

</script>






  </head>

  <body class="nav-md">
    <div class="container body">
      <div class="main_container">

      <!--Side navigation-->
      <?php include "includes/sideNav.php";?>
      <!--/Side navigation-->

      <!-- top navigation -->
      <?php include "includes/topNavBar.php";?>
      <!-- /top navigation -->

        <!-- page content -->
        <div class="right_col" role="main">
          







              <!--Top Heading out of Row Class-->
              <h1 style="margin-top:65px;">Teachers Log</h1>
              <hr/>
              <!--/Top Heading out of Row Class-->

          <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12" style="border:0px solid yellow">
              

<div ng-controller="customersCrtl">

<h3>Section wise log</h3>
<div class="stydent_log_container" style="border:1px solid #dcdcdc">
    <div class="row student_log_header" style="border:0px solid green;padding:0px;">
        <div class="col-md-2">
        <table border="0" class="table" style="margin:0px;border:none;">
            <tr>
              <td>
                  <select ng-model="entryLimit" class="form-control">
                      <option>5</option>
                      <option>10</option>
                      <option>20</option>
                      <option>50</option>
                      <option>100</option>
                  </select>                
                  
              </td>
              <td style="padding-top:15px">Per Page</td>
            </tr>
        </table>
        

        </div>
        <div class="col-md-7">
            <table border="0" class="table" style="margin:0px;text-align:right">
              <tr>
                <td>

                      <div class="btn-group">
                        <button class="btn btn-default" type="button">Excel</button>
                        <button class="btn btn-default" type="button">PDF</button>
                        <button class="btn btn-default" type="button">Print</button>
                      </div>                  
                </td>
              </tr>
            </table>


        </div>
        <div class="col-md-3">
          <table border="0" class="table" style="margin:0px">
            <tr>
              <td style="padding-top:15px">Search:</td>
              <td><input type="text" ng-model="search" ng-change="filter()" placeholder="Search" class="form-control" /></td>
            </tr>
          </table>

            
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12" ng-show="filteredItems > 0">
            <table class="table table-striped table-bordered" style="margin:0px">
            <thead style="background:#e9e9ea;">
            <th>Employee #.&nbsp;<a ng-click="sort_by('employee');"><i class="glyphicon glyphicon-sort"></i></a></th>
            <th>Image&nbsp;</th>
            <th>Teacher Name&nbsp;<a ng-click="sort_by('teacherName');"><i class="glyphicon glyphicon-sort"></i></a></th>
            <th>Section&nbsp;<a ng-click="sort_by('section');"><i class="glyphicon glyphicon-sort"></i></a></th>
            <th>Subjects&nbsp;<a ng-click="sort_by('subjects');"><i class="glyphicon glyphicon-sort"></i></a></th>
            <th>Class&nbsp;<a ng-click="sort_by('class');"><i class="glyphicon glyphicon-sort"></i></a></th>
            <th>Phone&nbsp;<a ng-click="sort_by('phone');"><i class="glyphicon glyphicon-sort"></i></a></th>
            <th>Mobile 1&nbsp;<a ng-click="sort_by('mobile');"><i class="glyphicon glyphicon-sort"></i></a></th>
            <th>Email 1&nbsp;<a ng-click="sort_by('email');"><i class="glyphicon glyphicon-sort"></i></a></th>
            <th>Action&nbsp;</th>
            </thead>
            <tbody style="background:#fff">
                <tr ng-repeat="data in filtered = (list | filter:search | orderBy : predicate :reverse) | startFrom:(currentPage-1)*entryLimit | limitTo:entryLimit">
                    <td>{{data.employee}}</td>
                    <td>img</td>
                    <td>{{data.teacherName}}</td>
                    <td>{{data.section}}</td>
                    <td>{{data.subjects}}</td>
                    <td>{{data.class}}</td>
                    <td>{{data.phone}}</td>
                    <td>{{data.mobile}}</td>
                    <td>{{data.email}}</td>
                    <td>
                      

                    <div class="btn-group">
                    <button type="button" class="btn btn-default btn-sm dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
                        
                        <ul class="dropdown-menu dropdown-default pull-right" role="menu">
                          <li><a href="teacher_form_view.php"><i class="entypo-user"></i>View</a></li><li>
                          <li><a href="teachers_form.php"><i class="entypo-user"></i>Edit</a></li><li>
                          <li class="divider"></li>
                          <li><a href="#""><i class="entypo-user"></i>Delete</a></li><li>
                        </ul>
                    </div>





                    </td>

                </tr>
            </tbody>
            </table>
        </div>
        <div class="col-md-12" ng-show="filteredItems == 0">
            <div class="col-md-12" style="background:#e9e9ea">
                <h4>No customers found</h4>
            </div>
        </div>
        <div class="col-md-12" ng-show="filteredItems > 0">    
          <div class="col-md-12" style="background:#e9e9ea">

                <div class="col-md-6" style="background:#e9e9ea">
                  <h5>Showing {{ filtered.length }} of {{ totalItems}} entries</h5>
                </div>
                <div class="col-md-6" style="background:#e9e9ea">
                  <div style="margin:6px;float:right" pagination="" page="currentPage" on-select-page="setPage(page)" boundary-links="true" total-items="filteredItems" items-per-page="entryLimit"  max-size="5" direction-links="true" boundary-links="true">class="pagination-small" previous-text="&laquo;" next-text="&raquo;"></div>
                </div>
          </div>            
        </div>
    </div>
</div><!--End Student Log Container-->







</div><!--End Controller Div-->





                              













                    
            </div><!--End col-md-12 col-sm-12 col-xs-12 (Second Col)-->
          </div><!--End Main Row Class-->





            
          
        
        </div><!-- /page content -->

        <!-- footer content -->
          <?php include "includes/footer.php";?>
        <!-- /footer content -->
      </div>
    </div>

      <!--JS Links Theme-->
      <?php include "includes/jsLinksThemes.php";?>
      <!--/JS Links Theme-->

    
  </body>
</html>