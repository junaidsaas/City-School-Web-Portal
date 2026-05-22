ang_mod.controller('studentMarks_ctrl', function($scope,$http,Notification){

  //Getting Test, Month and year
  $http.get('js/json/testCatList.json').success(function(data){$scope.testExamList = data;});
  $scope.months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];;
  $scope.getYears = function(){
    $scope.years = [];
    var today = new Date().getFullYear();
    for (var i=0; i <= 5; i++) {$scope.years.push(today+i);}
  }//End if condition
  $scope.getYears();

//Getting Class list for Teacher ------------------//
$http.get('config/ajax/teacherAccount/getTeacherClassList.php').success(function(data){
  $scope.classList = data;
});
//-------------------------------------------------//

//Getting Teacher Section by Class ----------------------------------//
$scope.getSectionByIndex = function(index){
    $http.get('config/ajax/teacherAccount/getTeacherSections.php').success(function(data){
          var k = [];
          for(var i=0; i<=data.length-1; i++) {
            var remQuots = data[i].replace(/"/g,'');
            var removeLbracket = remQuots.replace('\[','');
            var removeRbracket = removeLbracket.replace('\]','');
            var removeSpace = removeRbracket.replace(' ','');
            k.push(removeSpace);
          }//Enf for loop
          $scope.sectionList = k[parseInt(index)+1].split(',');
   });
}//End function
//--------------------------------------------------------------------//

//Getting Teacher Subject by Class ----------------------------------//
$scope.getSubjectByIndex = function(index){
  $http.get('config/ajax/teacherAccount/getTeacherSubjects.php').success(function(data){
        $scope.sSubject = data[parseInt(index)+1].replace(' ','').trim();
  });
}
//--------------------------------------------------------------------//

$scope.getTestList = function(classIndex,subject,section,eType,eMonth,eYear,testName){
  var testClass = $scope.classList[classIndex];
  $http.get('config/ajax/getTestList.php?class='+testClass+'&subject='+subject+'&section='+section+'&eType='+eType+'&eMonth='+eMonth+'&eYear='+eYear).success(function(data){
    if(data.length == 0){
      $scope.testList = "";
      $scope.list = "";
    }else{
      $scope.testList = data;
      console.log($scope.testList);
      $scope.getStudentList(testName,classIndex);
    }

  });
}//end function


$scope.getStudentList = function(testName,classIndex){
  if(testName == ''){$scope.list = []; return;}
  $scope.totalMarks = $scope.testList[testName].totalMarks;
  $scope.testId = $scope.testList[testName].id;
  $scope.testNameShow = $scope.testList[testName].title;
  var testClass = $scope.classList[classIndex];
    $http.get('config/ajax/teacherAccount/getAllStudentofTeacherClass.php?class='+testClass).success(function(data){
      //Getting Marks Data from DB if exists ----------------------------------------------------//
      $http.get('config/ajax/assessmentForLearning/getStudentMarks.php?test_RefId='+$scope.testId).success(function(get){
        for(var i=0;i<= data.length-1; i++){
          var stuRegNoStuTable = data[i].regNo;
          for(var k=0; k<= get.length-1; k++){
            var stuRegNoTestTable = get[k].stu_RegNo;
            if(stuRegNoStuTable == stuRegNoTestTable){
              data[i].obtainedMarks = parseInt(get[k].obtainMarks, 10);
              data[i].btnStatus = "dbExists";
            }
          }//End inner for Loop
          console.log(get);
        }//End forLoop
      });
      //--------------------------------------------------------------------------------------------//
      $scope.list = data;
    });
}//End function


$scope.addStudentMarks = function(obtMarks,stu_refId,stu_refNo,testName,classIndex){
  $http.get('config/ajax/assessmentForLearning/postStudentMarks.php?obtainMarks='+obtMarks+'&stu_RefId='+stu_refId+'&stu_RegNo='+stu_refNo+'&test_RefId='+$scope.testId).success(function(data){
    console.log(data);
    $scope.getStudentList(testName,classIndex);
  });
}//End Function



var count = 0;
$scope.submitAllMarks = function(testName,classIndex){
  //When all record is updated or added then stop this function
  if($scope.list.length <= count){
    count = 0;
    $scope.getStudentList(testName,classIndex);
    return true;
  }

  var obtMarks = $scope.list[count].obtainedMarks;
  var stu_refId = $scope.list[count].id;
  var stu_refNo = $scope.list[count].regNo;

  console.log("OBT - " + obtMarks);

  if(obtMarks == undefined){
      console.log("OBT - " + obtMarks);
      count++;
      $scope.submitAllMarks(testName,classIndex);
  }else{
    $http.get('config/ajax/assessmentForLearning/postStudentMarks.php?obtainMarks='+obtMarks+'&stu_RefId='+stu_refId+'&stu_RegNo='+stu_refNo+'&test_RefId='+$scope.testId).success(function(data){
      console.log(data);
      count++;
      $scope.submitAllMarks(testName,classIndex);
    });
  }//End if condition


}//End function






});
