ang_mod.controller('teacherEditAttendance_ctrl', function($scope,$rootScope,$http,$timeout,Notification) {



    $scope.getSuccessMsg = function(){
      if($rootScope.session == "avail"){Notification.success({message: 'Student Attendance has been updated.',title: 'Success!'});}
     $rootScope.session = "not-avail";
    }


	$scope.getTeacherDataFromAttendance = function(regNo){
		var date = document.getElementById('single_cal5').value;
		$http.get('config/ajax/getTeacherFormAttendanceTable.php?reg='+regNo+'&date='+date).success(function(data){
			$scope.teacherDataStatus = data;
			//console.log(data);
			$scope.changeStatus = $scope.teacherDataStatus.status;

			$http.get('config/ajax/getTeacherInfoByReg.php?reg='+regNo).success(function(data2){$scope.teacherDataInfo = data2;/*console.log(data2);*/});

		});
	}//End getStudentDataFromAttendance


	//Getting current data and time======//
	var today = new Date();

	var dd = today.getDate();
	var mm = today.getMonth()+1; 
	var yyyy = today.getFullYear();
	if(dd<10){dd='0'+dd} 
	if(mm<10){mm='0'+mm} 
	var localDate = dd+'-'+mm+'-'+yyyy;

	$scope.cDate = localDate;
	//Getting current data and time======//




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



$(document).ready(function() {
      	//Date Picker==================
        $('#single_cal5').daterangepicker({
          singleDatePicker: true,
           format: 'DD-MM-YYYY'
          //calender_style: "picker_3" // There are 1-4 styles for date picker
        }, function(start, end, label) {
        	$scope.getTeacherDataFromAttendance($scope.teaReg);
          console.log(start.toISOString(), end.toISOString(), label);
        });
		//End Date Picker============

		//jquery.inputmask

});



})