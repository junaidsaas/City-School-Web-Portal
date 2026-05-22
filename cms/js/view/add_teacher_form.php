 <?php error_reporting(E_ERROR | E_PARSE); session_start();
    if($_SESSION['ct_tea_seccess'] == "success"){
      echo "<span ng-init='getSuccessMsg();'></span>";
      $_SESSION['ct_tea_seccess'] = "none";
    }
 ?>


<style type="text/css">

.sapratorHr{
  border: 1px dashed rgba(221, 221, 221, 0.42);
  margin:0px;
}
md-datepicker {
    white-space: nowrap;
    margin: 0px;
    padding: 0px;
    top: 12px;
    left: -23px;
    position: absolute;
}
.left_col{
  height:2400px;
}

</style>


              <!--Top Heading out of Row Class-->
              <h1 style="margin-top:65px;color:#7387a8">Teachers form</h1>
              <hr/>
              <!--/Top Heading out of Row Class-->

     

<form name="userForm" method="POST" action="../config/addTeacher.php" enctype="multipart/form-data">

<!--=== Teacher Personal Information Section===-->
<div class="teacherFormPalat">

  <h2>Teacher Details</h2>
  <hr style="border:1px dotted #d8d8d8"/>

<div class="row" style="border-bottom:0px dotted #c5c5c5">
  <div class="col-md-2 col-sm-2 col-xs-12">
              <div style="border:1px dashed #999;border-bottom:none;height:160px;">
                <img id="showSelectedImage" src="../img/user-icon.jpg" alt="image type error" style="width:100%;height:100%;"/>              
              </div>
              <input type="file" name="uploadPic" id="selectedFile" onchange="readImage(this);" style="display: none;" />
              <input type="button" class="btn" value="Upload Image" onclick="document.getElementById('selectedFile').click();" style="width:100%;"/>    
  </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
  <div class="col-md-10 col-sm-10 col-xs-12">
    
    
    <!--Row 1 of Side Image-->
    <div class="row">
      <div class="col-md-4 col-sm-6 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Employee No <span class="reqired">*</span></label>
                        <input md-maxlength="9" required name="teacherEmpNo" ng-model="user.empNo" />
                        <div ng-messages="userForm.empNo.$error" ng-if="!showHints">
                          <div ng-message="required">Name is required.</div>
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
                      </md-input-container>        
      </div><!--End Col-md-4 inner-->
      <div class="col-md-4 col-sm-6 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Teacher Name <span class="reqired">*</span></label>
                        <input md-maxlength="30" required name="teacherName" ng-model="user.name" />
                        <div ng-messages="userForm.name.$error" ng-if="!showHints">
                          <div ng-message="required">Name is required.</div>
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
                      </md-input-container>        
      </div><!--End Col-md-4 inner-->
      <div class="col-md-4 col-sm-6 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Father's Name <span class="reqired">*</span></label>
                        <input md-maxlength="30" required name="teacherfname" ng-model="user.fname" />
                        <div ng-messages="userForm.fname.$error" ng-if="!showHints">
                          <div ng-message="required">Name is required.</div>
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
                      </md-input-container>        
      </div><!--End Col-md-4 inner-->
    </div><!---End Inner Row-->
    <!--/End Row 1 of Side Image-->


    <!--Row 2 of Side Image-->
    <div class="row">
      <div class="col-md-4 col-sm-6 col-xs-12">

                    <md-input-container class="md-block" flex-gt-sm>
                    <label>Role <span class="reqired">*</span></label>
                    <md-select ng-model="user.role" required>
                      <md-option>Subject Teacher</md-option>
                      <md-option>Class Teacher</md-option>
                      <md-option>Subject Head</md-option>
                      <md-option>Subject Head + Class Teacher</md-option>
                    </md-select>
                    </md-input-container>
                    <input type="hidden" required name="role" value="{{user.role}}" />
                        
                        <div ng-messages="userForm.role.$error" ng-if="!showHints">
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
                      
      </div><!--End Col-md-4 inner-->
      <div class="col-md-4 col-sm-6 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>NIC # <span class="reqired">*</span></label>
                        <input name="nicNo" placeholder="##### - ####### - #" ng-model="user.nicNo" required md-maxlength="15"/>
                         <div ng-messages="userForm.nicNo.$error" ng-if="!showHints">
                          <div ng-message="pattern">##### - ####### - # Please enter a valid Mobile No.</div>
                        </div>
                      </md-input-container> 
      </div><!--End Col-md-4 inner-->
      <div class="col-md-4 col-sm-6 col-xs-12">
                <br/>
                <md-datepicker ng-model="user.dateOfBirth" md-placeholder="Date of birth *" md-open-on-focus required></md-datepicker>
                <input type="hidden" name="dateOfBirth" value="{{user.dateOfBirth | date:'dd-MM-yyyy' }}">
                <br/><br/><br/>
      </div><!--End Col-md-4 inner-->
    </div><!---End Inner Row-->
    <!--/End Row 2 of Side Image-->    

  </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->


  </div><!--/End main Row-->


