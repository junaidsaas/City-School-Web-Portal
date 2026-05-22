ang_mod.controller('studentAttendanceByClassTeacher_ctrl', function($scope,$http,$timeout) {

	$scope.ansType = 'Present';
	$http.get('config/ajax/teacherAccount/getStudentForAttendance.php').success(function(data){
		$scope.studentData = data;
		console.log(data);
	});

	//=========================Date and Time Counter========================//
	$scope.clock = "loading clock..."; // initialise the time variable
    $scope.tickInterval = 1000 //ms
    var tick = function() {
        $scope.clock = Date.now() // get the current time
        $timeout(tick, $scope.tickInterval); // reset the timer
    }
    // Start the timer
    $timeout(tick, $scope.tickInterval);
	//======================/End Date and Time Counter======================//

});