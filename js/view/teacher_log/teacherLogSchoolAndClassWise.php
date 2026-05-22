<?php session_start(); ?>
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
             <!--Top Heading out of Row Class-->
              <h3 style="margin-top:65px;">Teacher Log {{paramQuery}}
              </h3>
              <hr/>
              <!--/Top Heading out of Row Class-->

          <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12" style="border:0px solid yellow">
              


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
              <td style="padding-top:15px;font-size:14px">Per Page</td>
            </tr>
        </table>
        

        </div>
        <div class="col-md-7">
            <table border="0" class="table" style="margin:0px;text-align:right">
              <tr>
                <td>

                      <div class="btn-group">
                        <button class="btn btn-default" type="button" ng-click="exportToExcel('#printTeacherTable')">Excel</button>
                        <button class="btn btn-default" type="button" ng-click="genPDF()">PDF</button>
                        <button class="btn btn-default" type="button" ng-click="printCont('printTeacherTable')">Print</button>
                      </div>                  
                </td>
              </tr>
            </table>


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
            <th>Employee #&nbsp;<a ng-click="sort_by('empNo');"><i class="glyphicon glyphicon-sort"></i></a></th>
            <th>Image&nbsp;</th>
            <th>Teacher Name&nbsp;<a ng-click="sort_by('tname');"><i class="glyphicon glyphicon-sort"></i></a></th>
            <th>Role&nbsp;<a ng-click="sort_by('role');"><i class="glyphicon glyphicon-sort"></i></a></th>
            <th>Mobile No.&nbsp;<a ng-click="sort_by('mobNos');"><i class="glyphicon glyphicon-sort"></i></a></th>
            <th>Emails&nbsp;<a ng-click="sort_by('emails');"><i class="glyphicon glyphicon-sort"></i></a></th>
            <th>Action&nbsp;</th>
            </thead>
            <tbody style="background:#fff">
                <tr ng-repeat="data in filtered = (list | filter:search | orderBy : predicate :reverse) | startFrom:(currentPage-1)*entryLimit | limitTo:entryLimit">
                    <td>{{data.empNo}}</td>
                    <td>
                      <span ng-if="data.teaImage == ''">
                          <img src="img/user-icon.jpg" class="img-circle" style="width:30px;height:30px;border:1px solid #cecece">
                      </span>
                      <span ng-if="data.teaImage != ''">
                          <img src="uploads/{{data.teaImage}}" class="img-circle" style="width:30px;height:30px;border:1px solid #cecece">
                      </span>                    	
                    </td>
                    <td>{{data.tname}} {{data.tfname}}</td>
                    <td>{{data.role}}</td>
                    <td>
                        {{data.mobNos.substring(3, 16);}}
                        <!--ul style="margin:0px;padding:0px;list-style:none">
                          <li ng-repeat="s in data.mobNos.split('=>')">
                            {{s}}
                          </li>
                        </ul-->
                	</td>
                    <td>
                      <!--Showing Single Email croping by 'substring function' but if it has already one email than crop according to '.com' to hide '=>' sign-->
                      {{(data.emails.substring(3,data.emails.indexOf('=>',3)).length > 3) ? data.emails.substring(3,data.emails.indexOf('=>',3)) : data.emails.substring(3,data.emails.indexOf('.com')+4)  }}
                        <!--ul style="margin:0px;padding:0px;list-style:none">
                          <li ng-repeat="s in data.emails.split('=>')">
                            {{s}}
                          </li>
                        </ul-->
                	</td>
                    <td>
                      
	                    <div class="btn-group">
	                    <button type="button" class="btn btn-default btn-sm dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
	                        
	                        <ul class="dropdown-menu dropdown-default pull-right" role="menu">
	                          <li><a href="" ng-click="getTeacherView($event,data.id)"><i class="entypo-user"></i>View Details</a></li><li>
	                          <li ng-if="data.teaTimeTable"><a href="uploads/teacher_timetable/{{data.teaTimeTable}}" target="_blank">View Time Table</a></li>

                          <!--Show on Admin and principle not in Vice principle-->
                          <?php if($_SESSION['ct_role'] == 'Administrator' OR $_SESSION['ct_role'] == 'Principal'){ ?>                            
                            <li><a href="#teacherEditForm/{{data.id}}"><i class="entypo-user"></i>Edit</a></li><li>
                          <?php } ?>
                          <!--Show on Admin and principle not in Vice principle-->

                            <!--Show on Admin not in principle-->
	                         <?php if($_SESSION['ct_role'] == 'Administrator'){ ?>
                            <li class="divider"></li>
	                          <li><a href="" ng-click="teacherDelete($event,data.id)"><i class="entypo-user"></i>Delete</a></li>
                          <?php } ?>
                          <!--/End Show on Admin not in principle-->

	                        </ul>
	                    </div>

                    </td>

                </tr>
            </tbody>
            </table>
        </div>
        <div class="col-md-12" ng-show="filtered.length == 0">
            <div class="col-md-12" style="background:#e9e9ea">
                <h4>No teacher found</h4>
            </div>
        </div>
        <div class="col-md-12" ng-show="filtered.length > 0">    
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
          <div id="printTeacherTable" style="display:none">
          <table width="100%">
            <tr>
            <td align="center" colspan="5"><h3>Teacher Log {{paramQuery}}</h3></td>
          </tr>
          </table>
              <table id="teacherTable" class="table table-striped">
              	<tr>
              		<th>Employee #.</th>
              		<th>Teacher Name</th>
              		<th>Role</th>
              		<th>Mobile No.</th>
               		<th>Email</th>
              	</tr>
    			      <tr ng-repeat="data in list">
                    <td>{{data.empNo}}</td>
                    <td>{{data.tname}} {{data.tfname}}</td>
                    <td>{{data.role}}</td>
                    <td>{{data.mobNos.substring(3, 16);}}</td>
                    <td>{{ (data.emails.substring(3,data.emails.indexOf('=>',3)).length > 3) ? data.emails.substring(3,data.emails.indexOf('=>',3)) : data.emails.substring(3,data.emails.indexOf('.com')+4)  }}</td>
                 </tr>

              </table>
          </div>
          <!--Table for Excel Export and Print-->

    