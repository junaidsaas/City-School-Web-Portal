 ang_mod.controller('userLog_Ctrl', function($scope,$http,$timeout){

 $http.get('config_cms/ajax/getAllUsers.php').success(function(data){
      
          $scope.list = data;
          $scope.currentPage = 1; //current page
          $scope.entryLimit = 5; //max no of items to display in a page
          $scope.filteredItems = $scope.list.length; //Initially for no filter  
          $scope.totalItems = $scope.list.length;
      });    
      $scope.setPage = function(pageNo) {
          $scope.currentPage = pageNo;
      };
      $scope.filter = function() {
          $timeout(function() { 
              $scope.filteredItems = $scope.filtered.length;
          }, 10);
      };
      $scope.sort_by = function(predicate) {
          $scope.predicate = predicate;
          $scope.reverse = !$scope.reverse;
      };




                /*===============================================================*/
                //Checking Email available---------------//
                $http.get('../config/ajax/getEmails.php').success(function(data){
                    $scope.list2 = data;
                    console.log($scope.list2);
                 });
                //Checking Email available---------------//
                $scope.checkEmail = function(){
                    var i = null;
                    for(i=0; i < $scope.list2.length; i++){
                        //alert($scope.list[i].userId);
                        if($scope.list2[i].username == $scope.inputEmail){
                            $scope.emailError = "This username already exists | ";
                            $scope.emailValid = "false";
                            break;
                        }else{
                            $scope.emailError = "";
                            $scope.emailValid = "true";
                        }
                    }
                }
                //Checking Email available---------------//
              /*===============================================================*/



//================== Add existng user ==================//
  $scope.showExistingUserDiv = false;
  $scope.showExistingUserForm = function(){
    $scope.showExistingUserDiv = !$scope.showExistingUserDiv;
  }


$scope.getexistingUser = function(regNo,dbTableName){
      if(dbTableName == 'teacherInfo'){
          $http.get('../config/ajax/getTeacherInfoByReg.php?reg='+regNo).success(function(data){
              $scope.existUserFname = data.tname;
              $scope.existUserLname = data.tfname;
              $scope.existUserRole  = data.role;
              $scope.existUserImg   = data.teaImage;
              $scope.existUserId    = data.id;
          });
      }//End Teacher Info

      if(dbTableName == 'parentInfo'){
          $http.get('../config/ajax/getParentInfoByRegNo.php?reg='+regNo).success(function(data){
              $scope.existUserFname = data.fatherName;
              $scope.existUserLname = "";
              $scope.existUserRole  = "Parent";
              $scope.existUserImg   = data.parImage;
              $scope.existUserId    = data.id;
          });
      }//End Teacher Info



}//end Function



});