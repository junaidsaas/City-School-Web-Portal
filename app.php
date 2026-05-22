<link rel="shortcut icon" type="image/x-icon" href="img/cityschool.png">
<?php include "includes/check_session.php";?>
<!DOCTYPE html>
<html lang="en" ng-app="city_school_module">
  <head>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- <meta name="viewport" content="width=device-width; initial-scale = 1.0; maximum-scale=1.0; user-scalable=no" /> -->
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="user-scalable=0;"> -->
    <title>City School App | Version 0.1</title>

    <?php include "includes/cssLinksTheme.php";?><!--/CSS Links-->
    <link href="styles/dashboard.css" rel="stylesheet"><!--/Custom Links-->
    <link href="styles/styles.css" rel="stylesheet"><!--/Custom Links-->
    <?php include "includes/ng-materialLinks.php";?><!--/Angular Material Design-->
    <script type="text/javascript" src="lib/ui-bootstrap-tpls-0.10.0.min.js"></script>

    <!--script src="temp/vendors/jquery/dist/jquery.min.js"></script-->
    <script type="text/javascript" src="lib/jspdf.min.js"></script>
    <script type="text/javascript" src="lib/jspdf.plugin.autotable.js"></script>
    <!--script type="text/javascript" src="lib/jquery.table2excel.min.js"></script-->

    <!-- angular-ui-notification-master -->
    <link rel="stylesheet" href="lib/angular-ui-notification-master/angular-ui-notification.min.css">
    <script src="lib/angular-ui-notification-master/angular-ui-notification.min.js"></script>
    <!-- angular-ui-notification-master -->


      <!--Text Editor-->
      <script src='lib/textAngular-1.5.2/dist/textAngular-rangy.min.js'></script>
      <script src='lib/textAngular-1.5.2/dist/textAngular-sanitize.min.js'></script>
      <script src='lib/textAngular-1.5.2/dist/textAngular.min.js'></script>
      <!--/Text Editor-->



    <script src="js/module/module.js" type="text/javascript"></script>
    <script src="js/services/services.js" type="text/javascript"></script>
    <script src="js/controller/postLogCtrl.js" type="text/javascript"></script>
    <script src="js/controller/controller.js" type="text/javascript"></script>
    <script src="js/controller/teacherFormCtrl.js" type="text/javascript"></script>
    <script src="js/controller/teacherLogSchoolSelectCtrl.js" type="text/javascript"></script>
    <script src="js/controller/teacherLogSchoolWise_ctrl.js" type="text/javascript"></script>
    <script src="js/controller/teacherEditForm_ctrl.js" type="text/javascript"></script>
    <script src="js/controller/attendance_ctrl.js" type="text/javascript"></script>
    <script src="js/controller/teacherAttendance_controller.js" type="text/javascript"></script>
    <script src="js/controller/teacherEditAttendance_controller.js" type="text/javascript"></script>
    <script src="js/controller/parentForm_controller.js" type="text/javascript"></script>
    <script src="js/controller/allParentsLog_controller.js" type="text/javascript"></script>
    <script src="js/controller/parentEditForm_controller.js" type="text/javascript"></script>
    <script src="js/controller/parentLogSchoolSelect_controller.js" type="text/javascript"></script>
    <script src="js/controller/studentMonthly_attendance_report_controller.js" type="text/javascript"></script>
    <script src="js/controller/teacherMonthly_attendance_report_controller.js" type="text/javascript"></script>
    <script src="js/controller/studentWeekly_attendance_report_controller.js" type="text/javascript"></script>
    <script src="js/controller/teacherWeekly_attendance_report_controller.js" type="text/javascript"></script>
    <script src="js/controller/timetable_teacher_controller.js" type="text/javascript"></script>
    <script src="js/controller/timetable_class_controller.js" type="text/javascript"></script>
    <script src="js/controller/dashboard_controlle.js" type="text/javascript"></script>


    <!-- Student Learning -->
    <script src="js/controller/class_learning_controller.js" type="text/javascript"></script>
    <script src="js/controller/class_learning_details_controller.js" type="text/javascript"></script>
    <script src="js/controller/home_learning_controller.js" type="text/javascript"></script>
    <script src="js/controller/home_learning_details_controller.js" type="text/javascript"></script>
    <!-- /Student Learning -->

    <!-- Class Teacher Controller -->
    <script src="js/controller/teacherAccountController/teacherStudentLog_controller.js" type="text/javascript"></script>
    <script src="js/controller/teacherAccountController/studentAttendanceByClassTeacher_controller.js" type="text/javascript"></script>
    <script src="js/controller/teacherAccountController/studentAttendanceEditByClassTeacher_controller.js" type="text/javascript"></script>
    <script src="js/controller/teacherAccountController/teacherLogByClassTeacher_controller.js" type="text/javascript"></script>
    <script src="js/controller/teacherAccountController/parentsLogOfStudentsForClassTeacher_controller.js" type="text/javascript"></script>
    <script src="js/controller/teacherAccountController/attendanceWeeklyReportByClassTeacher_controller.js" type="text/javascript"></script>
    <script src="js/controller/teacherAccountController/class_learning_for_classTeacher_controller.js" type="text/javascript"></script>
    <script src="js/controller/teacherAccountController/home_learning_for_classTeacher_controller.js" type="text/javascript"></script>
    <script src="js/controller/assesstmentForLearning/createTest_controller.js" type="text/javascript"></script>
    <script src="js/controller/assesstmentForLearning/studentMarks_controller.js" type="text/javascript"></script>
    <script src="js/controller/assesstmentForLearning/studentStatus_controller.js" type="text/javascript"></script>
    <script src="js/controller/assesstmentForLearning/stuStatusReportTeacher_controller.js" type="text/javascript"></script>
    <script src="js/controller/assesstmentForLearning/studentReportCard_controller.js" type="text/javascript"></script>
    <script src="js/controller/assesstmentForLearning/stuStatusReport_controller.js " type="text/javascript"></script>
    <!-- /End Class Teacher Controller -->

    <!-- Parent Controller -->
    <script src="js/controller/parentAccountController/studentLogForParents_controller.js" type="text/javascript"></script>
    <script src="js/controller/parentAccountController/studentAttendanceReport_controller.js" type="text/javascript"></script>
    <script src="js/controller/parentAccountController/classLearning_parents_controller.js" type="text/javascript"></script>
	<script src="js/controller/parentAccountController/homeLearning_parents_controller.js" type="text/javascript"></script>
    <script src="js/controller/assesstmentForLearning/reportCard_controller.js" type="text/javascript"></script>
    <script src="js/controller/assesstmentForLearning/statusStatusReportPRT_controller.js" type="text/javascript"></script>
    <!-- /End Parent Controller -->



    <script src="js/controller/teacher_log_class_select_Ctrl.js" type="text/javascript"></script>
    <script src="js/controller/teacherLogClassWise_ctrl.js" type="text/javascript"></script>
    <script src="js/customFunction.js" type="text/javascript"></script>


    <style type="text/css">.left_col {height:900px;}</style><!--Increse the height of left panel-->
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


        <?php include "includes/footer.php";?><!-- /footer content -->
      </div><!--End main_container-->
    </div><!--End Container body-->

    <?php include "includes/jsLinksThemes.php";?><!--/JS Links Theme-->
  </body>
</html>