</div><!--=== /Teacher Personal Information Section===-->







  <!--=== Classes and Sections Section===-->
<div class="teacherFormPalat">

  <h2>Classes and Sections</h2>
  <hr style="border:1px dotted #d8d8d8"/>
        
          <!--Whole Class Row in NG-REPEAT-->
          <span ng-repeat="cRow in classRow">
          <!--Form Third Row-->
          <div class="row">
            <div class="col-md-2 col-sm-3 col-xs-12">

                    
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>School <span class="reqired">*</span></label>
                          <md-select ng-model="cRow.school" required>
                            <md-option ng-repeat="schoolDt in schoolData" ng-blur="getClassValue(schoolDt,$parent.$index)">{{schoolDt}}</md-option>
                          </md-select>
                      </md-input-container>
                    <input type="hidden" name="school[]" value="{{cRow.school}}">


            </div><!--End col-md-2 col-sm-6 col-xs-12 (Forth Col)-->            
             <div class="col-md-2 col-sm-3 col-xs-12">
                    
                    
                    <md-input-container class="md-block" flex-gt-sm>
                      <label>Class <span class="reqired">*</span></label>
                        <md-select ng-model="cRow.class" required>
                          <md-option ng-repeat="classNo in classData[$index]" ng-blur="getSectionValue(classNo,$parent.$index);">{{classNo}}</md-option>
                        </md-select>
                    </md-input-container>
                    <input type="hidden" name="class[]" required value="{{cRow.class}}">


            </div><!--End col-md-2 col-sm-6 col-xs-12 (First Col)-->
            
            <div class="col-md-4 col-sm-6 col-xs-12">

                              <span class="reqired">*</span>
                              e.g. <span ng-repeat="sec in sectionChipItems[$index]" style="display:inline-block;font-size:11px;margin:0px 5px"><I>{{sec}}</I></span>   

                              <md-chips ng-model="sectionChipArray[$index]" md-autocomplete-snap required  my-enter="check(sectionChipArray[$index],sectionChipItems[$index],$index);" >
                                  <md-autocomplete
                                          md-autofocus="false"
                                          md-min-length="0"
                                          md-search-text="searchText"
                                          md-items="item in sectionChipItems[$parent.$index]"
                                          placeholder="Press Enter to Add Section *"
                                          >
                                      <md-item-template required>{{item}}</md-item-template>
                                  </md-autocomplete>
                              </md-chips>
                              <input type="hidden" name="section[]" required value="{{sectionChipArray[$index]}}">

            </div><!--End col-md-4 col-sm-6 col-xs-12 (Second Col)-->

            <div class="col-md-2 col-sm-6 col-xs-12">

                    <md-input-container class="md-block" flex-gt-sm>
                      <label>Subject <span class="reqired">*</span></label>
                        <md-select ng-model="cRow.subject" required>
                          <md-option ng-repeat="sub in subjData[$index]">{{sub}}</md-option>
                        </md-select>
                    </md-input-container>
                    <input type="hidden" name="subject[]" required value="{{cRow.subject}}">

            </div><!--End col-md-2 col-sm-6 col-xs-12 (Second Col)-->

            <div class="col-md-2 col-sm-6 col-xs-12">
              
              <button class="btn" type="button" ng-show="!$first" ng-click="removeClassRow($index);" style="border:0px solid #999"><i class="fa fa-minus-square"></i></button>
              <button class="btn" type="button" ng-show="$last" ng-click="addNewClassRow();" style="border:0px solid #999"><i class="fa fa-plus-square"></i></button>
              
            </div><!--End col-md-8 col-sm-6 col-xs-12 (Second Col)-->
          </div><!--End Main Row Class-->
          <!--/Form Third Row-->
