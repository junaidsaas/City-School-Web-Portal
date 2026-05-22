ang_mod.controller('reportCard_Ctrl', function($scope,$http,Notification,$mdDialog){

  $scope.name = "kashif";

        $http.get('config/ajax/parentAccount/getStudentsForParent.php').success(function(data){
              $scope.list = data;
              console.log($scope.list);
        });

    //Getting Test, Month and year
    $http.get('js/json/testCatList.json').success(function(data){$scope.testExamList = data;});
    $scope.months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];;
    $scope.getYears = function(){
      $scope.years = [];
      var today = new Date().getFullYear();
      for (var i=0; i <= 5; i++) {$scope.years.push(today+i);}
    }//End if condition
    $scope.getYears();


    $scope.getStudentInfo = function(index){
      $scope.stuNameReport = $scope.list[index].name;
      $scope.stuClassReport = $scope.list[index].class;
      $scope.stuSectionReport = $scope.list[index].section;
      $scope.stuSchoolReport = $scope.list[index].school;
      $scope.stuRegNoReport = $scope.list[index].regNo;
      $scope.stuIdReport = $scope.list[index].id;
    }//End function



    $scope.getStuReportCardData = function(examType,month,year){

        $http.get('config/ajax/assessmentForLearning/getReportCardData.php?stuRefId='+$scope.stuIdReport+'&stuRegNo='+$scope.stuRegNoReport+'&examType='+examType+'&month='+month+'&year='+year).success(function(data){
              
              if(typeof data == 'string'){
                $scope.reportData = [];
                $scope.showReport = false;
              }else{
                $scope.reportData = data;
                $scope.showReport = true;
              }
              
        });//End get http service      
    }//End function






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