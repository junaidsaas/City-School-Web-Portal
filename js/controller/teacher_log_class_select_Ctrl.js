ang_mod.controller('teacher_log_class_select_ctrl', function($scope,$http) {

    $http.get('js/json/classTotal.json').success(function(data){
       $scope.classData = data;
    });
    

	$scope.classSectionData = [];
      $scope.getSectionValue = function(classVal,index){
        $http.get('js/json/class_'+classVal+'_sec.json').success(function(data){
          $scope.classSectionData[index] = data;
          console.log(classVal + "-" + $scope.classSectionData);
          //console.log($scope.classSectionData.length)
        });
      }



})