<hr class="sapratorHr">
          </span>
          <!--/Whole Class Row in NG-REPEAT-->





          <!--Form Forth Row-->
          <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Permanent Address <span class="reqired">*</span></label>
                        <input md-maxlength="200" required name="perAddress" ng-model="user.perAddress" />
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
                        <label>Current Address <span class="reqired">*</span></label>
                        <input md-maxlength="200" required name="curAddress" ng-model="user.curAddress" />
                        <div ng-messages="userForm.curAddress.$error" ng-if="!showHints">
                          <div ng-message="md-maxlength">The name has to be less than 150 characters long.</div>
                        </div>
                      </md-input-container>              
            </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
          </div><!--End Main Row Class-->
          <!--/Form Fifth Row-->

</div><!--=== Classes and Sections Section===-->







<!--=== Contact Information Section===-->
<div class="teacherFormPalat">

  <h2>Contact Information</h2>
  <hr style="border:1px dotted #d8d8d8"/>

         <div class="row">
          <span ng-repeat="emailRep in email">
            <div class="col-md-3 col-sm-6 col-xs-12">
              <table border="0" width="100%">
                <tr>
                  <td width="70%">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label style="font-size:14px;">Email Address <span class="reqired">*</span></label>
                        <input name="email[]" ng-model="emailRep.email" required minlength="10" maxlength="100" ng-pattern="/^.+@.+\..+$/" />
                        <div ng-messages="userForm.id.$error" ng-hide="showHints">
                          <div ng-message-exp="['required', 'minlength', 'maxlength', 'pattern']">
                            Pleace insert valid email address
                          </div>
                        </div>
                      </md-input-container>                                  
                  </td>
                  <td width="15%">
                      <button class="btn" type="button" ng-show="!$first" ng-click="removeElement(email,$index)" style="border:0px solid #999;"><i class="fa fa-minus-square"></i></button>                    
                  </td>
                  <td width="15%">
                      <button class="btn" type="button" ng-show="$last" ng-click="addMoreElement(email);" style="border:0px solid #999"><i class="fa fa-plus-square"></i></button>                    
                  </td>
                </tr>
              </table>
                <br/><br/>
            </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
            </span>
          </div><!--End Main Row Class-->
          <!--/Form Third Row-->

<hr class="sapratorHr">
<br/>

          <!--Form Forth Row-->
          <div class="row">
              <span ng-repeat="phoRep in phoNo">
              <div class="col-md-3 col-sm-6 col-xs-12">
              <table border="0" width="100%">
                <tr>
                  <td width="70%">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Phone No.</label>
                        <input name="phone[]" placeholder="### - ########" ng-model="phoRep.phone" md-maxlength="12" ng-pattern="/^[0-9]{3}-[0-9]{8}$/" />
                         <div ng-messages="userForm.phone.$error" ng-if="!showHints">
                          <div ng-message="pattern">### - ######## - Please enter a valid Mobile No.</div>
                        </div>
                      </md-input-container>   
                  </td>
                  <td width="15%">
                      <button class="btn" type="button" ng-show="!$first" ng-click="removeElement(phoNo,$index)" style="border:0px solid #999"><i class="fa fa-minus-square"></i></button>                    
                  </td>
                  <td width="15%">
                      <button class="btn" type="button" ng-show="$last" ng-click="addMoreElement(phoNo);" style="border:0px solid #999"><i class="fa fa-plus-square"></i></button>
                  </td>
                </tr>
              </table>
                </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
              </span>                         
          </div><!--End Main Row Class-->
          <!--/Form Forth Row-->

