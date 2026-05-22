<style type="text/css">
  .left_col {
    height:900px;
  }
  .toggle a i{
    color: #5a738e;
  }
  .glyphicon {
    color: yellow;
  }



/*-----------------------------------*/
.reportingTable::-webkit-scrollbar {
      width: 2px;
      height:7px;
  }
   
  .reportingTable::-webkit-scrollbar-track {
      -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3); 
      border-radius: 10px;
      background:#D0D0D0;
  }
   
  .reportingTable::-webkit-scrollbar-thumb {
      border-radius: 10px;
       -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.5); 
      background:#999;
  }
/*----------------------------------*/
  
  .colorBlue{
    background:#8db4e3;
    color:#000080;
  }   




</style>

              <!--Top Heading out of Row Class-->
              <h3 style="margin-top:65px;">Teacher Monthly Attendance Report</h3>
              <hr/>
              <!--/Top Heading out of Row Class-->


<div class="teacherFormPalat">
	<h4>Select Teacher</h4>
	<hr/>



<form method="POST" action="js/view/teacherAttandenceMonthlyIframe.php" target="my_iframe2">
	<div class="row">
		<div class="col-md-3 col-sm-6 col-xs-12">
			<label>Type Teacher Emp No.</label>
			<input type="text" name="reg" class="form-control" ng-model="stuRegNo" ng-change="getTeacherNameByRegNo(stuRegNo);" ng-mouseleave="getTeacherNameByRegNo(stuRegNo);" required>
		</div><!--End Col-md-2-->
		<div class="col-md-3 col-sm-6 col-xs-12">
			<label>Name of Student</label>
			<input type="text" class="form-control" value="{{teaInfo.tname}} {{teaInfo.tfname}}" readonly>
		</div><!--End Col-md-2-->
    <div class="col-md-3 col-sm-6 col-xs-12">
      <label>Selet Month</label>
      <br/>
      <input id="AltMonthFieldTea" style="width:90%;padding:7px" readonly>
      <input type="hidden" name="month" id="month" placeholder="Select month"  class="form-control" required/>
    </div><!--End Col-md-2-->    
		<div class="col-md-3 col-sm-6 col-xs-12">
		<label style="display:block">'</label>
			<button class="btn btn-primary" ng-disabled="!(teaInfo.tname.length > 0)" style="width:100%" ng-click="getMonth();">Generate Report</button>
		</div><!--End Col-md-2-->		
	</div><!--End Row-->
</form>


	<br/>
	<div style="text-align:right">
		
	</div>
</div><!--/End class 'teacherFormPalat'-->
<hr/>


                

        <div ng-show="showAtt" class="reportingTable" style="border:0px solid red;width:90%;margin:0 auto;overflow:auto;">

          <!--Report Header-->
          <div style="border:1px solid #d6d6d6;background:#fff">
                  <table border="0" width="100%">
                      <tr>
                        <td align="center">
                          <h2>Teacher Monthly Attendance</h2>
                          <p><b>For the month of {{getMonth}}</b></p>
                        </td>
                      </tr>
                   </table>
          <hr style="margin:0px;margin-bottom:5px"/>

                  <center>
                   <table border="1" width="90%" style="font-size:12px;margin:10px 0px;text-align:center;border:1px solid #d6d6d6">
                      <tr>
                        <td width="30%"><b>Teacher Name</b></td>
                        <td width="30%"><b>School</b></td>
                      </tr>
                      <tr>
                        <td>{{teaInfo.tname}} {{teaInfo.tfname}}</td>
                        <td>{{teaInfo.school.split('=>')[1]}}</td>
                      </tr>                      
                    </table>
                    </center>                  
              </div>
              <!--/Report Header-->


                    <table border="1" class="table table-striped" style="font-size:12px;font-weight:bold;background:#fff;border:1px solid #d6d6d6;text-align:center;">
                      <tr style="background:#e9e9ea;">
                        <td style="height:20px"><b>Month</b></td>
                        <td rowspan="2" style="padding:0px;height:260px">
                            <iframe name="my_iframe2" src="js/view/teacherAttandenceMonthlyIframe.php" style="width:100%;height:100%;border:none;"></iframe>                          
                        </td>
                      </tr>  
                      <tr>
                        <td class="colorBlue" align="center" style="padding-top:50px;"> {{getMonth}}</td>

                      </tr>
                    </table>




                        <md-button class="md-primary md-raised" ng-click="getLegend($event)">
                        LEGEND
                        </md-button>

            </div>




