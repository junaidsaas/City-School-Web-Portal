ang_mod.controller('class_learning_details_ctrl', function($scope,$http,$mdDialog,$rootScope,Notification) {
	
	//Array for Edit element in ng-repeat
    $scope.editFields = [];
    $scope.monthArray = ['January','February','March','April','May','June','July','August','September','October','November','December'];

	//Getting Class Learning Data from Database
	$http.get('config/ajax/getClassLearningData.php').success(function(data){$scope.classLearningArr = data;});

	//Geting Popup Dialog for Student View//
    $scope.deleteClassLearningResource = function(ev,id){
        $mdDialog.show({
            controller: DialogController,
            templateUrl: 'js/view/dialogs/class_learning_Delete_dialog.php?id='+id,
            parent: angular.element(document.body),
            targetEvent: ev,
            clickOutsideToClose:true,
        });
        
    };
    //Geting Popup Dialog for Student View//



    //Change States by Posting new status
    $scope.change_status = function(id,status){
    	$http.post('config/ajax/class_learning_change_status.php?id='+id+'&status='+status).success(function(res){
			//Getting Class Learning Data from Database
			$http.get('config/ajax/getClassLearningData.php').success(function(data){$scope.classLearningArr = data;});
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
        $http.get('config/ajax/getClassLearningData.php').success(function(data){
            $scope.classLearningArr = data;
            //Setting Variables foe edit fields
            //$scope.classVal = $scope.classLearningArr[index].class;
            $scope.month = $scope.classLearningArr[index].month.substr(0,$scope.classLearningArr[index].month.length-6);
            $scope.year = $scope.classLearningArr[index].month.substr($scope.classLearningArr[index].month.length-4,4);
            
                //Setting Week number according to month for ng-repeat========================================//
                $scope.weekArray = $scope.getWeeksInMonth($scope.year,$scope.monthArray.indexOf($scope.month)+1);
                //============================================================================================//
                //Setting Subjects according to Class for ng-repeat========================================//
                $http.get('js/json/class_'+$scope.classVal+'_sub.json').success(function(data){$scope.subjectsArr = data;});
                //============================================================================================//

            $scope.week = $scope.classLearningArr[index].week;
            $scope.subject = $scope.classLearningArr[index].subject;
            $scope.topic = $scope.classLearningArr[index].topic;
            $scope.details = $scope.classLearningArr[index].details;

            $scope.getSubject($scope.classLearningArr[index].class);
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
    {Notification.success({message: 'Resource has been Updated',title: 'Success!'});}
    $rootScope.session = "not-avail";}



});
