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
      <div class="col-md-6 col-sm-6 col-xs-12"><h3>Posts Log</h3></div>
      <div class="col-md-6 col-sm-6 col-xs-12" style="text-align:right"><button data-toggle="modal" data-target="#newPost" class="btn btn-primary">Add New Post</button></div>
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
            <th>Sr No.&nbsp;<a ng-click="sort_by('id');"><i class="glyphicon glyphicon-sort"></i></a></th>
            <th>Title&nbsp;<a ng-click="sort_by('title');"><i class="glyphicon glyphicon-sort"></i></a></th>
            <th>Date&nbsp;<a ng-click="sort_by('post_date');"><i class="glyphicon glyphicon-sort"></i></a></th>
            <th>Time&nbsp;<a ng-click="sort_by('post_time');"><i class="glyphicon glyphicon-sort"></i></a></th>
            <th>Status&nbsp;<a ng-click="sort_by('post_status');"><i class="glyphicon glyphicon-sort"></i></a></th>
            <th>Message&nbsp;</th>
            <th>Edit Post</th>
            <th>Delete</th>
            </thead>
            <tbody style="background:#fff">
                <tr ng-repeat="data in filtered = (list | filter:search | orderBy : predicate :reverse) | startFrom:(currentPage-1)*entryLimit | limitTo:entryLimit">
                    <td>{{data.id}}</td>
                    <td>{{data.title}}</td>
                    <td>{{data.post_date}}</td>
                    <td>{{data.post_time}}</td>
                    <td>
                      <span ng-if="data.post_status == 'Publish'" style="background: #37af07;padding: 5px 8px;border-radius: 10px;color: #fff;font-weight: bold;">{{data.post_status}}</span>
                      <span ng-if="data.post_status == 'Draft'" style="background: #0cbf9a;padding: 5px 8px;border-radius: 10px;color: #fff;font-weight: bold;">{{data.post_status}}</span>
                    </td>
                    <td>
                    	<button class="btn btn-success" style="font-size:10px;font-weight:bold;padding:5px;" data-toggle="modal" data-target="#{{data.id}}_view" >View</button>
							
							<!-- Modal For View POST-->
							  <div class="modal fade" id="{{data.id}}_view" role="dialog">
							    <div class="modal-dialog modal-md">
							      <!-- Modal content-->
							      <div class="modal-content">
								        <div class="modal-header">
								          <button type="button" class="close" data-dismiss="modal">&times;</button>
								          <h4 class="modal-title">View Message</h4>
								        </div>
							            <div class="modal-body">
											<text-angular ta-toolbar="[]" ng-model="data.message" ta-disabled='true'></text-angular>
										</div><!--End Body-->
									</div>
							      </div>
							  </div>
							  <!-- Modal For View POST-->

                	</td>
                    <td>
                    	<button class="btn btn-primary" data-toggle="modal" style="font-size:10px;font-weight:bold;padding:5px;" data-target="#{{data.id}}_ed">Edit</button>
							<!-- Modal For Edit POST-->
							  <div class="modal fade" id="{{data.id}}_ed" role="dialog">
							    <div class="modal-dialog modal-md">
							      <!-- Modal content-->
							      <div class="modal-content">
							        <div class="modal-header">
							          <button type="button" class="close" data-dismiss="modal">&times;</button>
							          <h4 class="modal-title">Edit Post</h4>
							        </div>
							        <form method="POST" action="config_cms/updatePost.php" enctype="multipart/form-data">
							                <div class="modal-body">
							                        <input type="text" name="post_title" class="form-control" placeholder="Post Title" value="{{data.title}}" required>
							                        <br/>
							                        <input type="file" name="update_file" class="form-control"/>
													<br/>
													<input type="text"  class="form-control"  value="{{data.post_img}}" readonly>
													<br/>
											        <text-angular ta-toolbar="[['h1','h2','h3'],['bold','italics']]" ng-model="data.message"></text-angular>
											        <input type="hidden" name="message" value="{{data.message}}">
											        <input type="hidden" name="id" value="{{data.id}}">

							                </div><!--End Body-->
							                <div class="modal-footer">
							                        <div class="row">
							                                <div class="col-md-8 col-sm-6 col-sx-12">
							                                        <select name="satus" class="form-control" ng-model="data.post_status" style="width:200px" required>
							                                                <option value="">Select Status</option>
							                                                <option>Publish</option>
							                                                <option>Draft</option>
							                                        </select>                                
							                                </div>
							                                <div class="col-md-4 col-sm-6 col-sx-12">
							                                        <input type="submit" name="cms_post" class="btn btn-primary" value="Update"/>
							                                </div>
							                        </div>

							                </div><!--end Footer-->
							        </form>
							      </div>
							      </div>
							  </div>
							  <!-- Modal For Edit POST-->
                    </td>
                    <td>
                      <button class="btn btn-danger" data-toggle="modal" style="font-size:10px;font-weight:bold;padding:5px;" data-target="#{{data.id}}_de">Delete</button>

                        <!-- Modal For Delete POST-->
                          <div class="modal fade" id="{{data.id}}_de" role="dialog">
                            <div class="modal-dialog modal-sm">
                              <!-- Modal content-->
                              <div class="modal-content">
                                  <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    <h4 class="modal-title">Delete Post | Sr No. {{data.id}}</h4>
                                  </div>
                                <div class="modal-body">
                                
                                  <a href="config_cms/deletePost.php?id={{data.id}}" class="btn btn-danger">Yes</a>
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






          <!--Table for Excel Export and Print-->
          <div id="printStudentTable" style="display:none">
              <table id="studentTable" class="table table-striped">
              	<tr>
              		<th>Reg No.</th>
              		<th>Student Name</th>
              		<th>Father Name</th>
              		<th>Class</th>
              		<th>Section</th>
              		<th>Gender</th>
              		<th>Phone Num</th>
              	</tr>
    			      <tr ng-repeat="data in list">
                    <td>{{data.regNo}}</td>
                    <td>{{data.name}}</td>
                    <td>{{data.fname}}</td>
                    <td>{{data.class}}</td>
                    <td>{{data.section}}</td>
                    <td>{{data.gender}}</td>
                    <td>{{data.mobileNos.substring(0,12)}}</td><!--Showing just first number-->
                 </tr>

              </table>
          </div>
          <!--Table for Excel Export and Print-->

    




        
































