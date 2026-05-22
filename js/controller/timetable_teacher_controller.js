ang_mod.controller('timetable_teacher_ctrl', function($scope,$http,$routeParams) {

	$scope.showTeacherArea = false;

	//==Getting School Date from JSON==//
      $http.get('js/json/school.json').success(function(data){
        $scope.schoolData = data;
      });
    //== End Getting School Date from JSON==//

    //== Getting Class Date from JSON==//
	  $scope.getClassValue = function(schoolVal){
	      $http.get('js/json/class_'+schoolVal+'.json').success(function(data){
	        $scope.classData = data;
	      });
	  }//End getClassValue Function
  	//== End Getting Class Date from JSON==//

    //== Getting Section Date from JSON==//
		$scope.getSectionValue = function(classVal){
			$http.get('js/json/class_'+classVal+'_sec.json').success(function(data){
				$scope.sectionData = data;//Set data on the specific index for ng-repeat
			});
		}//End getSectionValue Function
  	//== End Getting Section Date from JSON==//


  	$scope.getTeacherData = function(schoolVal,classVal,sectionVal){
  		$scope.showTeacherArea = true;
		$http.get('config/ajax/getTeacherDataClassSection_with_all.php?school='+schoolVal+'&class='+classVal+'&sec='+sectionVal).success(function(data){
			$scope.teachersData = data;//Set data on the specific index for ng-repeat
			console.log($scope.stuData);
		});
  	}

});
