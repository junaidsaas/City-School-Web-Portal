ang_mod.controller('studentReportCard_ctrl', function($scope,$http,$mdDialog){
  $scope.name  = "Kashif";

   $http.get('js/json/classTotal.json').success(function(data){
     $scope.classList = data;//Set data on the specific index for ng-repeat
   });

   $scope.getSection = function(sclass){
     $http.get('js/json/class_'+sclass+'_sec.json').success(function(data){
       $scope.sectionList = data;//Set data on the specific index for ng-repeat
     });
   }

   $scope.getStudentRegNo = function(selectedClass,selectedSection){
 		$http.get('config/ajax/assessmentForLearning/getStudentListByClassAndSection.php?class='+selectedClass+'&sec='+selectedSection).success(function(data){
 	       $scope.list = data;
         $scope.stuGegNoList = [];
         for (var i=0; i<$scope.list.length; i++) {
            $scope.stuGegNoList.push($scope.list[i].regNo);
         }//End for loop

         console.log($scope.stuGegNoList);
 	    });
 	}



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
    console.log(index);
    $scope.stuNameReport = $scope.list[index].name;
    $scope.stuClassReport = $scope.list[index].class;
    $scope.stuSectionReport = $scope.list[index].section;
    $scope.stuSchoolReport = $scope.list[index].school;
    $scope.stuRegNoReport = $scope.list[index].regNo;
    $scope.stuIdReport = $scope.list[index].id;
  }//End function


  $scope.getStuReportCardData = function(examType,month,year){

      $http.get('config/ajax/assessmentForLearning/getReportCardData.php?stuRefId='+$scope.stuIdReport+'&stuRegNo='+$scope.stuRegNoReport+'&examType='+examType+'&month='+month+'&year='+year).success(function(data){
        console.log(data);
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
