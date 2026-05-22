ang_mod.controller('attendance_ctrl', function($scope,$http,$timeout) {
	
$scope.ansType = 'Present';
$scope.selectedClass = "-Select Class-";
$scope.selectedSection = "-Select Section-";


	$scope.selectedClass = "-Select Class-";
	$scope.showAttTable = false;

	$http.get('js/json/classTotal.json').success(function(data){
       $scope.classData = data;
    });



	$scope.getStudentsByClass = function(selectedClass,selectedSection){
		$scope.currentDate = document.getElementById('single_cal5').value;
		$scope.showAttTable = !$scope.showAttTable;
		$http.get('config/ajax/teacherAccount/getStudentForAttendance.php?class='+selectedClass+'&sec='+selectedSection+'&date='+$scope.currentDate).success(function(data){
	       $scope.studentData = data;
	    });

	}


  $scope.getSectionValue = function(classVal){
     $http.get('js/json/class_'+classVal+'_sec.json').success(function(data){
       $scope.sectionData = data;//Set data on the specific index for ng-repeat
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
        $('#single_cal5').daterangepicker({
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








})