<!-- Modal For New POST-->
  <div class="modal fade" id="newPost" role="dialog">
    <div class="modal-dialog modal-md">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Add New Post</h4>
        </div>

        <form method="POST" action="config_cms/addPost.php" enctype="multipart/form-data">
                <div class="modal-body">
                        <input type="text" name="post_title" class="form-control" placeholder="Post Title" required>
						<br/>
						<input type="file" name="doc_file" class="form-control"/>
                        <br/>
                        
        <!--div text-angular="text-angular" name="htmlcontent" ng-model="htmlcontent" style="background:#fff;border:2px solid red;"></div-->
        <text-angular ta-toolbar="[['h1','h2','h3'],['bold','italics']]" ng-model="msg"></text-angular>
        <input type="hidden" name="message" value="{{msg}}">
        



                </div><!--End Body-->
                <div class="modal-footer">
                        <div class="row">
                                <div class="col-md-8 col-sm-6 col-sx-12">
                                        <select name="satus" class="form-control" style="width:200px" required>
                                                <option value="">Select Status</option>
                                                <option>Publish</option>
                                                <option>Draft</option>
                                        </select>                                
                                </div>
                                <div class="col-md-4 col-sm-6 col-sx-12">
                                        <input type="submit" name="cms_post" class="btn btn-primary" value="Add"/>
                                </div>
                        </div>

                </div><!--end Footer-->
        </form>
      </div>
      
    </div>
  </div>
