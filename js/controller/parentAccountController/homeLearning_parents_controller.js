ang_mod.controller('homeLearning_parents_ctrl', function($scope,$http) {

//Getting Class Learning Data from Database
	$http.get('config/ajax/parentAccount/getHomeLearningDataForParents.php').success(function(data){$scope.homeLearningArr = data;
		//console.log(data);
	});


})