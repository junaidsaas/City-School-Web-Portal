 <?php error_reporting(E_ERROR | E_PARSE); session_start();
    if($_SESSION['ct_par_seccess'] == "success"){
      echo "<span ng-init='getSuccessMsg();'></span>";
      $_SESSION['ct_par_seccess'] = "none";
    }
 ?>

<style type="text/css">
  .left_col{
  height:1400px;
}
</style>

  <!--Top Heading out of Row Class-->
  <h1 style="margin-top:65px;color:#7387a8">Parent form</h1>
  <hr/>
  <!--/Top Heading out of Row Class-->

         <form name="userForm" method="POST" action="../config/addParent.php" enctype="multipart/form-data">


        <div class="teacherFormPalat">
          <div class="row"><!--Main Row-->
            <div class="col-md-2 col-sm-2 col-xs-12"><!--Col-md-2 for Image-->
              <div style="border:1px dashed #999;border-bottom:none;height:160px;">
                <img id="showSelectedImage" src="../img/user-icon.jpg" alt="image type error" style="width:100%;height:100%;"/>              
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
                                  <input md-maxlength="9" required name="regNo" ng-model="user.regNo"/>
                                  <div ng-messages="userForm.name.$error" ng-if="!showHints">
                                    <div ng-message="required">Name is required.</div>
                                    <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                                  </div>
                                </md-input-container>
                      </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
                      <div class="col-md-3 col-sm-6 col-xs-12">
                                <md-input-container class="md-block" flex-gt-sm>
                                  <label>Father Name <span class="reqired">*</span></label>
                                  <input md-maxlength="30" required name="fatherName" ng-model="user.fatherName" />
                                  <div ng-messages="userForm.studentName.$error" ng-if="!showHints">
                                    <div ng-message="required">Name is required.</div>
                                    <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                                  </div>
                                </md-input-container>              
                      </div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->
                      <div class="col-md-3 col-sm-6 col-xs-12">
                                <md-input-container class="md-block" flex-gt-sm>
                                  <label>Guardian Name <span class="reqired">*</span></label>
                                  <input md-maxlength="30" required name="guardianName" ng-model="user.gurdianName" />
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

                    <!--Form second Row-->
                    <div class="row">
                      <div class="col-md-3 col-sm-6 col-xs-12">
                                <md-input-container class="md-block" flex-gt-sm>
                                  <label>Occupation<span class="reqired">*</span></label>
                                  <input md-maxlength="30" required name="occupation" ng-model="user.occupation" />
                                </md-input-container>
                      </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
                      <div class="col-md-3 col-sm-6 col-xs-12">
                                <md-input-container class="md-block" flex-gt-sm>
                                  <label>Designation<span class="reqired">*</span></label>
                                  <input md-maxlength="30" required name="designation" ng-model="user.designation" />
                                  <div ng-messages="userForm.studentName.$error" ng-if="!showHints">
                                    <div ng-message="required">Name is required.</div>
                                    <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                                  </div>
                                </md-input-container>              
                      </div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->
                      <div class="col-md-3 col-sm-6 col-xs-12">
                                <md-input-container class="md-block" flex-gt-sm>
                                  <label>Organization<span class="reqired">*</span></label>
                                  <input md-maxlength="30" required name="organization" ng-model="user.organization" />
                                  <div ng-messages="userForm.studentFatherName.$error" ng-if="!showHints">
                                    <div ng-message="required">Name is required.</div>
                                    <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                                  </div>
                                </md-input-container>                            
                      </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
                      <div class="col-md-3 col-sm-6 col-xs-12">
                                <md-input-container class="md-block" flex-gt-sm>
                                  <label>NIC<span class="reqired">*</span></label>
                                  <input md-maxlength="15" required name="nic" placeholder="##### - ####### - #" ng-model="user.nic" />
                                  <div ng-messages="userForm.studentFatherName.$error" ng-if="!showHints">
                                    <div ng-message="required">Name is required.</div>
                                    <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                                  </div>
                                </md-input-container>
                      </div><!--End col-md-3 col-sm-6 col-xs-12 (Forth Col)-->  
                    </div><!--End Main Row Class-->
                    <!--/Form second Row-->
                </div><!--/End col-10-md-->
          </div><!--/End Image Row-->
          </div><!--/End first Image section with class-->          



          <div class="teacherFormPalat">
			  
			  <h2>Select Students</h2>
			  <hr style="border:1px dotted #d8d8d8"/>

         			<span ng-repeat="scRepet in schoolDataRepeat">
                    <!--Form second Row-->
                    <div class="row">
                      <div class="col-md-2 col-sm-6 col-xs-12">
                                <md-input-container class="md-block" flex-gt-sm>
                                  <label>School<span class="reqired">*</span></label>
	                                <md-select ng-model="scRepet.school" required>
	                                  <md-option ng-repeat="school in schoolData" ng-blur="getClassDatafromSchool(school,$parent.$index);">{{school}}</md-option>
	                                </md-select>
                                </md-input-container>
                                <input type="hidden" name="school[]" value="{{scRepet.school}}">
                      </div><!--End col-md-2 col-sm-6 col-xs-12 (First Col)-->
                      <div class="col-md-2 col-sm-6 col-xs-12">
                                <md-input-container class="md-block" flex-gt-sm>
                                  <label>Class<span class="reqired">*</span></label>
	                                <md-select ng-model="scRepet.class" required>
	                                  <md-option ng-repeat="class in classData[$parent.$index]" ng-blur="getClassSectionData(class,$parent.$index);">{{class}}</md-option>
	                                </md-select>
                                </md-input-container>
                                <input type="hidden" name="class[]" value="{{scRepet.class}}">
                      </div><!--End col-md-2 col-sm-6 col-xs-12 (Second Col)-->
                      <div class="col-md-2 col-sm-6 col-xs-12">
                                <md-input-container class="md-block" flex-gt-sm>
                                  <label>Section<span class="reqired">*</span></label>
	                                <md-select ng-model="scRepet.section" required>
	                                  <md-option ng-repeat="section in classSectionData[$parent.$index]" ng-blur="getClassSectionStudentData(scRepet.class,section,$parent.$index);">{{section}}</md-option>
	                                </md-select>
                                </md-input-container>
                                <input type="hidden" name="section[]" value="{{scRepet.section}}">  
                      </div><!--End col-md-2 col-sm-6 col-xs-12 (Thired Col)-->
                      <div class="col-md-2 col-sm-6 col-xs-12">
                                <md-input-container class="md-block" flex-gt-sm>
                                  <label>Student Name<span class="reqired">*</span></label>
	                                <md-select ng-model="scRepet.studentName" required>
	                                  <md-option ng-repeat="sName in studentList[$parent.$index]" ng-blur="getstudentRegNo(sName.regNo,$parent.$index);">{{sName.name}}</md-option>
	                                </md-select>
                                </md-input-container>
                                <input type="hidden" name="studentName[]" value="{{scRepet.studentName}}">
                      </div><!--End col-md-2 col-sm-6 col-xs-12 (Forth Col)-->  
                      <div class="col-md-2 col-sm-6 col-xs-12">
                                <md-input-container class="md-block" flex-gt-sm>
                                  <label>Student Reg No.<span class="reqired">*</span></label>
                                  <input md-maxlength="30" required name="stuRegNo[]" ng-model="stuRegNo[$index]" readonly/>
                                </md-input-container>
                      </div><!--End col-md-2 col-sm-6 col-xs-12 (fifth Col)-->  
                      <div class="col-md-2 col-sm-6 col-xs-12" style="padding-left:50px">
                      		<br/><br/>
								<button class="btn" type="button" ng-show="!$first" ng-click="removeElement(schoolDataRepeat,$index); removeStuRegNoIndex($index);" style="border:0px solid #999"><i class="fa fa-minus-square"></i></button>
								<button class="btn" type="button" ng-show="$last" ng-click="addMoreElement(schoolDataRepeat);" style="border:0px solid #999"><i class="fa fa-plus-square"></i></button>
                      </div><!--End col-md-2 col-sm-6 col-xs-12 (sixth Col)-->  
                    </div><!--End Main Row Class-->
                    <!--/Form second Row-->
                    </span><!--/End Ng-repeat for School Data repeat-->
            </div><!--/End first Image section with class-->   


    <div class="teacherFormPalat">
	  <h2>Contect Details</h2>
	  <hr style="border:1px dotted #d8d8d8"/>            
            	
        <!--Form Phone No Row-->
        <div class="row">

          <span ng-repeat="pn in phoneNo">
            <div class="col-md-4 col-sm-6 col-xs-12">
              <table border="0" width="100%">
                <tr>
                  <td width="70%">
                    
                    <md-input-container class="md-block" flex-gt-sm>
                      <label>Phone No.</label>
                      <input name="phoneNo[]" md-maxlength="12" placeholder="### - ########" ng-pattern="/^[0-9]{3}-[0-9]{8}$/" ng-model="pn.phoneNo" required/>
                    </md-input-container>              

                   </td>
                  <td width="15%">
                      <button class="btn" type="button" ng-show="!$first" ng-click="removeElement(phoneNo,$index)" style="border:0px solid #999"><i class="fa fa-minus-square"></i></button>                    
                  </td>
                  <td width="15%">
                    <button class="btn" type="button" ng-show="$last" ng-click="addMoreElement(phoneNo);" style="border:0px solid #999"><i class="fa fa-plus-square"></i></button>
                  </td>
                </tr>
              </table>

            </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
            </span>
          </div><!--End Main Row Class-->
          <!--/Form Phone Row-->



        <!--Form Mobile No Row-->
        <div class="row">
          <span ng-repeat="mob in MobNo">
            <div class="col-md-4 col-sm-6 col-xs-12">
              <table border="0" width="100%">
                <tr>
                  <td width="70%">
                    
                    <md-input-container class="md-block" flex-gt-sm>
                      <label>Mobile No.</label>
                      <input name="mobNo[]" md-maxlength="12" ng-model="mob.mobNo" placeholder="#### - #######" required md-maxlength="12" ng-pattern="/^[0-9]{4}-[0-9]{7}$/" required/>
                    </md-input-container>              

                   </td>
                  <td width="15%">
                      <button class="btn" type="button" ng-show="!$first" ng-click="removeElement(MobNo,$index)" style="border:0px solid #999"><i class="fa fa-minus-square"></i></button>                    
                  </td>
                  <td width="15%">
                    <button class="btn" type="button" ng-show="$last" ng-click="addMoreElement(MobNo);" style="border:0px solid #999"><i class="fa fa-plus-square"></i></button>
                  </td>
                </tr>
              </table>

            </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
            </span>
          </div><!--End Main Row Class-->
          <!--/Form Mobile Row-->



        <!--Form Mobile No Row-->
        <div class="row">
          <span ng-repeat="em in email">
            <div class="col-md-4 col-sm-6 col-xs-12">
              <table border="0" width="100%">
                <tr>
                  <td width="70%">
                    
                    <md-input-container class="md-block" flex-gt-sm>
                      <label>Email</label>
                      <input type="email" name="emails[]" md-maxlength="30" ng-model="em.emails" required/>
                    </md-input-container>              

                   </td>
                  <td width="15%">
                      <button class="btn" type="button" ng-show="!$first" ng-click="removeElement(email,$index)" style="border:0px solid #999"><i class="fa fa-minus-square"></i></button>                    
                  </td>
                  <td width="15%">
                    <button class="btn" type="button" ng-show="$last" ng-click="addMoreElement(email);" style="border:0px solid #999"><i class="fa fa-plus-square"></i></button>
                  </td>
                </tr>
              </table>

            </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
            </span>
          </div><!--End Main Row Class-->
          <!--/Form Mobile Row-->
