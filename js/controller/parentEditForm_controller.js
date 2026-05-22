ang_mod.controller('parentEditForm_ctrl', function($scope,$http,$routeParams,$rootScope,functionService,Notification) {

	$scope.id = $routeParams.id;

    $scope.getSuccessMsg = function(){
      if($rootScope.session == "avail"){
        Notification.success({message: 'Parent has been updated successfully.',title: 'Success!'});
      }
     $rootScope.session = "not-avail";
    }


    $http.get('config/ajax/getParentForEdit.php?id='+$scope.id).success(function(data){
    	$scope.list = data;
    	console.log($scope.list[0].regNo);

    	//Setting VAriables on view
    	$scope.regNo = $scope.list[0].regNo;
    	$scope.fatherName = $scope.list[0].fatherName;
    	$scope.gurdianName = $scope.list[0].gurdianName;
    	$scope.gender = $scope.list[0].gender;
    	$scope.occupation = $scope.list[0].occup;
    	$scope.designation = $scope.list[0].desig;
    	$scope.organization = $scope.list[0].organization;
    	$scope.nic = $scope.list[0].nic;

		$scope.convertToArrayEmailPhoneMobile(
			$scope.list[0].email,
			$scope.list[0].phone,
			$scope.list[0].mobNo
		);


		$scope.schoolClassAndSectionsStringToArray(
			$scope.list[0].school,
			$scope.list[0].class,
			$scope.list[0].section,
			$scope.list[0].stuName,
			$scope.list[0].stuRegNo
		);    	

	});



$scope.schoolClassAndSectionsStringToArray = function(school,classS,sectionArr,stuName,stuReg){
	$scope.schoolArr = school.split("=>");
	$scope.classSArr = classS.split("=>");
	$scope.sectionArrArr = sectionArr.split("=>");
	$scope.stuNameArr = stuName.split("=>");	
	$scope.stuRegArr = stuReg.split("=>");


        if($scope.schoolArr.length > 0){
            for(var i=0; i<=$scope.classSArr.length-1; i++){

            $scope.getClassDatafromSchool($scope.schoolArr[i],i);
            $scope.getClassSectionData($scope.classSArr[i],i);
            $scope.getClassSectionStudentData($scope.classSArr[i],$scope.sectionArrArr[i],i);
            $scope.getstudentRegNo($scope.stuRegArr[i],i);

              $scope.schoolDataRepeat.push({
              		'school': $scope.schoolArr[i],
              		'class': $scope.classSArr[i],
              		'section': $scope.sectionArrArr[i],
              		'studentName': $scope.stuNameArr[i]
              	});


            }//End For Loop
        }//End if Condition
}//end classAndSectionsStringToArray function



    $scope.convertToArrayEmailPhoneMobile = function(emails,phone,mobile){
        //Getting all data and convert in into array
        $scope.emailsArr  = emails.split("=>");
        $scope.phoneArr  = phone.split("=>");
        $scope.mobileArr  = mobile.split("=>");

        if($scope.emailsArr.length > 0){
            for(var i=0; i<=$scope.emailsArr.length-1; i++){
              $scope.email.push({'emails': $scope.emailsArr[i]});
            }//End For Loop
        }//End if Condition 

        if($scope.phoneArr.length > 0){
            for(var i=0; i<=$scope.phoneArr.length-1; i++){
              $scope.phoneNo.push({'phoneNo': $scope.phoneArr[i]});
            }//End For Loop
        }//End if Condition 

        if($scope.mobileArr.length > 0){
            for(var i=0; i<=$scope.mobileArr.length-1; i++){
              $scope.MobNo.push({'mobNo': $scope.mobileArr[i]});
            }//End For Loop
        }//End if Condition         

    }// end convertToArrayEmailPhoneMobile
	
$scope.showHints = true;

$scope.schoolDataRepeat = [];
$scope.stuRegNo = [];
$scope.classData = [];
$scope.classSectionData = [];
$scope.studentList = [];

$scope.phoneNo = [];
$scope.MobNo = [];
$scope.email = [];

	//Getting School Data from JSON
	$http.get('js/json/school.json').success(function(data){
       $scope.schoolData = data;
     });

  $scope.getClassDatafromSchool = function(classVal,index){
      $http.get('js/json/class_'+classVal+'.json').success(function(data){
       $scope.classData[index] = data;
       console.log($scope.classData[index]);
     });
  }

    $scope.getClassSectionData = function(classVal,index){
      $http.get('js/json/class_'+classVal+'_sec.json').success(function(data){
       $scope.classSectionData[index] = data;
       console.log($scope.classSectionData[index]);
     });
  }

  $scope.getClassSectionStudentData = function(classVal,section,index){
      $http.get('config/ajax/getStudentLogData_class_wise.php?class='+classVal+'&sec='+section).success(function(data){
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


})