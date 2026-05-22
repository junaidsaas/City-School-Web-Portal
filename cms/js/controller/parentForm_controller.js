ang_mod.controller('parent_form_ctrl', function($scope,$http,$rootScope,functionService,Notification) {
$scope.showHints = true;

$scope.schoolDataRepeat = [{}];
$scope.stuRegNo = [];
$scope.classData = [];
$scope.classSectionData = [];
$scope.studentList = [];

$scope.phoneNo = [{}];
$scope.MobNo = [{}];
$scope.email = [{}];

	//Getting School Data from JSON
	$http.get('../js/json/school.json').success(function(data){
       $scope.schoolData = data;
     });

  $scope.getClassDatafromSchool = function(classVal,index){
      $http.get('../js/json/class_'+classVal+'.json').success(function(data){
       $scope.classData[index] = data;
       console.log($scope.classData[index]);
     });
  }

    $scope.getClassSectionData = function(classVal,index){
      $http.get('../js/json/class_'+classVal+'_sec.json').success(function(data){
       $scope.classSectionData[index] = data;
       console.log($scope.classSectionData[index]);
     });
  }

  $scope.getClassSectionStudentData = function(classVal,section,index){
      $http.get('../config/ajax/getStudentLogData_class_wise.php?class='+classVal+'&sec='+section).success(function(data){
       $scope.studentList[index] = data;
       console.log(classVal+"  "+section);
       console.log($scope.studentList[index]);
     });
  }

  $scope.getstudentRegNo = function(sid,index){
  		$scope.stuRegNo[index] = sid;
       console.log(sid);
       console.log($scope.stuRegNo[index] + "  " + index);
  }


	$scope.addMoreElement = function(array){
	  functionService.addMoreElement(array);
	}

	$scope.removeElement = function(array,item){
	  functionService.removeElement(array,item);
	}
	$scope.removeStuRegNoIndex = function(index){
		functionService.removeElement($scope.stuRegNo,index);//Removing stuRegNo data on same index
	}


    $scope.getSuccessMsg = function(){
      if($rootScope.session == "avail"){
        Notification.success({message: 'Parent has been updated successfully.',title: 'Success!'});
      }
      $rootScope.session = "not-avail";
    }


        /*===============================================================*/
                //Checking Email available---------------//
                $http.get('../config/ajax/getEmails.php').success(function(data){
                    $scope.list2 = data;
                    console.log($scope.list2);
                 });
                //Checking Email available---------------//
                $scope.checkEmail = function(){
                    var i = null;
                    for(i=0; i < $scope.list2.length; i++){
                        if($scope.list2[i].username == $scope.userEmail){
                            $scope.emailError = "This username already exists";
                            $scope.emailValid = "false";
                            break;
                        }else{
                            $scope.emailError = "";
                            $scope.emailValid = "true";
                        }
                    }
                }
                //Checking Email available---------------//
              /*===============================================================*/




})