<?php include "includes/checkSessionForCMS.php";?>
<!DOCTYPE html>
<html lang="en" ng-app="cms">
  <head>
  
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>City School | CMS</title>
        <link rel="shortcut icon" type="image/x-icon" href="../img/cityschool.png">
    

    <!-- Bootstrap -->
    <link href="../temp/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="../temp/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <!-- jVectorMap -->
    <link href="../temp/css/maps/jquery-jvectormap-2.0.3.css" rel="stylesheet"/>

    <!-- Custom Theme Style -->
    <link href="../temp/build/css/custom.min.css" rel="stylesheet">
    <link href="../styles/theam_custom.css" rel="stylesheet">


    <link href="../styles/dashboard.css" rel="stylesheet"><!--/Custom Links-->
    <link href="../styles/styles.css" rel="stylesheet"><!--/Custom Links-->





        <!--====================================================================-->
        <!-- Angular Material requires CSS Libraries -->
        <link rel="stylesheet" href="../lib/angular-material/angular-material.min.css">
        <!-- Angular Material requires Angular.js Libraries -->
        <script src="../lib/angular-material/angular.min.js"></script>
        <script src="../lib/angular-material/angular-route.min.js"></script>
        <script src="../lib/angular-material/angular-animate.min.js"></script>
        <script src="../lib/angular-material/angular-aria.min.js"></script>
        <script src="../lib/angular-material/angular-messages.min.js"></script>
        <!-- Angular Material Library -->
        <script src="../lib/angular-material/angular-material.min.js"></script>
        <!--====================================================================-->




    <script type="text/javascript" src="../lib/ui-bootstrap-tpls-0.10.0.min.js"></script>
    
    <!--script src="temp/vendors/jquery/dist/jquery.min.js"></script-->
    <script type="text/javascript" src="../lib/jspdf.min.js"></script>
    <script type="text/javascript" src="../lib/jspdf.plugin.autotable.js"></script>
    <!--script type="text/javascript" src="lib/jquery.table2excel.min.js"></script-->

        <script src="../js/customFunction.js" type="text/javascript"></script>


      <!--Text Editor-->
      <script src='../lib/textAngular-1.5.2/dist/textAngular-rangy.min.js'></script>
      <script src='../lib/textAngular-1.5.2/dist/textAngular-sanitize.min.js'></script>
      <script src='../lib/textAngular-1.5.2/dist/textAngular.min.js'></script>
      <!--/Text Editor-->

    
    <!-- angular-ui-notification-master -->
    <link rel="stylesheet" href="../lib/angular-ui-notification-master/angular-ui-notification.min.css">
    <script src="../lib/angular-ui-notification-master/angular-ui-notification.min.js"></script>
    <!-- angular-ui-notification-master -->


      <script src='js/model/module.js'></script>
      <script src='js/services/services.js'></script>
      
      <script src='js/controller/postLogCtrl.js'></script>
      <script src='js/controller/userLogCtrl.js'></script>      
      <script src='js/controller/dashboardCtrl.js'></script>      
      <script src='js/controller/teacherFormCtrl.js'></script>
      <script src='js/controller/parentForm_controller.js'></script>
      
      





        <style type="text/css">
        .left_col {
                height:900px;
        }
        .formUSer input{
                margin-bottom:3px;
        }
        .ta-scroll-window{
          //border: none;
          height: 200px;
          overflow: auto;
        }
        </style><!--Increse the height of left panel-->





  </head>
  <body class="nav-md">
    <div class="container body">
      <div class="main_container">

      
      <?php include "includes/sideNav.php";?><!--/Side navigation-->
      <?php include "includes/topNavBar.php";?><!-- /top navigation -->

        <!-- page content -->
        <div class="right_col" role="main" style="border:0px solid red">
          <ng-view style="border:0px solid red; display:block;width:100%;"></ng-view><!--Angular Routing-->
        </div>
        <!-- /page content -->

        
        <?php include "../includes/footer.php";?><!-- /footer content -->
      </div><!--End main_container-->
    </div><!--End Container body-->

    <!-- jQuery -->
    <script src="../temp/vendors/jquery/dist/jquery.min.js"></script>
    <!-- Bootstrap -->
    <script src="../temp/vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- FastClick -->
    <script src="../temp/vendors/fastclick/lib/fastclick.js"></script>
    <!-- NProgress -->
    <script src="../temp/vendors/nprogress/nprogress.js"></script>
    <!-- Chart.js -->
    <script src="../temp/vendors/Chart.js/dist/Chart.min.js"></script>
    <!-- jQuery Sparklines -->
    <script src="../temp/vendors/jquery-sparkline/dist/jquery.sparkline.min.js"></script>
    <!-- Flot -->
    <script src="../temp/vendors/Flot/jquery.flot.js"></script>
    <script src="../temp/vendors/Flot/jquery.flot.pie.js"></script>
    <script src="../temp/vendors/Flot/jquery.flot.time.js"></script>
    <script src="../temp/vendors/Flot/jquery.flot.stack.js"></script>
    <script src="../temp/vendors/Flot/jquery.flot.resize.js"></script>
    <!-- Flot plugins -->
    <script src="../temp/js/flot/jquery.flot.orderBars.js"></script>
    <script src="../temp/js/flot/date.js"></script>
    <script src="../temp/js/flot/jquery.flot.spline.js"></script>
    <script src="../temp/js/flot/curvedLines.js"></script>
    <!-- bootstrap-daterangepicker -->
    <script src="../temp/js/moment/moment.min.js"></script>
    <script src="../temp/js/datepicker/daterangepicker.js"></script>
    
    <!-- Custom Theme Scripts -->
    <script src="../temp/build/js/custom.min.js"></script>
  </body>
</html>





















