ang_mod.controller('classLearning_parents_ctrl', function($scope,$http) {

	//Getting Class Learning Data from Database
	$http.get('config/ajax/parentAccount/getClassLearningDataForParents.php').success(function(data){$scope.classLearningArr = data;
		console.log(data);
	});


})