ang_mod.controller('studentStatusReport_ctrl', function($scope,$http,$mdDialog){

   $http.get('js/json/classTotal.json').success(function(data){
     $scope.classList = data;//Set data on the specific index for ng-repeat
   });

   $scope.getSection = function(sclass){
     $http.get('js/json/class_'+sclass+'_sec.json').success(function(data){
       $scope.sectionList = data;//Set data on the specific index for ng-repeat
     });
   }



$scope.getStudentList = function(sclass,section){
  $scope.status_date = document.getElementById('single_cal6').value;
    $http.get('config/ajax/assessmentForLearning/studentStatusReportTeacher.php?class='+sclass+'&section='+section+'&status_date='+$scope.status_date).success(function(data){
      $scope.list = data;
      console.log($scope.list);
        $http.get('js/json/class_'+sclass+'_sub.json').success(function(data){
          $scope.subjectList = data;
        });
    });
}//End function



$scope.addStudentStatus = function(subject,status,refid,regNo,name,fname,sclass,sSection,status_date,index){
  var stuName = name+" "+fname;
  var status_date = document.getElementById('single_cal6').value;
  var sclass = $scope.classList[sclass];
  $http.get('config/ajax/assessmentForLearning/postStudentStatus.php?subject='+subject+'&status='+status+'&refid='+refid+'&regNo='+regNo+'&stuName='+stuName+'&sclass='+sclass+'&sSection='+sSection+'&status_date='+status_date).success(function(data){
    console.log(data);
    $scope.getStudentList(index);
  });
}//End Function
      $(document).ready(function() {

        //Date Picker==================
        $('#single_cal6SSR').daterangepicker({
          singleDatePicker: true,
           format: 'DD-MM-YYYY'
          //calender_style: "picker_3" // There are 1-4 styles for date picker
        }, function(start, end, label) {
          console.log(start.toISOString(), end.toISOString(), label);
        });
    //End Date Picker============

    //jquery.inputmask
        $(":input").inputmask();

      });




 //Geting Popup Dialog for Trash to Fresh//
    $scope.getLegend = function(ev,id){
        $mdDialog.show({
            controller: DialogController,
            templateUrl: 'dialog/studentStatusLegend.php',
            parent: angular.element(document.body),
            targetEvent: ev,
            clickOutsideToClose:true,
        });
        
    };
    //Geting Popup Dialog for Trash to Fresh//


});
