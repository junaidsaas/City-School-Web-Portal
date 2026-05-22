ang_mod.controller('teacherAttendance_ctrl', function($scope,$http,$timeout) {
	
$scope.ansType = 'Present';
$scope.showAttTable = false;
$scope.selectedSchool = "";

  $http.get('js/json/school.json').success(function(data){
    $scope.schoolData = data;
  });

	$scope.getTeacherBySchool = function(selectedSchool){
		$scope.currentDate = document.getElementById('single_cal4').value;
		$scope.showAttTable = !$scope.showAttTable;
		$http.get('config/ajax/getTeacherForAttendance.php?school='+selectedSchool+'&date='+$scope.currentDate).success(function(data){
	       $scope.teacherData = data;
	       console.log($scope.teacherData);
	    });
	}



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
        $('#single_cal4').daterangepicker({
          singleDatePicker: true,
           format: 'DD-MM-YYYY'
          //calender_style: "picker_3" // There are 1-4 styles for date picker
        }, function(start, end, label) {
          console.log(start.toISOString(), end.toISOString(), label);
        });
		//End Date Picker============

		//jquery.inputmask
        $(":input").inputmask();

      });
     


});