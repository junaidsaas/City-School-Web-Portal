<?php
	
	include "../../../includes/connection.php";
	include "../../../includes/function_PHP.php";
	
	$id = $_GET['id'];

	$sql = "SELECT * FROM $studentInfo WHERE id = '$id'";
	$result = mysqli_query($conn, $sql);
	$row = mysqli_fetch_assoc($result);

	//$nameOfSib = getDataInArray($row['nameOfSibPAF'],'=>');
	//$email = getDataInArray($row['emails'],'=>');
	//$mobileNos = getDataInArray($row['mobileNos'],'=>');
?>

<span ng-init="setValues('<?php echo $row['class'];?>','<?php echo $row['section'];?>','<?php echo $row['school'];?>')"></span>
<span ng-init="getSectionValue('<?php echo $row['class'];?>')"></span>
<span ng-init="getClassValue('<?php echo $row['school'];?>')"></span>
<span ng-init="convertToArray('<?php echo $row['nameOfSibPAF'];?>','<?php echo $row['emails'];?>','<?php echo $row['mobileNos'];?>')"></span>


<link href="styles/dialog.css" rel="stylesheet" >
<style type="text/css">
	#confirmDialog{
		width:800px;
    height:500px;
    text-align:left;
	}
	label{
		font-size:12px;
	}
</style>


	<md-toolbar>
      <div class="md-toolbar-tools" style="background:#757575">
        <h2>Student Edit Form</h2>
        <span flex></span>
        <md-button class="md-icon-button" ng-click="cancel()" aria-label="Settings">
         <span class="glyphicon glyphicon-remove-sign"></span>
        </md-button>
      </div>
    </md-toolbar>

<div id="confirmDialog" style="padding:5px 5px;">
<form name="userForm" method="POST" action="config/updateStudent.php?id=<?php echo $id;?>" enctype="multipart/form-data" style="background:#fbfbfb;padding:20px; ">

	<div class="row">
		<div class="col-md-2 col-sm-2 col-xs-12">
			
				<div style="border:1px dashed #999;border-bottom:none;height:100px;">
	        		<?php if($row['stuImage'] == ""){?>
	        			<img id="showSelectedImage" src="img/user-icon.jpg" alt="image type error" style="width:100%;height:100%;"/>              
	    			<?php }else{?>
	    				<img id="showSelectedImage" src="uploads/<?php echo $row['stuImage'];?>"  style="width:100%;height:100%;">
	    			<?php }?>
				</div>
				<input type="file" name="uploadPic" id="selectedFile" onchange="readImage(this);" style="display: none;" />
				<input type="button" class="btn" value="Upload Image" onclick="document.getElementById('selectedFile').click();" style="width:100%;"/>


		</div><!--End Class col-md-2-->
		<div class="col-md-10 col-sm-10 col-xs-12">
				
				<div class="row">
					

					<div class="col-md-3 col-sm-6 col-xs-12">
						<label>Registraion No. <span class="reqired">*</span></label>
						<input type="text" name="regNo" placeholder="Registration No." value="<?php echo $row['regNo']?>" class="form-control" required>
					</div><!--End inner col-md-3-->
					<div class="col-md-3 col-sm-6 col-xs-12">
						<label>Student Name: <span class="reqired">*</span></label>
						<input type="text" name="studentName" placeholder="Student Name" value="<?php echo $row['name']?>" class="form-control" required>
					</div><!--End inner col-md-3-->
					<div class="col-md-3 col-sm-6 col-xs-12">
						<label>Father's Name: <span class="reqired">*</span></label>
						<input type="text" name="studentFatherName" placeholder="Father Name" value="<?php echo $row['fname']?>" class="form-control" required>
					</div><!--End inner col-md-3-->
					<div class="col-md-3 col-sm-6 col-xs-12">
						<label>Gender <span class="reqired">*</span></label>
						<select name="gender" class="form-control" required>
							<?php
								$selected = $row['gender'];
								$options  = ["Male","Female"];
								    foreach($options as $option){
							    		if($selected == $option){
							            	echo "<option selected='selected' value='$option'>$option</option>" ;
							        	}else{
							            	echo "<option value='$option'>$option</option>" ;
							        	}// End condition
								    }// End foreach
							?>
						</select>
					</div><!--End inner col-md-3-->

					<br/><br/><br/><br/>

          <div class="col-md-3 col-sm-6 col-xs-12">
              <md-input-container class="md-block" flex-gt-sm>
              <label>School <span class="reqired">*</span></label>
                <md-select ng-model="school" required>
                  <md-option ng-repeat="schoolDt in schoolData" ng-blur="getClassValue(schoolDt)">{{schoolDt}}</md-option>
                </md-select>
            </md-input-container>
            <input type="hidden" name="school" required value="{{school}}">
          </div><!--End inner col-md-3-->
          
					<div class="col-md-3 col-sm-6 col-xs-12">
                                <md-input-container class="md-block" flex-gt-sm>
                                  <label>Class <span class="reqired">*</span></label>
                                    <md-select ng-model="stuClass" required>
                                      <md-option ng-repeat="classNo in classData" ng-blur="getSectionValue(classNo)">{{classNo}}</md-option>
                                    </md-select>
                                </md-input-container>
                                <input type="hidden" name="class" required value="{{stuClass}}">
					</div><!--End inner col-md-3-->
					<div class="col-md-3 col-sm-6 col-xs-12">
						<label>Section <span class="reqired">*</span></label>
						<select name="classSection" class="form-control" ng-model="stuSec" required>
							<option ng-repeat="classSec in classSectionData">{{classSec}}</option>
						</select>
					</div><!--End inner col-md-3-->
					<div class="col-md-3 col-sm-6 col-xs-12">
						<label>Class / Section of Sibling</label>
						<input type="text" name="classSibling" placeholder="Class / Section of Sibling" value="<?php echo $row['classSecSib']?>" class="form-control">						
					</div><!--End inner col-md-3-->
				</div><!--End inner Row-->
		</div><!--End Class col-md-10-->
	</div><!--End Class Row-->










