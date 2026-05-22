ang_mod.controller('studentStatus_ctrl', function($scope,$http,Notification){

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

  //Getting Test, Month and year
  $scope.months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];;
  $scope.getYears = function(){
    $scope.years = [];
    var today = new Date().getFullYear();
    for (var i=0; i <= 5; i++) {$scope.years.push(today+i);}
  }//End if condition
  $scope.getYears();

  //Getting Teacher Subject by Class ----------------------------------//
  $scope.getSubjectByIndex = function(index){
    $http.get('config/ajax/teacherAccount/getTeacherSubjects.php').success(function(data){
          $scope.sSubject = data[parseInt(index)+1].replace(' ','').trim();
    });
  }
  //--------------------------------------------------------------------//













// $scope.getTestList = function(classIndex,subject,section,eType,eMonth,eYear,testName){
//   var testClass = $scope.classList[classIndex];
//   $http.get('config/ajax/getTestList.php?class='+testClass+'&subject='+subject+'&section='+section+'&eType='+eType+'&eMonth='+eMonth+'&eYear='+eYear).success(function(data){
//     if(data.length == 0){
//       $scope.testList = "";
//       $scope.list = "";
//     }else{
//       $scope.testList = data;
//       console.log($scope.testList);
//       $scope.getStudentList(testName,classIndex);
//     }
//
//   });
// }//end function


$scope.getStudentList = function(index){
  $scope.status_date = document.getElementById('single_cal6').value;
  var sclass = $scope.classList[index];
    $http.get('config/ajax/teacherAccount/getAllStudentofTeacherClass.php?class='+sclass).success(function(data){
      //Getting Marks Data from DB if exists ----------------------------------------------------//
      $http.get('config/ajax/assessmentForLearning/getStudentStatus.php?class='+sclass+'&status_date='+$scope.status_date).success(function(get){
        for(var i=0;i<= data.length-1; i++){
          var stuRegNoStuTable = data[i].regNo;
          for(var k=0; k<= get.length-1; k++){
            var stuRegNoTestTable = get[k].stu_RegNo;
            if(stuRegNoStuTable == stuRegNoTestTable){
              data[i].status = get[k].status;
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



$scope.addStudentStatus = function(subject,status,refid,regNo,name,fname,sclass,sSection,status_date,index){
  var stuName = name+" "+fname;
  var status_date = document.getElementById('single_cal6').value;
  var sclass = $scope.classList[sclass];
  $http.get('config/ajax/assessmentForLearning/postStudentStatus.php?subject='+subject+'&status='+status+'&refid='+refid+'&regNo='+regNo+'&stuName='+stuName+'&sclass='+sclass+'&sSection='+sSection+'&status_date='+status_date).success(function(data){
    console.log(data);
    $scope.getStudentList(index);
  });
}//End Function


// var count = 0;
// $scope.submitAllMarks = function(testName,classIndex){
//   //When all record is updated or added then stop this function
//   if($scope.list.length <= count){
//     count = 0;
//     $scope.getStudentList(testName,classIndex);
//     return true;
//   }
//
//   var obtMarks = $scope.list[count].obtainedMarks;
//   var stu_refId = $scope.list[count].id;
//   var stu_refNo = $scope.list[count].regNo;
//
//   console.log("OBT - " + obtMarks);
//
//   if(obtMarks == undefined){
//       console.log("OBT - " + obtMarks);
//       count++;
//       $scope.submitAllMarks(testName,classIndex);
//   }else{
//     $http.get('config/ajax/assessmentForLearning/postStudentMarks.php?obtainMarks='+obtMarks+'&stu_RefId='+stu_refId+'&stu_RegNo='+stu_refNo+'&test_RefId='+$scope.testId).success(function(data){
//       console.log(data);
//       count++;
//       $scope.submitAllMarks(testName,classIndex);
//     });
//   }//End if condition
//
//
// }//End function



      $(document).ready(function() {

        //Date Picker==================
        $('#single_cal6SS').daterangepicker({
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
