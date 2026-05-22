ang_mod.controller('studentStatusReportTeacher_ctrl', function($scope,$http,$mdDialog){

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


$scope.getStudentList = function(index,section){
  $scope.status_date = document.getElementById('single_cal6').value;
  var sclass = $scope.classList[index];
    $http.get('config/ajax/assessmentForLearning/studentStatusReportTeacher.php?class='+sclass+'&section='+section+'&status_date='+$scope.status_date).success(function(data){
      $scope.list = data;
      console.log($scope.list);
        $http.get('js/json/class_'+sclass+'_sub.json').success(function(data){
          $scope.subjectList = data;
        });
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
      $(document).ready(function() {

        //Date Picker==================
        $('#single_cal6').daterangepicker({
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




 //Geting Popup Dialog for Trash to Fresh//
    $scope.getLegend = function(ev,id){
        $mdDialog.show({
            controller: DialogController,
            templateUrl: 'dialog/studentStatusLegend.php',
            parent: angular.element(document.body),
            targetEvent: ev,
            clickOutsideToClose:true,
        });
        
    };
    //Geting Popup Dialog for Trash to Fresh//


});
