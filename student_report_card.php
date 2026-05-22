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
  .colorYellow{
    color:#d4d01a;
  }  
  .colorOrange{
    color:#ffc000;
  }    
  .colorBlue{
    color:#538ed5;
  }      

</style>






 <script type="text/javascript">    
 angular.module('studentFormModel', ['ngMaterial', 'ngMessages'])
  .controller('studentFormCtrl', function($scope,$mdDialog) {


 //Geting Popup Dialog for Trash to Fresh//
    $scope.getLegend = function(ev,id){
        $mdDialog.show({
            controller: DialogController,
            templateUrl: 'dialog/sendToTrashDialog.php',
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
                          <h2>Student Report Card</h2>
                          <p><b>MD YEAR EXAMINATIONS</b></p>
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
                        <td><b>Subjects</b></td>
                        <td><b>Obtained Marks</b></td>
                        <td><b>Max Marks</b></td>
                        <td><b>Percentage</b></td>
                        <td><b>Grade</b></td>
                        <td><b>Comments</b></td>
                      </tr>  
                      <tr>
                        <td class="colorOrange">English</td>
                        <td class="colorOrange">85</td>
                        <td class="colorOrange">100</td>
                        <td class="colorOrange">85%</td>
                        <td class="colorOrange">A</td>
                        <td class="colorOrange">A little effort can make you achieve A*</td>
                      </tr>  
                      <tr>
                        <td class="colorGreen">Mathematics</td>
                        <td class="colorGreen">92</td>
                        <td class="colorGreen">100</td>
                        <td class="colorGreen">92%</td>
                        <td class="colorGreen">A+</td>
                        <td class="colorGreen">Excellent Academic Performance. Keep it Up!</td>
                      </tr>  
                      <tr>
                        <td class="colorYellow">Urdu</td>
                        <td class="colorYellow">77</td>
                        <td class="colorYellow">100</td>
                        <td class="colorYellow">77%</td>
                        <td class="colorGreen">B</td>
                        <td class="colorYellow">Extra efforts can help bear a higher grade</td>
                      </tr>  
                      <tr>
                        <td class="colorOrange">Islamiyat</td>
                        <td class="colorOrange">81</td>
                        <td class="colorOrange">100</td>
                        <td class="colorOrange">81%</td>
                        <td class="colorGreen">A</td>
                        <td class="colorOrange">A little effort can make you achieve A*</td>
                      </tr>  
                      <tr>
                        <td class="colorBlue">General Science</td>
                        <td class="colorBlue">84</td>
                        <td class="colorBlue">100</td>
                        <td class="colorBlue">84%</td>
                        <td class="colorBlue">A</td>
                        <td class="colorBlue">A little effort can make you achieve A*</td>
                      </tr> 
                      <tr>
                        <td class="colorBlue">Social Studies/General Knowledge</td>
                        <td class="colorBlue">58</td>
                        <td class="colorBlue">100</td>
                        <td class="colorBlue">58%</td>
                        <td class="colorGreen">C</td>
                        <td class="colorBlue">Extra ordinary efforts required for an improved performance</td>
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