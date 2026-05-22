ang_mod.controller('home_learning_details_ctrl', function($scope,$http,$mdDialog,$rootScope,Notification) {

	
	//Array for Edit element in ng-repeat
    $scope.editFields = [];
    $scope.monthArray = ['January','February','March','April','May','June','July','August','September','October','November','December'];

	//Getting Class Learning Data from Database
	$http.get('config/ajax/getHomeLearningData.php').success(function(data){$scope.homeLearningArr = data;});

	//Geting Popup Dialog for Student View//
    $scope.deleteHomeLearningResource = function(ev,id){
        $mdDialog.show({
            controller: DialogController,
            templateUrl: 'js/view/dialogs/home_learning_Delete_dialog.php?id='+id,
            parent: angular.element(document.body),
            targetEvent: ev,
            clickOutsideToClose:true,
        });
        
    };
    //Geting Popup Dialog for Student View//



    //Change States by Posting new status
    $scope.change_status = function(id,status){
        $http.post('config/ajax/home_learning_change_status.php?id='+id+'&status='+status).success(function(res){
            //Getting Class Learning Data from Database
            $http.get('config/ajax/getHomeLearningData.php').success(function(data){$scope.homeLearningArr = data;});
        });
    }
    //End Change States by Posting new status



    //====Getting Week Number by month ===========//
    //note: month is 0 based, just like Dates in js
    $scope.getWeeksInMonth = function(year, month_number)
    {var firstOfMonth = new Date(year, month_number-1, 1);
     var lastOfMonth = new Date(year, month_number, 0);
     var used = firstOfMonth.getDay() + lastOfMonth.getDate();
     var monthNumber =  Math.ceil( used / 7);
     var weekArray = [];for (var i=1; i <= monthNumber; i++) {weekArray.push("Week " + i);}
     return weekArray;}    
    //====Getting Week Number by month ===========//



    //Show Edit Element and Set there values
    $scope.editShowFields = function(index){
		$scope.editFields[index] = true;
        //Getting All Classes
		$http.get('js/json/classTotal.json').success(function(data){$scope.classData = data;});
        //Getting Class Learning Data from Database
        $http.get('config/ajax/getHomeLearningData.php').success(function(data){
            $scope.homeLearningArr = data;
            //Setting Variables foe edit fields
            //$scope.classVal = $scope.homeLearningArr[index].class;
            $scope.month = $scope.homeLearningArr[index].month.substr(0,$scope.homeLearningArr[index].month.length-6);
            $scope.year = $scope.homeLearningArr[index].month.substr($scope.homeLearningArr[index].month.length-4,4);
            
                //Setting Week number according to month for ng-repeat========================================//
                $scope.weekArray = $scope.getWeeksInMonth($scope.year,$scope.monthArray.indexOf($scope.month)+1);
                //============================================================================================//
                //Setting Subjects according to Class for ng-repeat========================================//
                $http.get('js/json/class_'+$scope.classVal+'_sub.json').success(function(data){$scope.subjectsArr = data;});
                //============================================================================================//

            $scope.week = $scope.homeLearningArr[index].week;
            $scope.subject = $scope.homeLearningArr[index].subject;
            $scope.topic = $scope.homeLearningArr[index].topic;
            $scope.details = $scope.homeLearningArr[index].details;
            $scope.totalMarks = $scope.homeLearningArr[index].totalMarks;

            $scope.getSubject($scope.homeLearningArr[index].class);
        });
    }
    //End Show Edit Element and Set there values



    $scope.getWeekArray = function(year, month)
    {$scope.weekArray = $scope.getWeeksInMonth(year,$scope.monthArray.indexOf(month)+1);}

    $scope.getSubject = function(classVal)
    {$http.get('js/json/class_'+classVal+'_sub.json').success(function(data){$scope.subjectsArr = data;});}

    //Hide Edit Element 
    $scope.editHideField = function(index){$scope.editFields[index] = false;}

    $scope.getSuccessMsg = function()
    {if($rootScope.session == "avail")
    {Notification.success({message: 'HW has been Updated',title: 'Success!'});}
    $rootScope.session = "not-avail";}





});
