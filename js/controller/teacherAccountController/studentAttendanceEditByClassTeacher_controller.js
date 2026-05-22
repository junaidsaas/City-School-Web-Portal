ang_mod.controller('studentAttendanceEditByClassTeacher_ctrl', function($scope,$rootScope,$http,$timeout,Notification) {

    $scope.getSuccessMsg = function(){
      if($rootScope.session == "avail"){Notification.success({message: 'Student Attendance has been updated.',title: 'Success!'});}
     $rootScope.session = "not-avail";
    }


	$scope.getStudentDataFromAttendance = function(regNo){
		$http.get('config/ajax/teacherAccount/getStudentFormAttendanceTable.php?reg='+regNo).success(function(data){
			$scope.studentDataStatus = data;
			console.log(data);
			$scope.changeStatus = $scope.studentDataStatus.status;

			$http.get('config/ajax/teacherAccount/studentDataByRegNoForAttenEdit.php?reg='+regNo).success(function(data2){$scope.studentDataInfo = data2;console.log(data2);});

		});
	}//End getStudentDataFromAttendance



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