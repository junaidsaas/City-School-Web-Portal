<?php include "../../../includes/connection.php"; ?>
<style type="text/css">
  .customTable th{
    font-size:14px;
  }
  .customTable td{
   font-size:12px; 
  }
  .stydent_log_container{
    border:1px solid #dcdcdc;
  }
</style>

    <div class="row" style="border:0px solid red">
      <div class="col-md-6 col-sm-6 col-xs-12"><h3>Users Log</h3></div>
      <div class="col-md-6 col-sm-6 col-xs-12" style="text-align:right"><button data-toggle="modal" data-target="#newUser" class="btn btn-primary">Add New User</button></div>
    </div>
    
    <hr/>





          <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12" style="border:0px solid yellow">
              


<div class="stydent_log_container">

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
              <td style="padding-top:15px;font-size:14px">Per Page</td>
            </tr>
        </table>
        

        </div>
        <div class="col-md-7">

        </div>
        <div class="col-md-3">
          <table border="0" class="table" style="margin:0px">
            <tr>
              <td style="padding-top:15px;font-size:14px">Search:</td>
              <td><input type="text" ng-model="search" ng-change="filter()" placeholder="Search" class="form-control" /></td>
            </tr>
          </table>

            
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12" ng-show="filteredItems > 0">
            <table class="table table-striped table-bordered customTable" style="margin:0px">
            <thead style="background:#e9e9ea;">
            <th>First Name&nbsp;<a ng-click="sort_by('firstName');"><i class="glyphicon glyphicon-sort"></i></a></th>
            <th>Last Name&nbsp;<a ng-click="sort_by('latName');"><i class="glyphicon glyphicon-sort"></i></a></th>
            <th>Username&nbsp;<a ng-click="sort_by('username');"><i class="glyphicon glyphicon-sort"></i></a></th>
            <th>Role&nbsp;<a ng-click="sort_by('role');"><i class="glyphicon glyphicon-sort"></i></a></th>
            <th>Edit</th>
            <th>Delete</th>
            </thead>
            <tbody style="background:#fff">
                <tr ng-repeat="data in filtered = (list | filter:search | orderBy : predicate :reverse) | startFrom:(currentPage-1)*entryLimit | limitTo:entryLimit">
                    <td>{{data.firstName}}</td>
                    <td>{{data.latName}}</td>
                    <td>{{data.username}}</td>
                    <td>{{data.role}}</td>
                    <td>
                    	<button class="btn btn-primary" data-toggle="modal" style="font-size:10px;font-weight:bold;padding:5px;" data-target="#{{data.id}}_ed">Edit</button>

								    
								<!-- Modal For New User-->
								  <div class="modal fade" id="{{data.id}}_ed" role="dialog">
								    <div class="modal-dialog modal-md">
								      <!-- Modal content-->
								      <div class="modal-content">
								        <div class="modal-header">
								          <button type="button" class="close" data-dismiss="modal">&times;</button>
								          <h4 class="modal-title">Update User</h4>
								        </div>
								        <div class="modal-body">
  								        <form action="config_cms/updateUsers.php" method="POST" class="formUSer" enctype="multipart/form-data">
        								        <div class="row">
        								                <div class="col-md-3 col-sm-12 col-xs-12">
        								                	
                                          <span ng-if="!data.user_img">
                                          <img id="showSelectedImage" src="../img/user-icon.jpg" alt="image type error" style="width:127px;height:127px;"/>
                                          </span>

                                          <span ng-if="data.user_img">
                                            <img id="showSelectedImage" src="../uploads/{{data.user_img}}" alt="image type error" style="width:127px;height:127px"/>
                                          </span>

        								              		
                                          <input type="file" name="uploadPic" id="selectedFile" onchange="readImage(this);" style="display: none;" />
        								              		<input type="button" class="btn" value="Upload Image" onclick="document.getElementById('selectedFile').click();" style="width:100%;"/>
        								                </div>
        								                <div class="col-md-9 col-sm-12 col-xs-12">
        								                                <b>First Name</b>
        								                                <input type="text" name="fname" class="form-control" placeholder="First Name" value="{{data.firstName}}" required>
        								                                <b>Last Name</b>
        								                                <input type="text" name="lname" class="form-control" placeholder="Last Name" value="{{data.latName}}" required>
        								                                <b>Role</b>
        								                                <select class="form-control" name="role" ng-model="data.role"required>
        								                                        <option value="">Select Role</option>
        								                                        <option>Parent</option>
                                                                <option>Class Teacher</option>
                                                                <option>Subject Head</option>
                                                                <option>Teacher</option>
                                                                <option>Principal</option>
                                                                <option>Vice Principal</option>
                                                                <option>Operations</option>
        								                                        <option>Administrator</option>
        								                                </select>
                                                        <input type="hidden" name="id" value="{{data.id}}">
        								                <hr style="margin:10px"/>
        								                </div>
        								                <div class="col-md-4 col-sm-12 col-xs-12"><input type="email" name="username" class="form-control" placeholder="Username" ng-model="data.username" readonly ng-change="checkEmail();" required></div>
        								                <div class="col-md-4 col-sm-12 col-xs-12"><input type="password" ng-model="pass" name="password" class="form-control" placeholder="Password" required></div>
        								                <div class="col-md-4 col-sm-12 col-xs-12"><input type="password" ng-model="re_pass" class="form-control" placeholder="Confirm Password" ng-focus="msg=true" required></div>
        								        </div><!--End Row-->

                                      <hr/>

                                      <span ng-if="(pass.length < 6)" style="color:red;font-size:12px;"><i>Please insert at least 6 characters | </i></span>
                                      <span style="color:red;font-size:12px;"><i>{{emailError}}</i></span>
                                      <span ng-show="msg" ng-if="!(pass == re_pass)" style="color:red;font-size:12px;"><i>Password did not match </i></span>

                                      <input type="submit" name="cms_addUsers" ng-disabled="!(pass.length >= 6) || !(pass == re_pass)" class="btn btn-primary" value="Update" style="float:right"/>
                              </form> <!--End form-->                                     
								        </div><!--End Body-->
								      </div>
								      
								    </div>
								  </div>
								  <!-- /Modal For New User-->



                	</td>
                    <td>
                      <button class="btn btn-danger" style="font-size:10px;font-weight:bold;padding:5px;" data-toggle="modal"  data-target="#{{data.id}}_de">Delete</button>

                        <!-- Modal For Delete POST-->
                          <div class="modal fade" id="{{data.id}}_de" role="dialog">
                            <div class="modal-dialog modal-sm">
                              <!-- Modal content-->
                              <div class="modal-content">
                                  <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    <h4 class="modal-title">Delete USer | {{data.firstName}} {{data.latName}}</h4>
                                  </div>
                                <div class="modal-body">
                                
                                  <a class="btn btn-danger" href="config_cms/deleteUsers.php?id={{data.id}}">Yes</a>
                                  <input type="button" name="cms_post" class="btn btn-primary" data-dismiss="modal" value="No"/>

                              </div><!--End Body-->
                            </div>
                              </div>
                          </div>
                          <!-- Modal For Delete POST-->

                    </td>
                </tr>
            </tbody>
            </table>
        </div>
        <div class="col-md-12" ng-show="filteredItems == 0">
            <div class="col-md-12" style="background:#e9e9ea">
                <h4>No students found</h4>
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

                  
            </div><!--End col-md-12 col-sm-12 col-xs-12 (Second Col)-->
          </div><!--End Main Row Class-->






    














        



        <!-- Modal For New User-->
  <div class="modal fade" id="newUser" role="dialog">
    <div class="modal-dialog modal-md">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">
              Add New User 
              <span ng-hide="showExistingUserDiv">| <button ng-click="showExistingUserForm();" class="btn btn-primary">Add existing record as user</button></span>
            </h4>
        </div>
        <div class="modal-body">

        <!--================== Add Existing User ===================-=-->
        <div ng-show="showExistingUserDiv">
          <form name="userForm" action="config_cms/addUsers.php?existUser=yes" method="POST" class="formUSer" enctype="multipart/form-data">
            
            <div class="row"> 
                <div class="col-md-3 col-sm-12 col-xs-12">
                    <b>Select User</b>
                    <select class="form-control" ng-model="dbTableName" name="role" required>
                            <option value="">Select User</option>
                            <option value="<?php echo $parentInfo; ?>">Parent</option>
                            <option value="<?php echo $teacherInfo; ?>">Teacher</option>
                    </select>
                  </div><!--Col-md-3-->
                  <div class="col-md-3 col-sm-12 col-xs-12">
                    <b>Type Reg No.</b>
                    <input type="text" name="regNo" ng-model="regNo" ng-change="getexistingUser(regNo,dbTableName);" class="form-control">
                  </div><!--Col-md-3-->
                  <div class="col-md-3 col-sm-12 col-xs-12"></div><!--Col-md-3-->
                  <div class="col-md-3 col-sm-12 col-xs-12">
                    <br/>
                    <button type="button" ng-show="showExistingUserDiv" ng-click="showExistingUserForm();" class="btn btn-primary">Add New User</button>
                  </div><!--Col-md-3-->                  
            </div><!--end Row-->
            <br/>
            <div class="row">
                <div class="col-md-4 col-sm-12 col-xs-12">
                  <b>First Name</b>
                  <input type="text" name="fname" class="form-control" ng-model="existUserFname" readonly/>
                </div><!--End col-md-4-->
                <div class="col-md-4 col-sm-12 col-xs-12">
                  <b>Last Name</b>
                  <input type="text" name="lname" class="form-control" ng-model="existUserLname" readonly/>                  
                </div><!--End col-md-4-->
                <div class="col-md-4 col-sm-12 col-xs-12">
                  <b>Role</b>
                  <input type="text" name="role" class="form-control" ng-model="existUserRole" readonly/>
                  <input type="hidden" name="existUserImg" class="form-control" value="{{existUserImg}}" />
                  <input type="hidden" name="refId" class="form-control" value="{{existUserId}}" />
                </div><!--End col-md-4-->
                
            </div><!--End Row-->

                <hr/>        

            <div class="row">
              
                  <div class="col-md-4 col-sm-12 col-xs-12"><input type="email" name="username" class="form-control" placeholder="Username" ng-model="inputEmail" ng-change="checkEmail();" required></div>
                  <div class="col-md-4 col-sm-12 col-xs-12"><input type="password" ng-model="pass" name="password" class="form-control" placeholder="Password" required></div>
                  <div class="col-md-4 col-sm-12 col-xs-12"><input type="password" ng-model="re_pass" class="form-control" placeholder="Confirm Password" ng-focus="msg=true" required></div>
                
            </div><!--End Row-->
             <hr/>    

                <span ng-if="(pass.length < 6)" style="color:red;font-size:12px;"><i>Please insert at least 6 characters | </i></span>
                <span style="color:red;font-size:12px;"><i>{{emailError}}</i></span>
                <span ng-show="msg" ng-if="!(pass == re_pass)" style="color:red;font-size:12px;"><i>Password did not match </i></span>

                <input type="submit" name="cms_addUsers" style="float:right" ng-disabled="(existUserFname.length > 0) != true || !(pass.length >= 6) || !(pass == re_pass) || !(emailValid == 'true') || userForm.$invalid" class="btn btn-primary" value="Add"/>
          </form>
        </div><!--End show and hide div-->
        <!--================== Add Existing User ===================-=-->


        <!--================== Add New User ===================-=-->
        <div ng-hide="showExistingUserDiv">
          <form name="userForm" action="config_cms/addUsers.php" method="POST" class="formUSer" enctype="multipart/form-data">

            <div class="row">
                  <div class="col-md-3 col-sm-12 col-xs-12">
                    <img id="showSelectedImage" src="../img/user-icon.jpg" alt="image type error" style="width:100%;height:100%;"/>              
                    <input type="file" name="uploadPic" id="selectedFile" onchange="readImage(this);" style="display: none;" />
                    <input type="button" class="btn" value="Upload Image" onclick="document.getElementById('selectedFile').click();" style="width:100%;"/>

                          
                  </div>
                  <div class="col-md-9 col-sm-12 col-xs-12">
                          
                                  <b>First Name</b>
                                  <input type="text" name="fname" class="form-control" placeholder="First Name" required>
                                  <b>Last Name</b>
                                  <input type="text" name="lname" class="form-control" placeholder="Last Name" required>
                                  <b>Role</b>
                                  <select class="form-control" name="role" required>
                                          <option value="">Select Role</option>
                                          <option>Principal</option>
                                          <option>Vice Principal</option>
                                          <option>Operations</option>
                                          <option>Administrator</option>
                                  </select>
                          
                    <hr style="margin:10px"/>
                  </div>


                    <div class="col-md-4 col-sm-12 col-xs-12"><input type="email" name="username" class="form-control" placeholder="Username" ng-model="inputEmail" ng-change="checkEmail();" required></div>
                    <div class="col-md-4 col-sm-12 col-xs-12"><input type="password" ng-model="pass" name="password" class="form-control" placeholder="Password" required></div>
                    <div class="col-md-4 col-sm-12 col-xs-12"><input type="password" ng-model="re_pass" class="form-control" placeholder="Confirm Password" ng-focus="msg=true" required></div>
                  
            </div>

                  <hr/>        

                  <span ng-if="(pass.length < 6)" style="color:red;font-size:12px;"><i>Please insert at least 6 characters | </i></span>
                  <span style="color:red;font-size:12px;"><i>{{emailError}}</i></span>
                  <span ng-show="msg" ng-if="!(pass == re_pass)" style="color:red;font-size:12px;"><i>Password did not match </i></span>

                  <input type="submit" name="cms_addUsers" style="float:right" ng-disabled="!(pass.length >= 6) || !(pass == re_pass) || !(emailValid == 'true') || userForm.$invalid" class="btn btn-primary" value="Add"/>
          </form>
        </div><!--End show and hide div-->
        <!--================== Add New User ===================-=-->

        </div><!--End Body-->
        
      </div>
      
    </div>
  </div>