<hr class="sapratorHr">
<br/>
          <!--Form Forth Row-->
          <div class="row">
              <span ng-repeat="mobRep in mobNo">
              <div class="col-md-3 col-sm-6 col-xs-12">
                  <table border="0" width="100%">
                    <tr>
                      <td width="70%">
                          <md-input-container class="md-block" flex-gt-sm>
                            <label>Mobile No. <span class="reqired">*</span></label>
                            <input name="mobile[]" placeholder="#### - #######" ng-model="mobRep.mobile" required md-maxlength="12" ng-pattern="/^[0-9]{4}-[0-9]{7}$/" />
                             <div ng-messages="userForm.mobile.$error" ng-if="!showHints">
                              <div ng-message="pattern">#### - ####### - Please enter a valid Mobile No.</div>
                            </div>
                          </md-input-container>   
                      </td>
                      <td width="15%">
                          <button class="btn" type="button" ng-show="!$first" ng-click="removeElement(mobNo,$index)" style="border:0px solid #999"><i class="fa fa-minus-square"></i></button>                    
                      </td>
                      <td width="15%">
                        <button class="btn" type="button" ng-show="$last" ng-click="addMoreElement(mobNo);" style="border:0px solid #999"><i class="fa fa-plus-square"></i></button>
                      </td>
                    </tr>
                  </table>
                </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
              </span>                         
          </div><!--End Main Row Class-->
          <!--/Form Forth Row-->                    
</div><!--=== Contact Information Section===-->





