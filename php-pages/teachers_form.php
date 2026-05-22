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
  /*Incresing the size of left col (Side Nav Col)*/
  .left_col {
    
    height: 1600px;
  }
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


        //Add and Remove phone
    $scope.phoNo = [{id: 'pho1'}];
    $scope.addNewPho = function() {
      var newItemNo = $scope.phoNo.length+1;
      $scope.phoNo.push({'id':'pho'+newItemNo});
    };
    $scope.removePho = function(item) {
      $scope.phoNo.splice(item, 1);
    };

        //Add and Remove mob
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
              <h1 style="margin-top:65px;">Teachers form</h1>
              <hr/>
              <!--/Top Heading out of Row Class-->

     

          <form name="userForm" style="background:#fbfbfb;padding:20px;">

          <!--Form First Row-->
          <div class="row">
            <div class="col-md-3 col-sm-6 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Employee No</label>
                        <input md-maxlength="30" required name="empNo" ng-model="user.empNo" />
                        <div ng-messages="userForm.empNo.$error" ng-if="!showHints">
                          <div ng-message="required">Name is required.</div>
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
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
                        <label>Teacher Name</label>
                        <input md-maxlength="30" required name="name" ng-model="user.name" />
                        <div ng-messages="userForm.name.$error" ng-if="!showHints">
                          <div ng-message="required">Name is required.</div>
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
                      </md-input-container>
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Father's Name</label>
                        <input md-maxlength="30" required name="fname" ng-model="user.fname" />
                        <div ng-messages="userForm.fname.$error" ng-if="!showHints">
                          <div ng-message="required">Name is required.</div>
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
                      </md-input-container>
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Forth Col)-->  
            <div class="col-md-3 col-sm-6 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Role</label>
                        <input md-maxlength="30" required name="role" ng-model="user.role" />
                        <div ng-messages="userForm.role.$error" ng-if="!showHints">
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
                      </md-input-container>              
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Subject class</label>
                        <input md-maxlength="30" required name="subClass" ng-model="user.subClass" />
                        <div ng-messages="userForm.subClass.$error" ng-if="!showHints">
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
                      </md-input-container>              
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12"></div><!--End col-md-3 col-sm-6 col-xs-12 (Forth Col)-->              
          </div><!--End Main Row Class-->          
          <!--/Form Second Row-->


          <!--Form Third Row-->
          <div class="row">
             <div class="col-md-3 col-sm-6 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Class</label>
                        <input md-maxlength="30" required name="class" ng-model="user.class" />
                        <div ng-messages="userForm.class.$error" ng-if="!showHints">
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
                      </md-input-container> 
              </table>

            </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Section</label>
                        <input md-maxlength="30" name="section" ng-model="user.section" />
                        <div ng-messages="userForm.section.$error" ng-if="!showHints">
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
                      </md-input-container> 
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Section 1</label>
                        <input md-maxlength="30" required name="section_1" ng-model="user.section_1" />
                        <div ng-messages="userForm.section_1.$error" ng-if="!showHints">
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
                      </md-input-container>               
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Section 2</label>
                        <input md-maxlength="30" required name="section_2" ng-model="user.section_2" />
                        <div ng-messages="userForm.section_2.$error" ng-if="!showHints">
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
                      </md-input-container>               
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Forth Col)-->  
          </div><!--End Main Row Class-->
          <!--/Form Third Row-->

          <!--Form Forth Row-->
          <div class="row">
              <div class="col-md-3 col-sm-12 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>NIC #.</label>
                        <input name="nicNo" ng-model="user.nicNo" required md-maxlength="15" ng-pattern="/^[0-9]{5}-[0-9]{7}-[0-1]{1}$/" />
                         <div ng-messages="userForm.nicNo.$error" ng-if="!showHints">
                          <div ng-message="pattern">##### - ####### - # Please enter a valid Mobile No.</div>
                        </div>
                      </md-input-container>   
                </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
              </span>                         
            <div class="col-md-9 col-sm-12 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Permanent Address</label>
                        <input md-maxlength="150" required name="perAddress" ng-model="user.perAddress" />
                        <div ng-messages="userForm.perAddress.$error" ng-if="!showHints">
                          <div ng-message="md-maxlength">The name has to be less than 150 characters long.</div>
                        </div>
                      </md-input-container>                
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
          </div><!--End Main Row Class-->
          <!--/Form Forth Row-->          

          <!--Form Fifth Row-->
          <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Current Address</label>
                        <input md-maxlength="150" required name="curAddress" ng-model="user.curAddress" />
                        <div ng-messages="userForm.curAddress.$error" ng-if="!showHints">
                          <div ng-message="md-maxlength">The name has to be less than 150 characters long.</div>
                        </div>
                      </md-input-container>              
            </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
          </div><!--End Main Row Class-->
          <!--/Form Fifth Row-->



          <div class="row">

          <span ng-repeat="emailRep in email">
            <div class="col-md-3 col-sm-6 col-xs-12">
              <table border="0" width="100%">
                <tr>
                  <td width="95%">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Email Address</label>
                        <input name="email[]" ng-model="emailRep.email" required minlength="10" maxlength="100" ng-pattern="/^.+@.+\..+$/" />
                        <div ng-messages="userForm.id.$error" ng-hide="showHints">
                          <div ng-message-exp="['required', 'minlength', 'maxlength', 'pattern']">
                            Pleace insert valid email address
                          </div>
                        </div>
                      </md-input-container>                                  
                  </td>
                  <td width="5%" valign="top" style="padding-top:17px;padding-left:10px;">
                      <button class="btn" type="button" ng-show="!$first" ng-click="removeEmail($index)" style="border:0px solid #999"><i class="fa fa-minus-square"></i></button>                    
                  </td>
                </tr>
              </table>

            </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
            </span>

            <div class="col-md-3 col-sm-6 col-xs-12">
                        <br/>
                        <button class="btn" type="button" ng-click="addNewEmail();" style="border:0px solid #999"><i class="fa fa-plus-square"></i></button>
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12"></div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12"></div><!--End col-md-3 col-sm-6 col-xs-12 (Forth Col)-->  
          </div><!--End Main Row Class-->
          <!--/Form Third Row-->

          <!--Form Forth Row-->
          <div class="row">
              <span ng-repeat="phoRep in phoNo">
              <div class="col-md-3 col-sm-6 col-xs-12">
              <table border="0" width="100%">
                <tr>
                  <td width="95%">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Phone No.</label>
                        <input name="phone" ng-model="phoRep.phone" required md-maxlength="12" ng-pattern="/^[0-9]{3}-[0-9]{8}$/" />
                         <div ng-messages="userForm.phone.$error" ng-if="!showHints">
                          <div ng-message="pattern">### - ######## - Please enter a valid Mobile No.</div>
                        </div>
                      </md-input-container>   
                  </td>
                  <td width="5%" valign="top" style="padding-top:17px;padding-left:10px;">
                      <button class="btn" type="button" ng-show="!$first" ng-click="removePho($index)" style="border:0px solid #999"><i class="fa fa-minus-square"></i></button>                    
                  </td>
                </tr>
              </table>
                </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
              </span>                         
            <div class="col-md-3 col-sm-6 col-xs-12">
                      <br/>
                      <button class="btn" type="button" ng-click="addNewPho();" style="border:0px solid #999"><i class="fa fa-plus-square"></i></button>
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12"></div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->            
            <div class="col-md-3 col-sm-6 col-xs-12"></div><!--End col-md-3 col-sm-6 col-xs-12 (Forth Col)-->  
          </div><!--End Main Row Class-->
          <!--/Form Forth Row-->

          <!--Form Forth Row-->
          <div class="row">
              <span ng-repeat="mobRep in mobNo">
              <div class="col-md-3 col-sm-6 col-xs-12">
              <table border="0" width="100%">
                <tr>
                  <td width="95%">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Mobile No.</label>
                        <input name="mobile" ng-model="mobRep.mobile" required md-maxlength="12" ng-pattern="/^[0-9]{4}-[0-9]{7}$/" />
                         <div ng-messages="userForm.mobile.$error" ng-if="!showHints">
                          <div ng-message="pattern">#### - ####### - Please enter a valid Mobile No.</div>
                        </div>
                      </md-input-container>   
                  </td>
                  <td width="5%" valign="top" style="padding-top:17px;padding-left:10px;">
                      <button class="btn" type="button" ng-show="!$first" ng-click="removeMob($index)" style="border:0px solid #999"><i class="fa fa-minus-square"></i></button>                    
                  </td>
                </tr>
              </table>
                </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
              </span>                         
            <div class="col-md-3 col-sm-6 col-xs-12">
                      <br/>
                      <button class="btn" type="button" ng-click="addNewMob();" style="border:0px solid #999"><i class="fa fa-plus-square"></i></button>
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12"></div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->            
            <div class="col-md-3 col-sm-6 col-xs-12"></div><!--End col-md-3 col-sm-6 col-xs-12 (Forth Col)-->  
          </div><!--End Main Row Class-->
          <!--/Form Forth Row-->                    



