ang_mod.controller('home_learning_for_classTeacher_ctrl', function($scope,$http,Excel,$timeout,$mdDialog) {

	//Getting Class Learning Data from Database
	$http.get('config/ajax/teacherAccount/getHomeLearningDataForClassTeacher.php').success(function(data){$scope.homeLearningArr = data;
		//console.log(data);
	});


	//Geting Popup Dialog for Student View//
    $scope.showStudentMarkedDialog = function(ev,month,week,subject){
        $mdDialog.show({
            controller: dialogController,
            templateUrl: 'js/view/dialogs/insertStudentMarkedByClassTeacher_dialog.php?month='+month+'&week='+week+'&subject='+subject,
            parent: angular.element(document.body),
            targetEvent: ev,
            clickOutsideToClose:true,
        });
        
    };
    //Geting Popup Dialog for Student View//



function dialogController($scope,$mdDialog){
	
	$scope.status = "Not Submitted";
	$scope.showSavedBtnDisabled = [];


	$scope.name = "Dialog kashif";
	$scope.cancel = function() {$mdDialog.cancel();}


    $scope.getStudentDatawithMarked = function(month,week,subject){
        //Getting Class Learning Data from Database
        $http.get('config/ajax/teacherAccount/getAllStudentsForMarkedHomeWorkClassTeacher.php?month='+month+'&week='+week+'&subject='+subject).success(function(data){$scope.studentArr = data;
            console.log(data);
        });//end http get service
    }//End function


	/*==== Getting Class list for Teacher====*/
    $http.get('config/ajax/teacherAccount/getTeacherClassList.php').success(function(data){
          $scope.classList = data;
      });

    //Getting SectionList
    $scope.getSection = function(classVal){
    	$http.get('config/ajax/teacherAccount/getTeacherSectionListByClass.php?class='+classVal).success(function(data){
    		$scope.sectionList = data;
    		//if class is nont than set selectbox default value none
    		if($scope.sectionList.length <= 0){$scope.search.section = "";}
		});
    }


    $scope.postStatus = function(index,id,regNo,status,marks,month,week,subject){
    	//console.log(id+" "+regNo+" "+status+" "+marks);
    	$http.post('config/ajax/teacherAccount/postStudentMarks.php?id='+id+'&regNo='+regNo+'&status='+status+'&marks='+marks+'&month='+month+'&week='+week+'&subject='+subject).success(function(res){
    		console.log(res);
    		$scope.showSavedBtnDisabled[index] = true;
    	});
        //$scope.getStudentDatawithMarked(month,week,subject);

    }


    $scope.showSavedButton = function(index){$scope.showSavedBtnDisabled[index] = false;}

}//End Dialog controller





});

