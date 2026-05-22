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
  .colorGreen{
    background:#00b050;
    color:#000;
  }
  .colorPink{
    background:#ff00ba;
    color:#000;
  }  
  .colorRed{
    background:#c00000;
    color:#000;
  }    
  .colorBlue{
    background:#538ed5;
    color:#000;
  }   
  .colorDarkBlue{
    background:#3f3151;
    color:#000;
  }   
  .colorWeek{
    background:#e9e9ea;
    color:#000;
  }   
.colorWorkingDays{
    background:#fac090;
    color:#000;
  }            

</style>






 <script type="text/javascript">    
 angular.module('studentFormModel', ['ngMaterial', 'ngMessages'])
  .controller('studentFormCtrl', function($scope,$mdDialog) {


 //Geting Popup Dialog for Trash to Fresh//
    $scope.getLegend = function(ev,id){
        $mdDialog.show({
            controller: DialogController,
            templateUrl: 'dialog/student_weekly_att_dialog.php',
            parent: angular.element(document.body),
            targetEvent: ev,
            clickOutsideToClose:true,
        });
        
    };
    //Geting Popup Dialog for Trash to Fresh//



  //Dialog Controllers
function DialogController($scope,$mdDialog,$http) {
    $scope.cancel = function() {
        $mdDialog.cancel();
    }
}



  });






  </script>

  </head>

  <body class="nav-md" ng-controller="studentFormCtrl">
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
          



        <div class="reportingTable" style="border:0px solid red;width:90%;margin:0 auto;overflow:auto;">

          <!--Report Header-->
          <div style="border:1px solid #d6d6d6;background:#fff">
                  <table border="0" width="100%">
                      <tr>
                        <td align="center">
                          <h2>Student Weekly Attendance</h2>
                          <p><b>August 2016</b></p>
                          <p>Week 02</p>
                        </td>
                      </tr>
                   </table>
          <hr style="margin:0px;margin-bottom:5px"/>

                  <center>
                   <table border="1" width="90%" style="font-size:12px;margin:10px 0px;text-align:center;border:1px solid #d6d6d6">
                      <tr>
                        <td width="22.5%"><b>Student Name</b></td>
                        <td width="22.5%"><b>Class Teacher</b></td>
                        <td width="22.5%"><b>Student Class</b></td>
                        <td width="22.5%"><b>Section</b></td>
                      </tr>
                      <tr>
                        <td>Haris Khan</td>
                        <td>Khalid Ali</td>
                        <td>4A</td>
                        <td>Junior</td>                        
                      </tr>                      
                    </table>
                    </center>                  
              </div>
              <!--/Report Header-->


                    <table border="1" class="table table-striped" style="font-size:12px;font-weight:bold;background:#fff;border:1px solid #d6d6d6">
                      <tr style="background:#e9e9ea;">
                        <td align="center" colspan="6"><b>Status</b></td>
                      </tr>                    
                      <tr style="background:#e9e9ea;">
                        <td class="colorWorkingDays"><b>Monday</b></td>
                        <td class="colorWorkingDays"><b>Tuesday</b></td>
                        <td class="colorWorkingDays"><b>Wednesday</b></td>
                        <td class="colorWorkingDays"><b>Thursday</b></td>
                        <td class="colorWorkingDays"><b>Friday</b></td>
                        <td align="center"><b>Saturday Sunday</b></td>
                      </tr>  
                      <tr>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorRed">A</td>
                        <td class="colorWeek" align="center">W</td>
                      </tr>
                      <tr>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorWeek" align="center">E</td>
                      </tr>
                      <tr>
                        <td class="colorRed">A</td>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorWeek" align="center">E</td>
                      </tr>
                      <tr>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorRed">A</td>
                        <td class="colorGreen">P</td>
                        <td class="colorWeek" align="center">K</td>
                      </tr>
                      <tr>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorWeek" align="center">L</td>
                      </tr>
                      <tr>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorWeek" align="center">Y</td>
                      </tr>
                      <tr>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorWeek" align="center">O</td>
                      </tr>
                      <tr>
                        <td class="colorGreen">P</td>
                        <td class="colorRed">A</td>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorWeek" align="center">F</td>
                      </tr>
                      <tr>
                        <td class="colorGreen">P</td>
                        <td class="colorGreen">P</td>
                        <td class="colorRed">A</td>
                        <td class="colorRed">A</td>
                        <td class="colorGreen">P</td>
                        <td class="colorWeek" align="center">F</td>
                      </tr>
                    </table>




                        <md-button class="md-primary md-raised" ng-click="getLegend($event)">
                        LEGEND
                        </md-button>

            </div>








          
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