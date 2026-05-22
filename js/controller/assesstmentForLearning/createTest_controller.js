ang_mod.controller('createTest_ctrl', function($scope,$http,Notification){

  $scope.test = {};
  $scope.submitTest = function(){
    $http.post('config/ajax/assessmentForLearning/postTest.php',{"submitData": $scope.test}).success(function(res){
      Notification.success({message: 'Test has been submitted successfully.',title: 'Success!'});
      $scope.test = {};
      $scope.getTestList();
    });
  }

      $http.get('js/json/classTotal.json').success(function(data){
        $scope.allClass = data;
      });

	  $scope.getSectionValue = function(classVal){
	  	$http.get('js/json/class_'+classVal+'_sec.json').success(function(data){
	       $scope.classSectionData = data;
	     });
 		$http.get('js/json/class_'+classVal+'_sub.json').success(function(data){
	       $scope.subjData = data;//Set data on the specific index for ng-repeat
    	});
	  }//End function


  //Getting Test, Month and year
  $http.get('js/json/testCatList.json').success(function(data){$scope.testList = data;});

  $scope.months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];;
  $scope.getYears = function(){
    $scope.years = [];
    var today = new Date().getFullYear();
    for (var i=0; i <= 5; i++) {$scope.years.push(today+i);}
  }//End if condition
  $scope.getYears();




  $scope.getTestList = function(){
    $http.get('config/ajax/assessmentForLearning/createdTestList.php').success(function(data){$scope.createdTestList = data;});
  }//end function
  $scope.getTestList();

  $scope.getSpecificDate = function(id){
    $http.get('config/ajax/assessmentForLearning/specificTestRecord.php?id='+id).success(function(data){
      if(typeof data == 'object'){
        data.totalMarks = parseInt(data.totalMarks);
        data.passingMarks = parseInt(data.passingMarks);
        $scope.getSectionValue(data.class);
        $scope.test = data;
        $scope.showEditBtn = true;
      }else{
        $scope.showEditBtn = false;
        $scope.test = {};
        Notification.error({message: 'This test has been used, you can not edit or delete.',title: 'Error'});
      }

    });
  }//end function

  $scope.updateTestRecord = function(){
    $http.post('config/ajax/assessmentForLearning/updateSpecificTestRecord.php',{"submitData": $scope.test}).success(function(res){
      if(res.trim() == 'Update'){Notification.success({message: 'Test has been updated successfully.',title: 'Success!'});}
      else{Notification.error({message: res,title: 'Error!'});}
      $scope.showEditBtn = false;
      $scope.test = {};
      $scope.getTestList();
    });
  }//End function

  $scope.deleteSpecificData = function(id){
    $http.get('config/ajax/assessmentForLearning/deleteSpecificTestRecord.php?id='+id).success(function(data){
        if(data.trim() == 'false'){
            Notification.error({message: 'This test has been used, you can not edit or delete.',title: 'Error'});
        }else{
            Notification.success({message: 'Test has been deleted.',title: 'Success!'});
            $scope.getTestList();
        }
      });
  }//End function



});