<div class="row" style="border:0px solid red;">

          <span ng-repeat="nameOfSibRep in nameOfSib">
            <div class="col-md-4 col-sm-6 col-xs-12">
              <table border="0" width="100%">
                <tr>
                  <td width="95%">
                    
                    <md-input-container >
                      <label>Name of Sibling in PAF</label>
                      <input  name="nameOfSibling[]" md-maxlength="30" ng-model="nameOfSibRep.nOfSib" />
                    </md-input-container>              

                   </td>
                  <td width="5%" valign="top" style="padding-top:17px;padding-left:10px;">
                      <button class="btn" type="button" ng-show="!$first" ng-click="removeNameOfSib($index)" style="border:0px solid #999"><i class="fa fa-minus-square"></i></button>                    
                  </td>
                </tr>
              </table>

            </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
            </span>

            <div class="col-md-4 col-sm-6 col-xs-12">
                        <br/>
                        <button class="btn" type="button" ng-click="addNewNameOfSib();" style="border:0px solid #999"><i class="fa fa-plus-square"></i></button>
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->
            <div class="col-md-4 col-sm-6 col-xs-12"></div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
          </div><!--End Main Row Class-->
          <!--/Form Third Row-->



          <!--Form Third Row-->
          <div class="row" style="border:0px solid red">

          <span ng-repeat="emailRep in email">
            <div class="col-md-4 col-sm-6 col-xs-12">
              <table border="0" width="100%">
                <tr>
                  <td width="95%">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Email Address <span class="required">*</span></label>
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

            <div class="col-md-4 col-sm-6 col-xs-12">
                        <br/>
                        <button class="btn" type="button" ng-click="addNewEmail();" style="border:0px solid #999"><i class="fa fa-plus-square"></i></button>
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->
            <div class="col-md-4 col-sm-6 col-xs-12"></div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
          </div><!--End Main Row Class-->
          <!--/Form Third Row-->

          <!--Form Forth Row-->
          <div class="row" style="border:0px solid red">
              <span ng-repeat="mobRep in mobNo">
              <div class="col-md-4 col-sm-6 col-xs-12">
              <table border="0" width="100%">
                <tr>
                  <td width="95%">
                      <md-input-container class="md-block" flex-gt-sm>
                        <label>Mobile No. <span class="reqired">*</span></label>
                        <input name="mobile[]" ng-model="mobRep.mobile" required md-maxlength="12" ng-pattern="/^[0-9]{4}-[0-9]{7}$/" />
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
            <div class="col-md-4 col-sm-6 col-xs-12">
                      <br/>
                      <button class="btn" type="button" ng-click="addNewMob();" style="border:0px solid #999"><i class="fa fa-plus-square"></i></button>
            </div><!--End col-md-3 col-sm-6 col-xs-12 (Thired Col)-->
            <div class="col-md-4 col-sm-6 col-xs-12"></div><!--End col-md-3 col-sm-6 col-xs-12 (Second Col)-->            
          </div><!--End Main Row Class-->
          <!--/Form Forth Row-->          

          <hr/>
          <input type="submit" value="Update" name="addStudenUpdate" class="btn btn-primary" ng-disabled="userForm.$invalid" style="float:right">


</form>
</div>