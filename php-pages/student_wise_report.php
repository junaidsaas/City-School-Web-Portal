<!DOCTYPE html>
<html lang="en">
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

    <!--Custom Links-->
    <link href="css/dashboard.css" rel="stylesheet">
    <!--/Custom Links-->

<style type="text/css">
  .left_col {
    height:900px;
    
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

  </head>

  <body class="nav-md">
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
          



        <div class="reportingTable" style="border:0px solid red;width:80%;margin:0 auto;overflow:auto;">

          <!--Report Header-->
          <div style="border:1px solid #d6d6d6;background:#fff">
                  <table border="0" width="100%">
                      <tr>
                        <td align="center">
                          <h2>Student Learning Journey</h2>
                          <p>August 2016</p>
                        </td>
                      </tr>
                   </table>
          <hr style="margin:0px;margin-bottom:5px"/>
                  <center>
                   <table border="0" width="400px" style="font-size:12px;margin:10px;margin-top:0px;">
                      <tr>
                        <td><b>Student Name:</b></td>
                        <td>Kashif Fazal</td>
                        <td><b>Class Teacher</b></td>
                        <td>Abdul Khalid</td>
                      </tr>
                      <tr>
                        <td><b>Student Class:</b></td>
                        <td>4A</td>
                        <td><b>Section</b></td>
                        <td>Junior</td>
                      </tr>                      
                    </table>
                    </center>
              </div>
              <!--/Report Header-->


                    <table border="1" class="table table-striped" style="font-size:12px;font-weight:bold;background:#fff;border:1px solid #d6d6d6">
                      <tr style="background:#e9e9ea;">
                        <td><b>Sr.</b></td>
                        <td><b>Subjects</b></td>
                        <td><b>Student Learning</b></td>
                        <td><b>Teacher</b></td>
                      </tr>  
                      <tr>
                        <td class="colorYellow">1</td>
                        <td class="colorYellow">English</td>
                        <td class="colorYellow">Developing</td>
                        <td class="colorYellow">Abdul Khalid</td>
                      </tr>  
                      <tr>
                        <td class="colorGreen">2</td>
                        <td class="colorGreen">Mathematics</td>
                        <td class="colorGreen">Mastering</td>
                        <td class="colorGreen">Atif</td>
                      </tr>  
                      <tr>
                        <td class="colorOrange">3</td>
                        <td class="colorOrange">General Science</td>
                        <td class="colorOrange">Securing</td>
                        <td class="colorOrange">Afzal</td>
                      </tr>  
                      <tr>
                        <td class="colorOrange">4</td>
                        <td class="colorOrange">Social Studies / General</td>
                        <td class="colorOrange">Securing</td>
                        <td class="colorOrange">Hira</td>
                      </tr>  
                      <tr>
                        <td class="colorBlue">5</td>
                        <td class="colorBlue">Islamiyat</td>
                        <td class="colorBlue">Emerging</td>
                        <td class="colorBlue">Nasreen</td>
                      </tr> 
                      <tr>
                        <td class="colorBlue">6</td>
                        <td class="colorBlue">P.E</td>
                        <td class="colorBlue">Emerging</td>
                        <td class="colorBlue">Waseem</td>
                       </tr>                                                                                                     
                    </table>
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