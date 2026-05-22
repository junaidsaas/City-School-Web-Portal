var ang_mod = angular.module('city_school_module', ['ngMaterial','ngRoute', 'ngMessages','ui.bootstrap','ui-notification','textAngular']);


ang_mod.run(function($rootScope) {
    $rootScope.session = "avail";
});

//Angular-ui-notification-master-settings--//
ang_mod.config(function(NotificationProvider) {
    NotificationProvider.setOptions({
        delay: 3000,
        startTop: 20,
        startRight: 10,
        verticalSpacing: 20,
        horizontalSpacing: 20,
        positionX: 'right',
        positionY: 'bottom'
    });


});
//Angular-ui-notification-master-settings--//


ang_mod.directive('myEnter', function () {
    return function (scope, element, attrs) {
        element.bind("keydown keypress", function (event) {
            if(event.which === 13) {
                scope.$apply(function (){
                    scope.$eval(attrs.myEnter);
                });

                event.preventDefault();
            }
        });
    };
});



ang_mod.factory('Excel',function($window){
        var uri='data:application/vnd.ms-excel;base64,',
            template='<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>',
            base64=function(s){return $window.btoa(unescape(encodeURIComponent(s)));},
            format=function(s,c){return s.replace(/{(\w+)}/g,function(m,p){return c[p];})};
        return {
            tableToExcel:function(tableId,worksheetName){
                var table=$(tableId),
                    ctx={worksheet:worksheetName,table:table.html()},
                    href=uri+base64(format(template,ctx));
                return href;
            }
        };
    });

ang_mod.filter('startFrom', function() {
    return function(input, start) {
        if(input) {
            start = +start; //parse to int
            return input.slice(start);
        }
        return [];
    }
});

