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
              <h3 style="margin-top:65px;">Students Log</h3>
              <hr/>
              <!--/Top Heading out of Row Class-->


              <table class="table customTable">
                <thead style="background:#e9e9ea;">
                  <tr>
                    <th>Reg No.</th>
                    <th>Student Image</th>
                    <th>Student Name</th>
                    <th>Father Name</th>
                    <th>Class</th>
                    <th>Section</th>
                    <th>Gender</th>
                    <th>Phone Num</th>
                    <th>View Details</th>
                  </tr>
                </thead>
                <tbody style="background:#fff;">
                  <tr ng-repeat="data in list">
                      <td>{{data.regNo}}</td>
                      <td>
                        <span ng-if="data.stuImage == ''">
                            <img src="img/user-icon.jpg" class="img-circle" style="width:30px;height:30px;border:1px solid #cecece">
                        </span>
                        <span ng-if="data.stuImage != ''">
                            <img src="uploads/{{data.stuImage}}" class="img-circle" style="width:30px;height:30px;border:1px solid #cecece">
                        </span>
                      </td>                      
                      <td>{{data.name}}</td>
                      <td>{{data.fname}}</td>
                      <td>{{data.class}}</td>
                      <td>{{data.section}}</td>
                      <td>{{data.gender}}</td>
                      <td>{{data.mobileNos.substring(0,12)}}</td><!--Showing just first number-->
                      <td align="center">
                        <a href="" class="btn btn-default btn-sm" ng-click="getStudentView($event,data.id)"><i class="entypo-user"></i>View</a>
                      </td>
                   </tr>
                 </tbody>
              </table>

          <!--Table for Excel Export and Print-->
