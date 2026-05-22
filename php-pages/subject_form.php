<!DOCTYPE html>
<html lang="en" ng-app="studentFormModel">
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


    <!--Angular Material Design-->
    <?php include "includes/ng-materialLinks.php";?>
    <!--/Angular Material Design-->


    <!--Custom Links-->
    <link href="css/dashboard.css" rel="stylesheet">
    <!--/Custom Links-->

<style type="text/css">
    .toggle a i{
    color: #5a738e;
  }
  .glyphicon {
    color: yellow;
  }
</style>


 <script type="text/javascript">    
 angular.module('studentFormModel', ['ngMaterial', 'ngMessages'])
  .controller('studentFormCtrl', function($scope) {
    $scope.showHints = true;
    $scope.user = {};

    //Add and Remove Email
    $scope.email = [{id: 'email1'}];
    $scope.addNewEmail = function() {
      var newItemNo = $scope.email.length+1;
      $scope.email.push({'id':'email'+newItemNo});
    };
    $scope.removeEmail = function(item) {
      $scope.email.splice(item, 1);
    };


        //Add and Remove Email
    $scope.mobNo = [{id: 'mob1'}];
    $scope.addNewMob = function() {
      var newItemNo = $scope.mobNo.length+1;
      $scope.mobNo.push({'id':'mob'+newItemNo});
    };
    $scope.removeMob = function(item) {
      $scope.mobNo.splice(item, 1);
    };

  });
  </script>

  </head>

  <body class="nav-md" ng-controller="studentFormCtrl" layout="column" ng-cloak>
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
              <h1 style="margin-top:65px;">Add Subjects</h1>
              <hr/>
              <!--/Top Heading out of Row Class-->

     

          <form name="userForm" style="background:#fbfbfb;padding:20px;">

          <!--Form First Row-->
          <div class="row">
            <div class="col-md-3 col-sm-6 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Subject Code</label>
                        <input name="subCode" value="87947"/>
                      </md-input-container>
            </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12"></div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12"></div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12"></div><!--End col-md-3 col-sm-6 col-xs-12 (Forth Col)-->  
          </div><!--End Main Row Class-->
          <!--/Form First Row-->

          <!--Form Second Row-->
          <div class="row">
            <div class="col-md-3 col-sm-6 col-xs-12">

                      <md-input-container class="md-block" flex-gt-sm>
                      <label>Subject name</label>
                      <md-select ng-model="subName">
                        <md-option>English</md-option>
                        <md-option>Urdu</md-option>
                        <md-option>Islamiat</md-option>
                        <md-option>Math</md-option>
                      </md-select>
                      </md-input-container>
                      <input type="hidden" name="subName" required value="{{user.subName}}">

            </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12">

                      <md-input-container class="md-block" flex-gt-sm>
                      <label>Class</label>
                      <md-select ng-model="subClass">
                        <md-option>6th</md-option>
                        <md-option>7th</md-option>
                        <md-option>8th</md-option>
                        <md-option>9th</md-option>
                        <md-option>10th</md-option>
                      </md-select>
                      </md-input-container>
                      <input type="hidden" name="subClass" required value="{{user.subClass}}">
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Forth Col)-->  
            <div class="col-md-3 col-sm-6 col-xs-12">

                      <md-input-container class="md-block" flex-gt-sm>
                      <label>Section</label>
                      <md-select ng-model="subSec">
                        <md-option>A</md-option>
                        <md-option>B</md-option>
                        <md-option>C</md-option>
                      </md-select>
                      </md-input-container>
                      <input type="hidden" name="subSec" required value="{{user.subSec}}">

            </div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12">

                      <md-input-container class="md-block" flex-gt-sm>
                      <label>Department</label>
                      <md-select ng-model="subDep">
                        <md-option>Account</md-option>
                        <md-option>IT</md-option>
                        <md-option>Management</md-option>
                      </md-select>
                      </md-input-container>
                      <input type="hidden" name="subDep" required value="{{user.subDep}}">

            </div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->


            
          </div><!--End Main Row Class-->          
          <!--/Form Second Row-->


          <hr/>
          <input type="submit" class="btn btn-primary" style="float:right">


          </form>

            
          
        </div>
        <!-- /page content -->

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