ang_mod.config(['$routeProvider',function($routeProvider){
	$routeProvider.
	when('/dashboard',{
		templateUrl : "js/view/dashboard.php",
		controller	: 'dashboard_ctrl'
	}).
	when('/addStudent',{
		templateUrl : "js/view/add_student_form.php",
		controller	: 'studentFormCtrl'
	}).
	when('/student_log_school_select',{
		templateUrl : "js/view/student_log/student_log_school_select.php",
		controller	: 'studentLog_select'
	}).
	when('/student_log_school_wise/:queryValue',{
		templateUrl : "js/view/student_log/student_log_school_wise.php",
		controller	: 'studentLog_school_wise'
	}).
	when('/student_log_class_select',{
		templateUrl : "js/view/student_log/student_log_class_select.php",
		controller	: 'studentLog_select'
	}).
	when('/student_log_class_wise/:class/:section',{
		templateUrl : "js/view/student_log/student_log_class_wise.php",
		controller	: 'studentLog_class_wise'
	}).
	when('/addTeacher',{
		templateUrl : "js/view/add_teacher_form.php",
		controller	: 'teacherFormCtrl'
	}).
	when('/teacherLogSchoolSelect',{
		templateUrl : "js/view/teacher_log/teacher_log_school_select.php",
		controller	: 'teacher_log_school_select_ctrl'
	}).
	when('/teacherLogSchoolWise/:queryValue2',{
		templateUrl : "js/view/teacher_log/teacherLogSchoolAndClassWise.php",
		controller	: 'teacher_log_school_wise_ctrl'
	}).
	when('/teacherLogClassSelect',{
		templateUrl : "js/view/teacher_log/teacher_log_class_select.php",
		controller	: 'teacher_log_class_select_ctrl'
	}).
	when('/teacherLogClassWise/:class/:section',{
		templateUrl : "js/view/teacher_log/teacherLogSchoolAndClassWise.php",
		controller	: 'teacher_log_class_wise_ctrl'
	}).
	when('/teacherEditForm/:teacherId',{
		templateUrl : "js/view/teacherEditForm.php",
		controller	: 'teacher_edit_form_ctrl'
	}).
	when('/attendance',{
		templateUrl : "js/view/attendance.php",
		controller	: 'attendance_ctrl'
	}).
	when('/teacherAttendance',{
		templateUrl : "js/view/teacherAttendance.php",
		controller	: 'teacherAttendance_ctrl'
	}).
	when('/teacherEditAttendance',{
		templateUrl : "js/view/teacherEditAttendance.php",
		controller	: 'teacherEditAttendance_ctrl'
	}).
	when('/addParent',{
		templateUrl : "js/view/add_parent.php",
		controller	: 'parent_form_ctrl'
	}).
	when('/allParentLog',{
		templateUrl : "js/view/parents_Log/allParentLog.php",
		controller	: 'allParent_ctrl'
	}).
	when('/parentEditForm/:id',{
		templateUrl : "js/view/parentEditForm.php",
		controller	: 'parentEditForm_ctrl'
	}).
	when('/parentLogSchoolSelect',{
		templateUrl : "js/view/parents_Log/parentLogSchool_select.php",
		controller	: 'parentLogSchoolSelect_ctrl'
	}).
	when('/parentLogSchoolWise/:school',{
		templateUrl : "js/view/parents_Log/allParentLog.php",
		controller	: 'allParent_ctrl'
	}).
	when('/parentLogClassSelect',{
		templateUrl : "js/view/parents_Log/parentClassSelect.php",
		controller	: 'teacher_log_class_select_ctrl'
	}).
	when('/parentLogClassWise/:class/:section',{
		templateUrl : "js/view/parents_Log/allParentLog.php",
		controller	: 'allParent_ctrl'
	}).
	when('/student_monthly_attendance',{
		templateUrl : "js/view/student_monthly_attendance.php",
		controller	: 'studentMonthly_attendance_report_ctrl'
	}).
	when('/teacher_monthly_attendance',{
		templateUrl : "js/view/teacher_monthly_attendance.php",
		controller	: 'teacherMonthly_attendance_report_ctrl'
	}).
	when('/student_weekly_attendance',{
		templateUrl : "js/view/student_weekly_attendance.php",
		controller	: 'studentWeekly_attendance_report_ctrl'
	}).
	when('/teacher_weekly_attendance',{
		templateUrl : "js/view/teacher_weekly_attendance.php",
		controller	: 'teacherWeekly_attendance_report_ctrl'
	}).
	when('/timetable_teacher',{
		templateUrl : "js/view/timetable_teacher.php",
		controller	: 'timetable_teacher_ctrl'
	}).
	when('/timetable_class',{
		templateUrl : "js/view/timetable_class.php",
		controller	: 'timetable_class_ctrl'
	}).


/*=================== Student Learning ===================*/
	when('/class_learning',{
		templateUrl : "js/view/class_learning.php",
		controller	: 'class_learning_ctrl'
	}).
	when('/class_learning_details',{
		templateUrl : "js/view/class_learning_details.php",
		controller	: 'class_learning_details_ctrl'
	}).

	when('/home_learning',{
		templateUrl : "js/view/home_learning.php",
		controller	: 'home_learning_ctrl'
	}).
	when('/home_learning_details',{
		templateUrl : "js/view/home_learning_details.php",
		controller	: 'home_learning_details_ctrl'
	}).
/*================/End Student Learning =================*/

/*================Teacher Account =================*/
	when('/studentLogTeacher',{
		templateUrl : "js/view/teacherAccount/studentLogTeacher.php",
		controller	: 'teacherStudentLog_ctrl'
	}).
	when('/teachersLogByClassTeacher',{
		templateUrl : "js/view/teacherAccount/teachersLogByClassTeacher.php",
		controller	: 'teacherLogByClassTeacher_ctrl'
	}).
	when('/parentsLogOfStudentsForClassTeacher',{
		templateUrl : "js/view/teacherAccount/parentsLogOfStudentsForClassTeacher.php",
		controller	: 'parentsLogOfStudentsForClassTeacher_ctrl'
	}).
	when('/studentAttendanceByClassTeacher',{
		templateUrl : "js/view/teacherAccount/studentAttendanceByClassTeacher.php",
		controller	: 'studentAttendanceByClassTeacher_ctrl'
	}).
	when('/studentEditAttendanceByClassTeacher',{
		templateUrl : "js/view/teacherAccount/studentAttendanceEditByClassTeacher.php",
		controller	: 'studentAttendanceEditByClassTeacher_ctrl'
	}).
	when('/attendanceWeeklyReportByClassTeacher',{
		templateUrl : "js/view/teacherAccount/attendanceWeeklyReportByClassTeacher.php",
		controller	: 'attendanceWeeklyReportByClassTeacher_ctrl'
	}).
	when('/class_learning_for_classTeacher',{
		templateUrl : "js/view/teacherAccount/class_learning_for_classTeacher.php",
		controller	: 'class_learning_for_classTeacher_ctrl'
	}).
	when('/home_learning_for_classTeacher',{
		templateUrl : "js/view/teacherAccount/home_learning_for_classTeacher.php",
		controller	: 'home_learning_for_classTeacher_ctrl'
	}).
	when('/createTest',{
		templateUrl : "js/view/assessmentForLearning/createTest.php",
		controller	: 'createTest_ctrl'
	}).
  when('/studentReportCard',{
		templateUrl : "js/view/assessmentForLearning/studentReportCard.php",
		controller	: 'studentReportCard_ctrl'
	}).
	when('/studentMarks',{
		templateUrl : "js/view/assessmentForLearning/studentMarks.php",
		controller	: 'studentMarks_ctrl'
	}).
  when('/studentStatus',{
		templateUrl : "js/view/assessmentForLearning/studentStatus.php",
		controller	: 'studentStatus_ctrl'
	}).
  when('/studentStatusRRT',{
		templateUrl : "js/view/assessmentForLearning/stuStatusReportTeacher.php",
		controller	: 'studentStatusReportTeacher_ctrl'
	}).
  when('/studentStatusReport',{
		templateUrl : "js/view/assessmentForLearning/stuStatusReport.php",
		controller	: 'studentStatusReport_ctrl'
	}).
/*================End Teacher Account =================*/


/*================ Parent Account =================*/
	when('/studentLogForParents',{
		templateUrl : "js/view/parentAccount/studentLogForParents.php",
		controller	: 'studentLogForParents_ctrl'
	}).
	when('/studentAttendanceReport',{
		templateUrl : "js/view/parentAccount/studentAttendanceReport.php",
		controller	: 'studentAttendanceReport_ctrl'
	}).
	when('/classLearning_parents',{
		templateUrl : "js/view/parentAccount/classLearning_parents.php",
		controller	: 'classLearning_parents_ctrl'
	}).
	when('/homeLearning_parents',{
		templateUrl : "js/view/parentAccount/homeLearning_parents.php",
		controller	: 'homeLearning_parents_ctrl'
	}).
	when('/postarticle',{
        templateUrl : "js/view/postarticle.php",
        controller  : 'postLog_Ctrl'
   	 }).
	when('/reportCard',{
        templateUrl : "js/view/assessmentForLearning/reportCard.php",
        controller  : 'reportCard_Ctrl'
   	 }).
	when('/sStatusReportPRT',{
        templateUrl : "js/view/assessmentForLearning/statusStatusReportPRT.php",
        controller  : 'studentStatusReportPRT_ctrl'
   	 }).
/*================ End Parent Account =================*/

	otherwise({
		redirectTo : '/dashboard'
	});
}]);
