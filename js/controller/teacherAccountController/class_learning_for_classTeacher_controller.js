ang_mod.controller('class_learning_for_classTeacher_ctrl', function($scope,$http,Excel,$timeout,$mdDialog) {

	//Getting Class Learning Data from Database
	$http.get('config/ajax/teacherAccount/getClassLearningDataForClassTeacher.php').success(function(data){$scope.classLearningArr = data;
		console.log(data);
	});

});
