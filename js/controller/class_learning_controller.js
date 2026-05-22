ang_mod.controller('class_learning_ctrl', function($scope,$http,$rootScope,Notification) {

	//Default values
	$scope.school = "";
	$scope.classVal = "";
	$scope.monthC = "";
	
	//Getting School Data
	$http.get('js/json/school.json').success(function(data){$scope.schoolData = data;});

	$scope.getClassValue = function(schoolVal)
	{$http.get('js/json/class_'+schoolVal+'.json').success(function(data){$scope.classData = data;});}

	$scope.getSubject = function(classVal)
	{$http.get('js/json/class_'+classVal+'_sub.json').success(function(data){$scope.subject = data;});}



	//====Getting Week Number by month ===========//
	//note: month is 0 based, just like Dates in js
	$scope.getWeeksInMonth = function(year, month_number)
	{var firstOfMonth = new Date(year, month_number-1, 1);
	 var lastOfMonth = new Date(year, month_number, 0);
	 var used = firstOfMonth.getDay() + lastOfMonth.getDate();
	 return Math.ceil( used / 7);}    
	//====Getting Week Number by month ===========//
	

	$scope.getWeekArray = function(){
		var monthWithYear = document.getElementById('selectMonth').value;
		var monthWithYearLength = monthWithYear.length;
		var month = monthWithYear.substr(0, monthWithYearLength-6);
		var year  = monthWithYear.substr(monthWithYearLength-4, monthWithYearLength);
		//Getting month number
		$scope.monthArr = ['','January','February','March','April','May','June','July','August','September','October','November','December'];
		var monthNumber = $scope.getWeeksInMonth(year,$scope.monthArr.indexOf(month));
		$scope.weekArray = [];
		for (var i=1; i <= monthNumber; i++) {
			$scope.weekArray.push("Week " + i);
		}
	}


    $scope.getSuccessMsg = function()
    {	if($rootScope.session == "avail")
    	{Notification.success({message: 'Resource has been saved',title: 'Success!'});}
     $rootScope.session = "not-avail";}








   

    $('#selectMonth').MonthPicker({
        //SelectedMonth: 'Jan, 2016',
        MonthFormat: 'MM, yy', // Short month name, Full year.
        AltFormat: 'mm-yy', // ODBC time stamp.
        AltField: '#serverValue2' // Selector for hidden input.
    });








});
