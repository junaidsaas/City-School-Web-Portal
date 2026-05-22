ang_mod.controller('timetable_class_ctrl', function($scope,$http,$routeParams) {

	$scope.showClassArea = false;

	//==Getting School Date from JSON==//
      $http.get('js/json/school.json').success(function(data){
        $scope.schoolData = data;
      });
    //== End Getting School Date from JSON==//

    //== Getting Class Date from JSON==//
	  $scope.getClassValue = function(schoolVal){
	      $http.get('js/json/class_'+schoolVal+'.json?nocache='+(new Date()).getTime()).success(function(data){
	        $scope.classData = data;
	      });
	  }//End getClassValue Function
  	//== End Getting Class Date from JSON==//

    //== Getting Section Date from JSON==//
		$scope.getSectionValue = function(schoolVal,classVal){
			$scope.classUpdated = classVal;
			$scope.schoolUpdated = schoolVal;
			$scope.showClassArea = true;
			$http.get('js/json/class_'+classVal+'_sec.json?nocache='+(new Date()).getTime()).success(function(data){
				$scope.sectionData = data;//Set data on the specific index for ng-repeat
			});
			
		}//End getSectionValue Function
  	//== End Getting Section Date from JSON==//


  	$scope.timeTableClass = [];
  	$scope.getViewTable = function(index,classVal,sectionVal){
  		alert(classVal+"  -  "+sectionVal);
		$http.get('config/ajax/getTimeTableClassStudent.php?class='+classVal+'&sec='+sectionVal).success(function(data){
			$scope.timeTableClass[index] = data;
			console.log(index + " - " + $scope.timeTableClass[index]);
		});
  	}


});