<!--=== Qualification Section===-->
<div class="teacherFormPalat">

  <h2>Education</h2>
  <hr style="border:1px dotted #d8d8d8"/>

        <!--Form Second Row-->
        <span ng-repeat="qua in qualificationData">
          <div class="row">
            <div class="col-md-4 col-sm-6 col-xs-12">

                    <md-input-container class="md-block" flex-gt-sm>
                      <label>Last Degree Level <span class="reqired">*</span></label>
                        <md-select ng-model="qua.lastDegLevel" required>
                            <md-option>High-School (Matric, A-Levels, GCSE)</md-option>
                            <md-option>Intermediate ( 2-year college)</md-option>
                            <md-option>Bachelors (4 -year college)</md-option>
                            <md-option>Masters (Post Graduate)</md-option>
                            <md-option>Phd (Doctorate)</md-option>
                            <md-option>Other</md-option>
                        </md-select>
                    </md-input-container>
                    <input type="hidden" name="lastDegreeLevel[]" required value="{{qua.lastDegLevel}}">


            </div><!--End col-md-3 col-sm-6 col-xs-12 (Forth Col)-->  
            <div class="col-md-4 col-sm-6 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Last Degree Title <span class="reqired">*</span></label>
                        <input md-maxlength="30" required name="lastDegreeTitle[]" ng-model="qua.level" />
                        <div ng-messages="userForm.level.$error" ng-if="!showHints">
                          <div ng-message="required">Name is required.</div>
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
                      </md-input-container>              
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->
            <div class="col-md-4 col-sm-6 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Major Subjects (Separated by comma) <span class="reqired">*</span></label>
                        <input md-maxlength="30" required name="majorSub[]" ng-model="qua.majorSub" />
                        <div ng-messages="userForm.majorSub.$error" ng-if="!showHints">
                          <div ng-message="required">Name is required.</div>
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
                      </md-input-container>              
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Educational Institute <span class="reqired">*</span></label>
                        <input md-maxlength="30" required name="eduIns[]" ng-model="qua.eduIns" />
                        <div ng-messages="userForm.majorSub.$error" ng-if="!showHints">
                          <div ng-message="required">Name is required.</div>
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
                      </md-input-container>              
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->            
             <div class="col-md-2 col-sm-3 col-xs-12">
                    <md-input-container class="md-block" flex-gt-sm>
                      <label>Year of Completion <span class="reqired">*</span></label>
                        <md-select ng-model="qua.yearOfCom" required>
                              <?php
                                for($i=(date("Y")-40);$i<=date("Y");$i++){
                                  echo "<md-option>".$i."</md-option>";
                                }
                              ?>
                        </md-select>
                    </md-input-container>
                    <input type="hidden" name="yearOfCom[]" required value="{{qua.yearOfCom}}"> 
            </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
            <div class="col-md-2 col-sm-3 col-xs-12">
                    <md-input-container class="md-block" flex-gt-sm>
                      <label>Result In <span class="reqired">*</span></label>
                        <md-select ng-model="qua.result" required>
                            <md-option>GPA</md-option>
                            <md-option>Grade</md-option>
                            <md-option>Percentage</md-option>
                        </md-select>
                    </md-input-container>
                    <input type="hidden" name="result[]" required value="{{qua.result}}"> 
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->
            <div class="col-md-2 col-sm-3 col-xs-12">
                    

                    <md-input-container class="md-block" ng-if="qua.result == 'GPA'" flex-gt-sm >
                      <label>GPA Out Of</label>
                        <md-select ng-model="qua.gpa_rank" required>
                          <md-option>4</md-option>
                          <md-option>5</md-option>
                        </md-select>
                    </md-input-container>
                    <input type="hidden" name="gpa_rank[]" required value="{{qua.gpa_rank}}"> 

                    <md-input-container class="md-block" ng-if="qua.result == 'Grade'" flex-gt-sm >
                      <label>Select Grade</label>
                        <md-select ng-model="qua.selGrade" required>
                          <md-option>A+</md-option>
                          <md-option>A</md-option>
                          <md-option>B+</md-option>
                          <md-option>B</md-option>
                          <md-option>C+</md-option>
                          <md-option>C</md-option>
                          <md-option>D+</md-option>
                          <md-option>D</md-option>
                        </md-select>
                    </md-input-container>
                    <input type="hidden" name="selGrade[]" required value="{{qua.selGrade}}"> 

                    <md-input-container class="md-block" ng-if="qua.result == 'Percentage'" flex-gt-sm >
                      <label>Select Percentage</label>
                        <md-select ng-model="qua.percent" required>
                            <?php 
                              for($i=40; $i<=100; $i++){
                                echo "<md-option>".$i."</md-option>";
                              }
                            ?>
                        </md-select>
                    </md-input-container>
                    <input type="hidden" name="percent[]" required value="{{qua.percent}}"> 


            </div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->            
            <div class="col-md-2 col-sm-3 col-xs-12">

                    <md-input-container class="md-block" ng-if="(qua.gpa_rank == '4')  && (qua.result == 'GPA')" flex-gt-sm >
                      <label>Select GPA</label>
                        <md-select ng-model="qua.gpa_4" required>
                            <?php 
                              for($i=1.0; $i<=4.1; $i = $i + 0.1){
                                echo "<md-option>".number_format($i,1)."</md-option>";
                              }
                            ?>
                        </md-select>
                    </md-input-container>
                    <input type="hidden" name="gpa_4[]" required value="{{qua.gpa_4}}">


                    <md-input-container class="md-block" ng-if="(qua.gpa_rank == '5')  && (qua.result == 'GPA')" flex-gt-sm >
                      <label>Select GPA</label>
                        <md-select ng-model="qua.gpa_5" required>
                              <?php 
                                for($i=1.0; $i<=5.0; $i = $i + 0.1){
                                  echo "<md-option>".number_format($i,1)."</md-option>";
                                }
                              ?>
                        </md-select>
                    </md-input-container>
                    <input type="hidden" name="gpa_5[]" required value="{{qua.gpa_5}}">

            </div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->            
            <div class="col-md-1 col-sm-12 col-xs-12">
                
                <button class="btn" type="button" ng-show="!$first" ng-click="removeElement(qualificationData,$index)" style="border:0px solid #999"><i class="fa fa-minus-square"></i></button>                    
                <button class="btn" type="button" ng-show="$last" ng-click="addMoreElement(qualificationData);" style="border:0px solid #999"><i class="fa fa-plus-square"></i></button>

            </div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->

          </div><!--End Main Row Class-->      
          <hr class="sapratorHr" style="margin-bottom:10px">    
          </span>
          <!--/Form Second Row-->

