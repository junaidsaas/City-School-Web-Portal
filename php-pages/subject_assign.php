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
  .controller('studentFormCtrl', function($scope,$mdDialog) {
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



 $scope.showAlert = function(ev) {
    // Appending dialog to document.body to cover sidenav in docs app
    // Modal dialogs should fully cover application
    // to prevent interaction outside of dialog
    $mdDialog.show(
      $mdDialog.alert()
        .parent(angular.element(document.querySelector('#popupContainer')))
        .clickOutsideToClose(true)
        .title('Thank You')
        .textContent('Subject Math has been assign to Kashif for Class 10th.')
        .ariaLabel('')
        .ok('OK')
        .targetEvent(ev)
    );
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
              <h3 style="margin-top:65px;">Assign Subjects To Teacher</h3>
              <hr/>
              <!--/Top Heading out of Row Class-->

     

          

          <!--Form First Row-->
          <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">

            	<table border="1" class="table" style="border:1px solid #cfcfcf">
            		<tr style="background:#e9e9ea;">
            			<th width="20%">Subject Code</th>
                  <th width="20%">Subject Name</th>
            			<th width="25%">Class</th>
            			<th width="25%">Teacher</th>
            			<th width="10%">Assign</th>
            		</tr>
            		<tr>
            			<td>
            				<select name="subjectCode" class="form-control" required>
            					<option>Select Code</option>
            					<option>1441</option>
            					<option>1342</option>
            					<option>1343</option>
            					<option>3456</option>
            					<option>4535</option>
            					<option>3856</option>
            				</select>
            			</td>
                  <td>
                    <select name="subjectName" class="form-control" required>
                      <option>Select Name</option>
                      <option>English</option>
                      <option>Urdu</option>
                      <option>Islamiyat</option>
                      <option>Math</option>
                      <option>General Science</option>
                    </select>
                  </td>                  
            			<td>
            				<select name="subjectClass" class="form-control" required>
            					<option>Select Class</option>
            					<option>6th</option>
            					<option>7th</option>
            					<option>8th</option>
            					<option>9th</option>
            					<option>10th</option>
            				</select>            				
            			</td>
            			<td>
            				<select name="subjectCode" class="form-control" required>
            					<option>Select Teacher</option>
            					<option>Kashif</option>
            					<option>Danish</option>
            					<option>Faizan</option>
            					<option>Harris</option>
            					<option>Siddiq</option>
            					<option>Yasmeen</option>
            				</select>            				
            			</td>
            			<td>
            				<!--button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal">Assign</button-->
                    <md-button class="md-primary md-raised" ng-click="showAlert($event)">Assign</md-button>
            			</td>
            		</tr>
            	</table>
                      
            </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
          </div><!--End Main Row Class-->
          <!--/Form First Row-->


  <!-- Modal -->
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog modal-md">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Assign Successfully</h4>
        </div>
        <div class="modal-body">
        	<h1>Thank You</h1>
          <p>Subject Math has been assign to Kashif for Class 10th.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
  <!--/Modal-->







            
          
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