<!--Form Second Row-->
          <div class="row">
            <div class="col-md-3 col-sm-6 col-xs-12">
                      
                        <label>Upload Image</label>
                        <input type="file" name="image" ng-model="user.image" />
                      
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Qualification Headings</label>
                        <input md-maxlength="30" required name="quaHeading" ng-model="user.quaHeading" />
                        <div ng-messages="userForm.quaHeading.$error" ng-if="!showHints">
                          <div ng-message="required">Name is required.</div>
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
                      </md-input-container>
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Forth Col)-->  
            <div class="col-md-3 col-sm-6 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Level</label>
                        <input md-maxlength="30" required name="level" ng-model="user.level" />
                        <div ng-messages="userForm.level.$error" ng-if="!showHints">
                          <div ng-message="required">Name is required.</div>
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
                      </md-input-container>              
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Major subjects</label>
                        <input md-maxlength="30" required name="majorSub" ng-model="user.majorSub" />
                        <div ng-messages="userForm.majorSub.$error" ng-if="!showHints">
                          <div ng-message="required">Name is required.</div>
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
                      </md-input-container>              
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12"></div><!--End col-md-3 col-sm-6 col-xs-12 (Forth Col)-->              
          </div><!--End Main Row Class-->          
          <!--/Form Second Row-->


          <!--Form Third Row-->
          <div class="row">
             <div class="col-md-3 col-sm-6 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Year</label>
                        <input name="year" ng-model="user.year" required md-maxlength="4" ng-pattern="/^[0-9]{4}$/" />
                         <div ng-messages="userForm.year.$error" ng-if="!showHints">
                          <div ng-message="pattern">#### - Please enter a valid Mobile No.</div>
                        </div>
                      </md-input-container> 
              </table>

            </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Grade / Percentage</label>
                        <input md-maxlength="30" name="gradePer" ng-model="user.gradePer" />
                        <div ng-messages="userForm.gradePer.$error" ng-if="!showHints">
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
                      </md-input-container> 
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Employment History Heading</label>
                        <input md-maxlength="30" required name="empHisHead" ng-model="user.empHisHead" />
                        <div ng-messages="userForm.empHisHead.$error" ng-if="!showHints">
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
                      </md-input-container>               
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Employer Name</label>
                        <input md-maxlength="30" required name="emperName" ng-model="user.emperName" />
                        <div ng-messages="userForm.emperName.$error" ng-if="!showHints">
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
                      </md-input-container>               
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Forth Col)-->  
          </div><!--End Main Row Class-->
          <!--/Form Third Row-->


        <!--Form Second Row-->
          <div class="row">
            <div class="col-md-3 col-sm-12 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Designation</label>
                        <input md-maxlength="30" required name="desig" ng-model="user.desig" />
                        <div ng-messages="userForm.desig.$error" ng-if="!showHints">
                          <div ng-message="required">Name is required.</div>
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
                      </md-input-container>
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12">
                      
                <br/>
                <md-datepicker ng-model="joiDate" md-placeholder="Joining Date" md-open-on-focus></md-datepicker>
                <br/><br/><br/>
                     
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Forth Col)-->  
            <div class="col-md-3 col-sm-6 col-xs-12">

                <br/>
                <md-datepicker ng-model="levDate" md-placeholder="Leaving Date" md-open-on-focus></md-datepicker>
                <br/><br/><br/>

            </div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12"></div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
          </div><!--End Main Row Class-->          
          <!--/Form Second Row-->

          <md-input-container class="md-block">
            <label>Reason</label>
            <textarea name="reason" ng-model="user.reason" md-maxlength="150" rows="5" md-select-on-focus></textarea>
          </md-input-container>
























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