ang_mod.controller('teacher_edit_form_ctrl', function($scope,$http,$routeParams,functionService,Notification,$rootScope) {


    $scope.getSuccessMsg = function(){
      if($rootScope.session == "avail"){
        Notification.success({message: 'Teacher has been updated successfully.',title: 'Success!'});
      }
      $rootScope.session = "not-avail";
    }

	$scope.id = $routeParams.teacherId;  
    $http.get('config/ajax/getTeacherForEdit.php?id='+$scope.id).success(function(data){
    	$scope.list = data;

    	$scope.convertToArrayEmailPhoneMobile($scope.list[0].emails,$scope.list[0].phoneNos,$scope.list[0].mobNos);
    	//$scope.empHistoryDataToArray = function(empHed,empName,desig,joinDate,levDate,reason)
    	$scope.empHistoryDataToArray(
    		$scope.list[0].empName,
    		$scope.list[0].design,
    		$scope.list[0].joinDate,
    		$scope.list[0].leavDate,
    		$scope.list[0].reasontoLeave
    		);

		$scope.educationStringToArray(
			$scope.list[0].lastDegLevel,
			$scope.list[0].lastDegTitle,
			$scope.list[0].majorSub,
			$scope.list[0].endIns,
			$scope.list[0].year,
			$scope.list[0].resultIn,
			$scope.list[0].gpaOutIn,
			$scope.list[0].gpa_4,
			$scope.list[0].gpa_5,
			$scope.list[0].grade,
			$scope.list[0].percent
			);
		//$scope.classAndSectionsStringToArray = function(school,classS,sectionArr,subjects)
		$scope.classAndSectionsStringToArray(
			$scope.list[0].school,
			$scope.list[0].class,
			$scope.list[0].section,
			$scope.list[0].subject
			);
	});


       $scope.check = function(val,availVal,valIndex){
          if (val === '') { 
            console.log('empty')
          }else{
                  var a = val.toString().split(",");
                  var lastIndexOfArray = a.length-1;
                  console.log("Index of Value : " + lastIndexOfArray);
                  console.log("Last Value : "  + a[lastIndexOfArray]);
                  console.log("Available Values : " + availVal);
                      angular.forEach($scope.sectionChipArray[valIndex], function(value, key) {
                          var exists = availVal.indexOf(value);
                          if(exists>=0){
                            console.log('exists');
                          }else{
                            console.log('not exists');
                            //var newValues = $scope.sectionChipArray[valIndex].splice(lastIndexOfArray, 1);
                            var nonExistValIndex = $scope.sectionChipArray[valIndex].indexOf(value);
                            $scope.sectionChipArray[valIndex].splice(nonExistValIndex, 1);
                            //$scope.sectionChipArray[valIndex] = newValues;
                            console.log('Removed not existing value');
                          }
                      });
        }//End main condition   
      }//End function














  $scope.showHints = true;
    $scope.user = {};





      $http.get('js/json/school.json').success(function(data){
        $scope.schoolData = data;
      });


    //Add Sections
       $scope.sectionChipArray = [ [] ];
       $scope.sectionChipItems = [ [] ];
       $scope.subjData = [ [] ];
       //$scope.items = ["Test1","Test2","Test3","Test4","Test5","Test6","Test7","Test8"];

  $scope.getSectionValue = function(classVal,index){

    $scope.sectionChipArray[index] = [];
    $scope.sectionChipItems[index] = [];

     $http.get('js/json/class_'+classVal+'_sec.json').success(function(data){
       $scope.sectionChipItems[index] = data;//Set data on the specific index for ng-repeat
     });

     $http.get('js/json/class_'+classVal+'_sub.json').success(function(data2){
        console.log('class_'+classVal+'_sub.json');
        console.log(data2);
       $scope.subjData[index] = data2;//Set data on the specific index for ng-repeat
     });


  }






    //Add and Remove Whole Class Row
    $scope.classRow = [];
    $scope.addNewClassRow = function() {
      $scope.classRow.push({});
	  $scope.sectionChipArray.push( [] );
    $scope.sectionChipItems.push( [] );
    };
    $scope.removeClassRow = function(item) {
      $scope.classRow.splice(item, 1);
      //Deleting array on same index
      //$scope.classData.splice(item,1);
      $scope.sectionChipArray.splice(item,1);
      $scope.sectionChipItems.splice(item,1);
    };    


  //Creating array for change 
  //name of function in ng-repeat
  $scope.classData = [];
  $scope.getClassValue = function(classVal,index){

      $http.get('js/json/class_'+classVal+'.json').success(function(data){
        $scope.classData[index] = data;
        //console.log(index);
        //console.log($scope.classData[index]);
      });
  }

       
$scope.addMoreElement = function(array){
  functionService.addMoreElement(array);
}
$scope.removeElement = function(array,item){
  functionService.removeElement(array,item);
}












    $scope.email = [];
    $scope.phoNo = [];
    $scope.mobNo = [];
    $scope.qualificationData = [];
    $scope.empHistoryData = [];
	
    $scope.convertToArrayEmailPhoneMobile = function(emails,phone,mobile){
        //Getting all data and convert in into array
        $scope.emailsArr  = emails.split("=>");
        $scope.phoneArr  = phone.split("=>");
        $scope.mobileArr  = mobile.split("=>");

        if($scope.emailsArr.length-1 > 0){
            for(var i=1; i<=$scope.emailsArr.length-1; i++){
              $scope.email.push({'email': $scope.emailsArr[i].trim()});
            }//End For Loop
        }//End if Condition 

        if($scope.phoneArr.length-1 > 0){
            for(var i=1; i<=$scope.phoneArr.length-1; i++){
              $scope.phoNo.push({'phone': $scope.phoneArr[i].trim()});
            }//End For Loop
        }//End if Condition 

        if($scope.mobileArr.length-1 > 0){
            for(var i=1; i<=$scope.mobileArr.length-1; i++){
              $scope.mobNo.push({'mobile': $scope.mobileArr[i].trim()});
            }//End For Loop
        }//End if Condition         

    }// end convertToArrayEmailPhoneMobile


	$scope.empHistoryDataToArray = function(empName,desig,joinDate,levDate,reason){
		$scope.empNameArr  = empName.split("=>");
		$scope.desigArr  = desig.split("=>");
		$scope.joinDateArr  = joinDate.split("=>");
		$scope.levDateArr  = levDate.split("=>");
		$scope.reasonArr  = reason.split("=>");
		//alert($scope.joinDateArr[1]);

        if($scope.empNameArr.length-1 > 0){
            for(var i=1; i<=$scope.empNameArr.length-1; i++){
              $scope.empHistoryData.push({
              		'emperName': $scope.empNameArr[i].trim(),
              		'desig': $scope.desigArr[i].trim(),
              		'joiDate': $scope.joinDateArr[i].trim(),
              		'levDate': $scope.levDateArr[i].trim(),
              		'reason': $scope.reasonArr[i].trim()
              	});
            }//End For Loop
        }//End if Condition

	}//End empHistoryDataToArray



$scope.educationStringToArray = function(lastDegLevel,lastDegTitle,majSub,eduIns,yearOfCom,resultIn,gpaOutOf,gpa_4,gpa_5,grade,percentage){

	$scope.lastDegLevelArr = lastDegLevel.split("=>");
	$scope.lastDegTitleArr = lastDegTitle.split("=>");
	$scope.majSubArr = majSub.split("=>");
	$scope.eduInsArr = eduIns.split("=>");
	$scope.yearOfComArr = yearOfCom.split("=>");
	$scope.resultInArr = resultIn.split("=>");
	$scope.gpaOutOfArr = gpaOutOf.split("=>");
	$scope.gpa_4Arr = gpa_4.split("=>");
	$scope.gpa_5Arr = gpa_5.split("=>");
	$scope.gradeArr = grade.split("=>");
	$scope.percentageArr = percentage.split("=>");

	

        if($scope.lastDegLevelArr.length-1 > 0){
            for(var i=1; i<=$scope.lastDegLevelArr.length-1; i++){
              $scope.qualificationData.push({
              		'lastDegLevel': $scope.lastDegLevelArr[i].trim(),
              		'lastDegTitle': $scope.lastDegTitleArr[i].trim(),
              		'majorSub': $scope.majSubArr[i].trim(),
              		'eduIns': $scope.eduInsArr[i].trim(),
              		'yearOfCom': $scope.yearOfComArr[i].trim(),
              		'result': $scope.resultInArr[i].trim(),
              		'gpa_rank': $scope.gpaOutOfArr[i].trim(),
              		'gpa_4': $scope.gpa_4Arr[i].trim(),
              		'gpa_5': $scope.gpa_5Arr[i].trim(),
              		'selGrade': $scope.gradeArr[i].trim(),
              		'percent': $scope.percentageArr[i].trim()
              	});
            }//End For Loop
        }//End if Condition

}


 

$scope.classAndSectionsStringToArray = function(school,classS,sectionArr,subjects){
	$scope.schoolArr = school.split("=>");
	$scope.classSArr = classS.split("=>");
	$scope.sectionArrArr = sectionArr.split("=>");
	$scope.subjectsArr = subjects.split("=>");	


        if($scope.classSArr.length-1 > 0){
            for(var i=1; i<=$scope.classSArr.length-1; i++){

            $scope.getClassValue($scope.schoolArr[i].trim(),i-1);
            $scope.getSectionValue($scope.classSArr[i].trim(),i-1);

            

              $scope.classRow.push({
              		'school': $scope.schoolArr[i].trim(),
              		'class': $scope.classSArr[i].trim(),
              		//'sectionChipArray[i-1]': functionService.skillTextToArray($scope.sectionArrArr[i].trim()),
              		'subject': $scope.subjectsArr[i].trim()
              	});
                $scope.sectionChipArray[i-1] = functionService.skillTextToArray($scope.sectionArrArr[i].trim());
              //alert(functionService.skillTextToArray($scope.sectionArrArr[i].trim()));
            }//End For Loop
        }//End if Condition
}//end classAndSectionsStringToArray function










})