</div><!--=== Qualification Section===-->










<!--=== Employment History Section===-->
<div class="teacherFormPalat">

  <h2>Employment History</h2>
  <hr style="border:1px dotted #d8d8d8"/>

          <!--Form Third Row-->
        <span ng-repeat="empHis in empHistoryData" >
          <div class="row">
            <div class="col-md-3 col-sm-9 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Employer Name <span class="reqired">*</span></label>
                        <input md-maxlength="30" required name="emperName[]" ng-model="empHis.emperName" />
                        <div ng-messages="userForm.emperName.$error" ng-if="!showHints">
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
                      </md-input-container>
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->
            <div class="col-md-3 col-sm-6 col-xs-12">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Designation <span class="reqired">*</span></label>
                        <input md-maxlength="30" required name="desig[]" ng-model="empHis.desig" />
                        <div ng-messages="userForm.desig.$error" ng-if="!showHints">
                          <div ng-message="required">Name is required.</div>
                          <div ng-message="md-maxlength">The name has to be less than 30 characters long.</div>
                        </div>
                      </md-input-container>              
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
             <div class="col-md-2 col-sm-6 col-xs-12" style="border:0px solid red">
                <br/>
                <md-datepicker ng-model="empHis.joiDate" md-placeholder="Joining Date" md-open-on-focus></md-datepicker>
                <input type="hidden" name="joiningDate[]" value="{{empHis.joiDate | date:'dd-MM-yyyy' }}">
                <br/><br/><br/>
            </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
            <div class="col-md-2 col-sm-6 col-xs-12" style="border:0px solid red">
                <br/>
                <md-datepicker ng-model="empHis.levDate" md-placeholder="Leaving Date" md-open-on-focus></md-datepicker>
                <input type="hidden" name="leavingDate[]" value="{{empHis.levDate | date:'dd-MM-yyyy' }}">
                <br/><br/><br/>
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->
            <div class="col-md-2 col-sm-6 col-xs-12" style="border:0px solid red">
                <br/>
                <button class="btn" type="button" ng-show="!$first" ng-click="removeElement(empHistoryData,$index)" style="border:0px solid #999"><i class="fa fa-minus-square"></i></button>                    
                <button class="btn" type="button" ng-show="$last" ng-click="addMoreElement(empHistoryData);" style="border:0px solid #999"><i class="fa fa-plus-square"></i></button>

            </div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->

          </div><!--End Main Row Class-->          
          
          <md-input-container class="md-block">
            <label>Reason <span class="reqired">*</span></label>
            <textarea name="reason[]" ng-model="empHis.reason" md-maxlength="150" rows="2" md-select-on-focus></textarea>
          </md-input-container>

          <hr class="sapratorHr" style="margin-bottom:10px">   
          
          </span><!--/End Repeating Span-->

</div><!--=== Employment History Section===-->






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
          <input type="submit" name="addTeacher_form_submit" ng-disabled="!(userPass.length >= 6) || !(userPass == cUserPass) || !(emailValid == 'true') || userForm.$invalid" class="btn btn-primary" style="float:right">
          <br/><br/><br/>

          </form>

















<!--
<div layout="column" ng-cloak="" class="chipsdemoContactChips">

  <md-content class="md-padding autocomplete" layout="column">
    <md-contact-chips ng-model="contacts" md-contacts="querySearch($query)" md-contact-name="name"  md-contact-email="email" md-require-match="true" md-highlight-flags="i" filter-selected="ctrl.filterSelected" placeholder="To">
    </md-contact-chips>


  </md-content>
</div>
-->

