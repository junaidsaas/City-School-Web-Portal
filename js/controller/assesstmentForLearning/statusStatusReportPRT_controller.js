ang_mod.controller('studentStatusReportPRT_ctrl', function($scope,$http,Notification,$mdDialog){


        $http.get('config/ajax/parentAccount/getStudentsForParent.php').success(function(data){
              $scope.list = data;
              console.log($scope.list);
        });

/*    //Getting Test, Month and year
    $http.get('js/json/testCatList.json').success(function(data){$scope.testExamList = data;});
    $scope.months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];;
    $scope.getYears = function(){
      $scope.years = [];
      var today = new Date().getFullYear();
      for (var i=0; i <= 5; i++) {$scope.years.push(today+i);}
    }//End if condition
    $scope.getYears();
*/

    $scope.getStudentInfo = function(index){
      $scope.stuNameReport = $scope.list[index].name;
      $scope.stuClassReport = $scope.list[index].class;
      $scope.stuSectionReport = $scope.list[index].section;
      $scope.stuSchoolReport = $scope.list[index].school;
      $scope.stuRegNoReport = $scope.list[index].regNo;
      $scope.stuIdReport = $scope.list[index].id;
    }//End function



    $scope.getStuStatusReport = function(index){
      $scope.getStudentInfo(index);
      $scope.statusDate = document.getElementById('single_cal6').value;
      var stuRegNoReport = $scope.list[index].regNo;

        $http.get('config/ajax/assessmentForLearning/studentStatusReportPRT.php?regNo='+stuRegNoReport+'&status_date='+$scope.statusDate).success(function(data){
          $scope.statusReport = data;
        });//End get http service
    }//End function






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



  //Dialog Controllers
function DialogController($scope,$mdDialog,$http) {
    $scope.cancel = function() {
        $mdDialog.cancel();
    }
}






      $(document).ready(function() {

        //Date Picker==================
        $('#single_cal6PRT').daterangepicker({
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





});