</div><!--End Contect Details-->



<!--=== User Account Section===-->
<div class="teacherFormPalat">

  <h2>User Account</h2>
  <hr style="border:1px dotted #d8d8d8"/>

          
        
          <div class="row">
            <div class="col-md-4 col-sm-4 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Username (Email Id)<span class="reqired">*</span></label>
                        <input type="email" md-maxlength="30" required ng-change="checkEmail();" name="userEmailId" ng-model="userEmail"/>
                      </md-input-container>
                      <span style="color:red;font-size:12px;"><i>{{emailError}}</i></span>
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->
            <div class="col-md-4 col-sm-4 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Password<span class="reqired">*</span></label>
                        <input type="password" md-maxlength="20" required name="userPassword" ng-model="userPass"/>
                      </md-input-container>

                    <span ng-if="(userPass.length < 6)" style="color:red;font-size:12px;"><i>Please insert at least 6 characters | </i></span>
                    <span ng-show="msg" ng-if="!(userPass == cUserPass)" style="color:red;font-size:12px;"><i>Password did not match </i></span>

            </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
             <div class="col-md-4 col-sm-4 col-xs-12" style="border:0px solid red">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Confirm Password<span class="reqired">*</span></label>
                        <input type="password" md-maxlength="20" required name="cUserPassword" ng-focus="msg=true" ng-model="cUserPass"/>
                      </md-input-container>
                      <input type="hidden" name="accountSet" value="true">
            </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
          </div><!--End Row-->

</div><!--=== User Account Section===-->




          <hr/>
          <input type="submit" name="addParentSubmit" class="btn btn-primary" ng-disabled="!(userPass.length >= 6) || !(userPass == cUserPass) || !(emailValid == 'true') || userForm.$invalid" style="float:right">
          <br/><br/><br/>

          </form>
