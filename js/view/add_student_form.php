 <?php error_reporting(E_ERROR | E_PARSE); session_start();
    if($_SESSION['ct_stu_seccess'] == "success"){
      echo "<span ng-init='getSuccessMsg();'></span>";
      $_SESSION['ct_stu_seccess'] = "none";
    }
 ?>


              <!--Top Heading out of Row Class-->
              <h1 style="margin-top:65px;color:#7387a8">Student form</h1>
              <hr/>
              <!--/Top Heading out of Row Class-->



          <form name="userForm" method="POST" action="config/addStudent.php" enctype="multipart/form-data" class="teacherFormPalat">



          <div class="row"><!--Main Row-->
            <div class="col-md-2 col-sm-2 col-xs-12"><!--Col-md-2 for Image-->
              <div style="border:1px dashed #999;border-bottom:none;height:160px;">
                <img id="showSelectedImage" src="img/user-icon.jpg" alt="image type error" style="width:100%;height:100%;"/>              
              </div>
              <input type="file" name="uploadPic" id="selectedFile" onchange="readImage(this);" style="display: none;" />
              <input type="button" class="btn" value="Upload Image" onclick="document.getElementById('selectedFile').click();" style="width:100%;"/>
            </div><!--End Col-md-2 for image-->
            <div class="col-md-10 col-sm-10 col-xs-12"><!--Col-md-10 for Input fields-->

                    <!--Form First Row-->
                    <div class="row">
                      <div class="col-md-3 col-sm-6 col-xs-12">
                                <md-input-container class="md-block" flex-gt-sm>
                                  <label>Reg. No.<span class="reqired">*</span></label>
                                  <input md-maxlength="9" required name="regNo" ng-model="user.name" />
                                  <div ng-messages="userForm.name.$error" ng-if="!showHints">
                                    <div ng-message="required">Name is required.</div>
                                    <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                                  </div>
                                </md-input-container>
                      </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
                      <div class="col-md-3 col-sm-6 col-xs-12">
                                <md-input-container class="md-block" flex-gt-sm>
                                  <label>Student Name <span class="reqired">*</span></label>
                                  <input md-maxlength="30" required name="studentName" ng-model="user.studentName" />
                                  <div ng-messages="userForm.studentName.$error" ng-if="!showHints">
                                    <div ng-message="required">Name is required.</div>
                                    <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                                  </div>
                                </md-input-container>              
                      </div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->
                      <div class="col-md-3 col-sm-6 col-xs-12">
                                <md-input-container class="md-block" flex-gt-sm>
                                  <label>Father's Name <span class="reqired">*</span></label>
                                  <input md-maxlength="30" required name="studentFatherName" ng-model="user.studentFatherName" />
                                  <div ng-messages="userForm.studentFatherName.$error" ng-if="!showHints">
                                    <div ng-message="required">Name is required.</div>
                                    <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                                  </div>
                                </md-input-container>                            
                      </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
                      <div class="col-md-3 col-sm-6 col-xs-12">
                                <md-input-container class="md-block" flex-gt-sm>
                                <label>Gender <span class="reqired">*</span></label>
                                <md-select ng-model="user.gender" required>
                                  <md-option>Male</md-option>
                                  <md-option>Female</md-option>
                                </md-select>
                                </md-input-container>
                                <input type="hidden" name="gender" value="{{user.gender}}">
                      </div><!--End col-md-3 col-sm-6 col-xs-12 (Forth Col)-->  
                    </div><!--End Main Row Class-->
                    <!--/Form First Row-->

                    <!--Form Second Row-->
                    <div class="row">
                      <div class="col-md-3 col-sm-6 col-xs-12">
                                <md-input-container class="md-block" flex-gt-sm>
                                  <label>School*</label>
                                    <md-select ng-model="user.school" required>
                                      <md-option ng-repeat="schoolDt in schoolData" ng-blur="getClassValue(schoolDt)">{{schoolDt}}</md-option>
                                    </md-select>
                                </md-input-container>
                                <input type="hidden" name="school" value="{{user.school}}">
                      </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
                      <div class="col-md-3 col-sm-6 col-xs-12">
                                <md-input-container class="md-block" flex-gt-sm>
                                  <label>Class*</label>
                                    <md-select ng-model="user.class" required>
                                      <md-option ng-repeat="classNo in classData" ng-blur="getSectionValue(classNo)">{{classNo}}</md-option>
                                    </md-select>
                                </md-input-container>
                                <input type="hidden" name="class" required value="{{user.class}}">
                      </div><!--End col-md-3 col-sm-6 col-xs-12 (Forth Col)-->  
                      <div class="col-md-3 col-sm-6 col-xs-12">
                                <md-input-container class="md-block" flex-gt-sm required>
                                  <label>Section <span class="reqired">*</span></label>
                                    <md-select ng-model="user.classSection">
                                      <md-option ng-repeat="classSec in classSectionData">{{classSec}}</md-option>
                                    </md-select>
                                </md-input-container>
                                <input type="hidden" name="classSection" required value="{{user.classSection}}">                      

                      </div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->
                      <div class="col-md-3 col-sm-6 col-xs-12">
                                 <md-input-container class="md-block" flex-gt-sm>
                                  <label>Class / Section of Sibling</label>
                                  <input md-maxlength="30" name="classSibling" ng-model="user.classSibling" />
                                  <div ng-messages="userForm.classSibling.$error" ng-if="!showHints">
                                    <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                                  </div>
                                </md-input-container>                                
                      </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
                    </div><!--End Main Row Class-->          
                    <!--/Form Second Row-->

            </div><!--End col-md-10 for Input field-->
          </div><!--Main Row-->




            <!--Form Third Row-->
          <div class="row" style="border:0px solid red;">

          <span ng-repeat="nameOfSibRep in nameOfSib">
            <div class="col-md-3 col-sm-6 col-xs-12">
              <table border="0" width="100%">
                <tr>
                  <td width="70%">
                    
                    <md-input-container class="md-block" flex-gt-sm>
                      <label>Name of Sibling in PAF</label>
                      <input  name="nameOfSibling[]" md-maxlength="30" ng-model="nameOfSibRep.nameOfSib" />
                      <div ng-messages="userForm.nameOfSibling.$error" ng-if="!showHints">
                        <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                      </div>
                    </md-input-container>              

                   </td>
                  <td width="15%">
                      <button class="btn" type="button" ng-show="!$first" ng-click="removeNameOfSib($index)" style="border:0px solid #999"><i class="fa fa-minus-square"></i></button>                    
                  </td>
                  <td width="15%">
                    <button class="btn" type="button" ng-show="$last" ng-click="addNewNameOfSib();" style="border:0px solid #999"><i class="fa fa-plus-square"></i></button>
                  </td>
                </tr>
              </table>

            </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
            </span>
          </div><!--End Main Row Class-->
          <!--/Form Third Row-->



          <!--Form Third Row-->
          <div class="row" style="border:0px solid red">

          <span ng-repeat="emailRep in email">
            <div class="col-md-3 col-sm-6 col-xs-12">
              <table border="0" width="100%">
                <tr>
                  <td width="70%">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label style="font-size:14px">Email Address <span class="reqired">*</span></label>
                        <input name="email[]" ng-model="emailRep.email" required minlength="10" maxlength="100" ng-pattern="/^.+@.+\..+$/" />
                        <div ng-messages="userForm.id.$error" ng-hide="showHints">
                          <div ng-message-exp="['required', 'minlength', 'maxlength', 'pattern']">
                            Pleace insert valid email address
                          </div>
                        </div>
                      </md-input-container>                                  
                  </td>
                  <td width="15%">
                      <button class="btn" type="button" ng-show="!$first" ng-click="removeEmail($index)" style="border:0px solid #999"><i class="fa fa-minus-square"></i></button>                    
                  </td>
                  <td width="15%">
                    <button class="btn" type="button" ng-show="$last" ng-click="addNewEmail();" style="border:0px solid #999"><i class="fa fa-plus-square"></i></button>
                  </td>
                </tr>
              </table>
              <br/><br/>
            </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
            </span>
          </div><!--End Main Row Class-->
          <!--/Form Third Row-->

          <!--Form Forth Row-->
          <div class="row" style="border:0px solid red">
              <span ng-repeat="mobRep in mobNo">
              <div class="col-md-3 col-sm-6 col-xs-12">
              <table border="0" width="100%">
                <tr>
                  <td width="70%">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Mobile No. <span class="reqired">*</span></label>
                        <input name="mobile[]" ng-model="mobRep.mobile" placeholder="#### - #######" required md-maxlength="12" ng-pattern="/^[0-9]{4}-[0-9]{7}$/" />
                         <div ng-messages="userForm.mobile.$error" ng-if="!showHints">
                          <div ng-message="pattern">#### - ####### - Please enter a valid Mobile No.</div>
                        </div>
                      </md-input-container>   
                  </td>
                  <td width="15%" valign="top">
                      <button class="btn" type="button" ng-show="!$first" ng-click="removeMob($index)" style="border:0px solid #999"><i class="fa fa-minus-square"></i></button>                    
                  </td>
                  <td width="15%" valign="top">
                      <button class="btn" ng-show="$last" type="button" ng-click="addNewMob();" style="border:0px solid #999"><i class="fa fa-plus-square"></i></button>
                  </td>                  
                </tr>
              </table>
                </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
              </span>                         
          </div><!--End Main Row Class-->
          <!--/Form Forth Row-->          



          <hr/>
          <input type="submit" name="addStudenSubmit" class="btn btn-primary" ng-disabled="userForm.$invalid" style="float:right">


          </form>

