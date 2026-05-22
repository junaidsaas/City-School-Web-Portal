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
          

              <!--Top Heading out of Row Class-->
              <h3 style="margin-top:65px;">Principal Dashboard</h3>
              <hr/>
              <!--/Top Heading out of Row Class-->

          <div class="row">
            <div class="col-md-9 col-sm-12 col-xs-12" style="border:0px solid yellow">
              
              <!--Calender Iframe-->
              <iframe class="calender_iframe" src="lib/responsive-calendar/0.9/example/index.html" style="border:1px solid #d8d8d8;" width="100%" height="530px" frameborder="0" scrolling="no"></iframe>
              <!--/Calender Iframe-->

            </div><!--End col-md-9 col-sm-12 col-xs-12 (First Col)-->

            <div class="col-md-3 col-sm-12 col-xs-12" style="border:0px solid red">
              

                        <!--Students Widget-->
                        <div class="tile-stats tile-stats-student-custom" style="background:#0073b7; color:yellow;">
                          <div class="icon" style="color:#fff;padding:20px 40px 0px 0px;"><i class="fa fa-group (alias)"></i></div>
                          <div class="count">2353</div>
                          <h3 style="color:yellow;">Students</h3>
                          <p><b>Total students in school: 2353</b></p>
                        </div>
                        <!--/Students Widget-->
                     
                        <!--Teachers Widget-->
                        <div class="tile-stats tile-stats-teacher-custom">
                        <div class="icon" style="color:#fff;padding:20px 30px 0px 0px;"><i class="fa fa-user"></i></div>
                          <div class="count">68</div>
                          <h3 style="color:#fff">Students</h3>
                          <p><b>Total students present today: 68</b></p>
                        </div>
                        <!--/Teachers Widget-->

                        <!--Parents Widget-->
                        <div class="tile-stats tile-stats-parent-custom" style="background:#663399;">
                          <div class="icon" style="color:#fff;padding:20px 30px 0px 0px;"><i class="glyphicon glyphicon-user"></i></div>
                          <div class="count">12</div>
                          <h3 style="color:#fff">Teachers</h3>
                          <p>Total teachers in school: 12</p>
                        </div>
                        <!--/Parents Widget-->

                        <!--Attendance Widget-->
                        <div class="tile-stats tile-stats-present-custom" style="background:#8B0000">
                          <div class="icon" style="color:#fff;padding:20px 30px 0px 0px;"><i class="fa fa-area-chart"></i></div>
                          <div class="count">2299</div>
                          <h3 style="color:#fff">Teachers</h3>
                          <p>Total teachers absent today: 1199</p>
                        </div>
                        <!--/Attendance Widget-->

                    
            </div><!--End col-md-3 col-sm-12 col-xs-12 (Second Col)-->
          </div><!--End Main Row Class-->

            
          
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