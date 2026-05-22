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
    color:#92d050;
  }
  .colorPink{
    color:#ff00ba;
  }  
  .colorRed{
    color:red;
  }    
  .colorBlue{
    color:#538ed5;
  }   
  .colorDarkBlue{
    color:#3f3151;
  }        

</style>






 <script type="text/javascript">    
 angular.module('studentFormModel', ['ngMaterial', 'ngMessages'])
  .controller('studentFormCtrl', function($scope,$mdDialog) {


 //Geting Popup Dialog for Trash to Fresh//
    $scope.getLegend = function(ev,id){
        $mdDialog.show({
            controller: DialogController,
            templateUrl: 'dialog/student_time_table_dialog.php',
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
                          <h2>Student Time Table</h2>
                          <p><b>FIRST TERM</b></p>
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
                        <td rowspan="2" align="center" style="padding-top:25px"><b>Days</b></td>
                        <td colspan="9" align="center"><b>Period wise Subjects</b></td>
                      </tr>                    
                      <tr style="background:#e9e9ea;">
                        <td><b>1st Period</b></td>
                        <td><b>2nd Period</b></td>
                        <td><b>3rd Period</b></td>
                        <td><b>4th Period</b></td>
                        <td><b>Lunch Break</b></td>
                        <td><b>5th Period</b></td>
                        <td><b>6th Period</b></td>
                        <td><b>7th Period</b></td>
                        <td><b>8th Period</b></td>
                      </tr>  
                      <tr>
                        <td class="colorBlue">Monday</td>
                        <td class="colorGreen">English</td>
                        <td class="colorGreen">Maths</td>
                        <td class="colorGreen">Arts</td>
                        <td class="colorGreen">Islamiyat</td>
                        <td class="colorPink" align="center">B</td>
                        <td class="colorGreen">P.E.</td>
                        <td class="colorGreen">General Science</td>
                        <td class="colorGreen">Music</td>
                        <td class="colorGreen">Urdu</td>
                      </tr>
                      <tr>
                        <td class="colorBlue">Tuesday</td>
                        <td class="colorGreen">Islamiyat</td>
                        <td class="colorGreen">General Science</td>
                        <td class="colorGreen">Music</td>
                        <td class="colorGreen">Urdu</td>
                        <td class="colorPink" align="center">R</td>
                        <td class="colorGreen">English</td>
                        <td class="colorGreen">Maths</td>
                        <td class="colorGreen">Arts</td>
                        <td class="colorGreen">ICT</td>
                      </tr>
                      <tr>
                        <td class="colorBlue">Wednesday</td>
                        <td class="colorGreen">Library</td>
                        <td class="colorGreen">Maths</td>
                        <td class="colorGreen">English</td>
                        <td class="colorGreen">P.E.</td>
                        <td class="colorPink" align="center">E</td>
                        <td class="colorDarkBlue">Urdu</td>
                        <td class="colorGreen">Islamiyat</td>
                        <td class="colorGreen">Music</td>
                        <td class="colorGreen">ICT</td>
                      </tr>
                      <tr>
                        <td class="colorBlue">Thursday</td>
                        <td class="colorGreen">English</td>
                        <td class="colorGreen">Maths</td>
                        <td class="colorGreen">Arts</td>
                        <td class="colorGreen">Islamiyat</td>
                        <td class="colorPink" align="center">A</td>
                        <td class="colorGreen">P.E.</td>
                        <td class="colorDarkBlue" >General Science</td>
                        <td class="colorGreen">Music</td>
                        <td class="colorDarkBlue">Urdu</td>
                      </tr>
                      <tr>
                        <td class="colorBlue">Friday</td>
                        <td class="colorRed">Islamiyat</td>
                        <td class="colorRed">General Science</td>
                        <td class="colorRed">Music</td>
                        <td class="colorRed">Urdu</td>
                        <td class="colorPink" align="center">K</td>
                        <td class="colorRed">English</td>
                        <td class="colorRed">Maths</td>
                        <td class="colorRed">Arts</td>
                        <td class="colorRed">ICT</td>
                      </tr>
                      <tr>
                        <td class="">Saturday</td>
                        <td colspan="9" rowspan="2" align="center" style="border:1px solid #999;padding-top:20px;">WEEKLY HOLIDAY</td>
                      </tr>
                      <tr>
                        <td class="">Sunday</td>
                        
                      </tr>                                            
                    </table>


                    <b>Note:</b>
                      <ul>
                        <li>The above will act as weekly time table for a specific class.</li>
                        <li>It can also be used as Attendance Management subject wise to highlight Missedby student to parents.</li>
                      </ul>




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