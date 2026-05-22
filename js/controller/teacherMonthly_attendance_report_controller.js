ang_mod.controller('teacherMonthly_attendance_report_ctrl', function($scope,$http,$mdDialog) {

$scope.showAtt = false;

 //Geting Popup Dialog for Trash to Fresh//
    $scope.getLegend = function(ev,id){
        $mdDialog.show({
            controller: DialogController,
            templateUrl: 'dialog/student_monthly_att_dialog.php',
            parent: angular.element(document.body),
            targetEvent: ev,
            clickOutsideToClose:true,
        });
        
    };
    //Geting Popup Dialog for Trash to Fresh//

  $scope.getTeacherNameByRegNo = function(regNo){
      $http.get('config/ajax/getTeacherInfoByReg.php?reg='+regNo).success(function(data){
       $scope.teaInfo = data;
       console.log($scope.teaInfo);
     });
  }


  $scope.getMonth = function(regNo){
      $scope.getMonth = document.getElementById('AltMonthFieldTea').value;
      $scope.showAtt = true;
      //$http.get('config/ajax/getStudentAttendanceData.php?reg='+regNo+'&month='+selectedMonth).success(function(data){
        //console.log(regNo +" - "+  selectedMonth);
        //$scope.attendanceData = data;
        //console.log($scope.attendanceData);
     //});
  }





      //Jquery Month Picker=====//
      var months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];;
      var date = new Date();
      var currentMonthYear = months[date.getMonth()] + ', ' + date.getFullYear();
      $('#AltMonthFieldTea').MonthPicker({
        SelectedMonth: currentMonthYear,
        MonthFormat: 'MM, yy', // Short month name, Full year.
        AltFormat: 'mm-yy', // ODBC time stamp.
        AltField: '#month' // Selector for hidden input.
      });
      // End Jquery Month Picker=====//

})