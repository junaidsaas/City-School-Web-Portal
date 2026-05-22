ang_mod.controller('studentFormCtrl', function($scope,$http,Notification,$rootScope) {
    $scope.showHints = true;
    $scope.user = {};



      $http.get('js/json/school.json').success(function(data){
        $scope.schoolData = data;
      });


  $scope.getClassValue = function(classVal){
      $http.get('js/json/class_'+classVal+'.json').success(function(data){
        $scope.classData = data;
      });
  }


  

  $scope.getSectionValue = function(classVal){
      $http.get('js/json/class_'+classVal+'_sec.json').success(function(data){
       $scope.classSectionData = data;
       //alert($scope.classSectionData);
     });
  }

    //Add Name of siblings in PAF
    $scope.nameOfSib = [{id: 'nameOfSib1'}];
    $scope.addNewNameOfSib = function() {
      var newItemNo = $scope.nameOfSib.length+1;
      $scope.nameOfSib.push({'id':'nameOfSib'+newItemNo});
    };
    $scope.removeNameOfSib = function(item) {
      $scope.nameOfSib.splice(item, 1);
    };



    //Add and Remove Email
    $scope.email = [{id: 'email1'}];
    $scope.addNewEmail = function() {
      var newItemNo = $scope.email.length+1;
      $scope.email.push({'id':'email'+newItemNo});
    };
    $scope.removeEmail = function(item) {
      $scope.email.splice(item, 1);
    };


        //Add and Remove Email
    $scope.mobNo = [{id: 'mob1'}];
    $scope.addNewMob = function() {
      var newItemNo = $scope.mobNo.length+1;
      $scope.mobNo.push({'id':'mob'+newItemNo});
    };
    $scope.removeMob = function(item) {
      $scope.mobNo.splice(item, 1);
    };





    $scope.getSuccessMsg = function(){
      if($rootScope.session == "avail"){
        Notification.success({message: 'Teacher has been updated successfully.',title: 'Success!'});
      }
      $rootScope.session = "not-avail";
    }



  });



ang_mod.controller('studentLog_school_wise', function($scope,$http,$timeout,$routeParams,Excel,$mdDialog) {
  
  
  //Getting value from route (referance of query)
  $scope.queryValue = $routeParams.queryValue;

        switch ($scope.queryValue) {
            case 'senior':
                $scope.paramQuery = "Senior";
                break; 
            case 'junior':
                $scope.paramQuery = "Junior";
                break; 
            case 'presenior':
                $scope.paramQuery = "Prep";
                break; 
            case 'prejunior':
                $scope.paramQuery = "Pre-Junior";
                break;                
            case 'al':
                $scope.paramQuery = "A-levels";
                break;                                 
        }


    //$http.get('ajax/studentDemo.json').success(function(data){
    $http.get('config/ajax/getStudentLogData_school_wise.php?params='+$scope.paramQuery).success(function(data){
      
          $scope.list = data;
          $scope.currentPage = 1; //current page
          $scope.entryLimit = 5; //max no of items to display in a page
          $scope.filteredItems = $scope.list.length; //Initially for no filter  
          $scope.totalItems = $scope.list.length;
      });

      $scope.setPage = function(pageNo) {
          $scope.currentPage = pageNo;
      };
      $scope.filter = function() {
          $timeout(function() { 
              $scope.filteredItems = $scope.filtered.length;
          }, 10);
      };
      $scope.sort_by = function(predicate) {
          $scope.predicate = predicate;
          $scope.reverse = !$scope.reverse;
      };


  //Geting Popup Dialog for Student View//
    $scope.getStudentView = function(ev,id){
        $mdDialog.show({
            controller: DialogController,
            templateUrl: 'js/view/dialogs/student_detail_dialog.php?id='+id,
            parent: angular.element(document.body),
            targetEvent: ev,
            clickOutsideToClose:true,
        });
        
    };
    //Geting Popup Dialog for Student View//


  //Geting Popup Dialog for Student Edit//
    $scope.getStudentEdit = function(ev,id){
        $mdDialog.show({
            controller: DialogController,
            templateUrl: 'js/view/dialogs/student_edit_dialog.php?id='+id,
            parent: angular.element(document.body),
            targetEvent: ev,
            clickOutsideToClose:true,
        });
        
    };
    //Geting Popup Dialog for Student Edit//

  //Geting Popup Dialog for Delete Student//
    $scope.studentDelete = function(ev,id){
        $mdDialog.show({
            controller: DialogController,
            templateUrl: 'js/view/dialogs/student_delete_dialog.php?id='+id,
            parent: angular.element(document.body),
            targetEvent: ev,
            clickOutsideToClose:true,
        });
        
    };
    //Geting Popup Dialog for Delete Student//



    //Generating PDF using jsPDF framework
    $scope.genPDF = function(){
        var columns = [
          {title: "Registration No.", dataKey: "regNo"},
          {title: "Name", dataKey: "name"},
          {title: "Father Name", dataKey: "fname"},
          {title: "Class", dataKey: "class"},
          {title: "Section", dataKey: "section"},
          {title: "Gender", dataKey: "gender"},
          {title: "Phone No", dataKey: "mobileNos"}
        ];

          //For Hiding mobile number just show only one (first 12 character)
          $scope.UpdatedData = [];
          for (var i = 0; i < $scope.list.length; i++) {
                $scope.UpdatedData.push({
                    'regNo' : $scope.list[i].regNo,
                    'name' : $scope.list[i].name,
                    'fname' : $scope.list[i].fname,
                    'class' : $scope.list[i].class,
                    'section' : $scope.list[i].section,
                    'gender' : $scope.list[i].gender,
                    'mobileNos' : $scope.list[i].mobileNos.substr(0,12)
                });
          }//End For Loop
          //For Hiding mobile number just show only one (first 12 character)

        var rows = $scope.UpdatedData;
        // Only pt supported (not mm or in)
        var doc = new jsPDF('p', 'pt');
        doc.autoTable(columns, rows, {
            margin: {top: 60},
            beforePageContent: function(data) {
                doc.text("Student Report | School : "+$scope.queryValue, 40, 30);
            }
        });
        doc.save('studentLog_School_Wise.pdf');
    }
    //Generating PDF using jsPDF framework


    //Generating Excel using Excel Factory 
      $scope.exportToExcel=function(tableId){ // ex: '#my-table'
            var exportHref=Excel.tableToExcel(tableId,'Student Log');
            $timeout(function(){location.href=exportHref;},100); // trigger download
        }
    //Generating Excel using Excel Factory



    //Print Report Function
    $scope.printCont = function(printableDiv){
      var restorepage = document.body.innerHTML;
      var printcontent = document.getElementById(printableDiv).innerHTML;
      document.body.innerHTML = printcontent;
      window.print();
      document.body.innerHTML = restorepage;
      location.reload(true);
    }
    //Print Report Function



});



ang_mod.controller('studentLog_select', function($scope,$http,$timeout,$routeParams) {

    $http.get('js/json/class_Pre-Junior.json').success(function(data){
       $scope.classDataPreJou = data;
    });
    $http.get('js/json/class_Junior.json').success(function(data){
       $scope.classDataJou = data;
    });
    $http.get('js/json/class_Prep.json').success(function(data){
       $scope.classDataPreSen = data;
    });
    $http.get('js/json/class_Senior.json').success(function(data){
       $scope.classDataSen = data;
    });
    $http.get('js/json/class_A-levels.json').success(function(data){
       $scope.classDataAL = data;
    });




  
    $http.get('js/json/classTotal.json').success(function(data){
       $scope.classData = data;
    });

      $scope.getSectionValue = function(classVal,index){
        $scope.classSectionData = [];
        $http.get('js/json/class_'+classVal+'_sec.json').success(function(data){
          $scope.classSectionData[index] = data;
        });
      }

});


    




ang_mod.controller('studentLog_class_wise', function($scope,$http,$timeout,$routeParams,$mdDialog,Excel,$timeout) {
  
  
  //Getting value from route (referance of query)
  $scope.classQuery   = $routeParams.class;
  $scope.sectionQuery = $routeParams.section;

    //$http.get('ajax/studentDemo.json').success(function(data){
    $http.get('config/ajax/getStudentLogData_class_wise.php?class='+$scope.classQuery+'&sec='+$scope.sectionQuery).success(function(data){
      
          $scope.list = data;
          $scope.currentPage = 1; //current page
          $scope.entryLimit = 5; //max no of items to display in a page
          $scope.filteredItems = $scope.list.length; //Initially for no filter  
          $scope.totalItems = $scope.list.length;
      });

      $scope.setPage = function(pageNo) {
          $scope.currentPage = pageNo;
      };
      $scope.filter = function() {
          $timeout(function() { 
              $scope.filteredItems = $scope.filtered.length;
          }, 10);
      };
      $scope.sort_by = function(predicate) {
          $scope.predicate = predicate;
          $scope.reverse = !$scope.reverse;
      };





  //Geting Popup Dialog for Student View//
    $scope.getStudentView = function(ev,id){
        $mdDialog.show({
            controller: DialogController,
            templateUrl: 'js/view/dialogs/student_detail_dialog.php?id='+id,
            parent: angular.element(document.body),
            targetEvent: ev,
            clickOutsideToClose:true,
        });
        
    };
    //Geting Popup Dialog for Student View//


  //Geting Popup Dialog for Student Edit//
    $scope.getStudentEdit = function(ev,id){
        $mdDialog.show({
            controller: DialogController,
            templateUrl: 'js/view/dialogs/student_edit_dialog.php?id='+id,
            parent: angular.element(document.body),
            targetEvent: ev,
            clickOutsideToClose:true,
        });
        
    };
    //Geting Popup Dialog for Student Edit//

  //Geting Popup Dialog for Delete Student//
    $scope.studentDelete = function(ev,id){
        $mdDialog.show({
            controller: DialogController,
            templateUrl: 'js/view/dialogs/student_delete_dialog.php?id='+id,
            parent: angular.element(document.body),
            targetEvent: ev,
            clickOutsideToClose:true,
        });
        
    };
    //Geting Popup Dialog for Delete Student//



    //Generating PDF using jsPDF framework
    $scope.genPDF = function(){
        var columns = [
          {title: "Registration No.", dataKey: "regNo"},
          {title: "Name", dataKey: "name"},
          {title: "Father Name", dataKey: "fname"},
          {title: "Class", dataKey: "class"},
          {title: "Section", dataKey: "section"},
          {title: "Gender", dataKey: "gender"},
          {title: "Phone No", dataKey: "mobileNos"}
        ];

          //For Hiding mobile number just show only one (first 12 character)
          $scope.UpdatedData = [];
          for (var i = 0; i < $scope.list.length; i++) {
                $scope.UpdatedData.push({
                    'regNo' : $scope.list[i].regNo,
                    'name' : $scope.list[i].name,
                    'fname' : $scope.list[i].fname,
                    'class' : $scope.list[i].class,
                    'section' : $scope.list[i].section,
                    'gender' : $scope.list[i].gender,
                    'mobileNos' : $scope.list[i].mobileNos.substr(0,12)
                });
          }//End For Loop
          //For Hiding mobile number just show only one (first 12 character)


        var rows = $scope.UpdatedData;
        // Only pt supported (not mm or in)
        var doc = new jsPDF('p', 'pt');
        doc.autoTable(columns, rows, {
            margin: {top: 60},
            beforePageContent: function(data) {
                doc.text("Student Report | Class : "+$scope.classQuery+" Section : "+$scope.sectionQuery , 40, 30);
            }
        });
        doc.save('studentLog_Class_Wise.pdf');
    }
    //Generating PDF using jsPDF framework


    //Generating Excel using Excel Factory 
      $scope.exportToExcel=function(tableId){ // ex: '#my-table'
            var exportHref=Excel.tableToExcel(tableId,'Student Log');
            $timeout(function(){location.href=exportHref;},100); // trigger download
        }
    //Generating Excel using Excel Factory



    //Print Report Function
    $scope.printCont = function(printableDiv){
      var restorepage = document.body.innerHTML;
      var printcontent = document.getElementById(printableDiv).innerHTML;
      document.body.innerHTML = printcontent;
      window.print();
      document.body.innerHTML = restorepage;
      location.reload(true);
    }
    //Print Report Function


});


  //Dialog Controllers
function DialogController($scope,$mdDialog,$http) {
    $scope.cancel = function() {
        $mdDialog.cancel();
    }


 $http.get('js/json/school.json').success(function(data){
        $scope.schoolData = data;
      });


  $scope.getClassValue = function(classVal){
      $http.get('js/json/class_'+classVal+'.json').success(function(data){
        $scope.classData = data;
      });
  }

  
  $scope.getSectionValue = function(classVal){
     $http.get('js/json/class_'+classVal+'_sec.json').success(function(data){
       $scope.classSectionData = data;
     });
  }


  $scope.setValues = function(stuClass,stuSec,school){
    $scope.stuClass = stuClass;
    $scope.stuSec = stuSec;
    $scope.school = school;
  }

    $scope.convertToArray = function(nameOfSib,emails,mobNo){
        //Getting all data and convert in into array
        $scope.nameOfSibArr  = nameOfSib.split("=>");
        $scope.emailsArr     = emails.split("=>");
        $scope.mobNoArr      = mobNo.split("=>");
    
        //alert($scope.nameOfSibArr.length);
        //alert($scope.emailsArr.length);
        //alert($scope.mobNoArr.length);

        if($scope.nameOfSibArr.length-1 > 0){
            for(var i=0; i<=$scope.nameOfSibArr.length-2; i++){
              $scope.nameOfSib.push({'nOfSib': $scope.nameOfSibArr[i]});
            }//End For Loop
        }//End if Condition

        if($scope.emailsArr.length-1 > 0){
            for(var i=0; i<=$scope.emailsArr.length-2; i++){
              $scope.email.push({'email': $scope.emailsArr[i]});
            }//End For Loop
        }//End if Condition        

        if($scope.mobNoArr.length-1 > 0){
            for(var i=0; i<=$scope.mobNoArr.length-2; i++){
              $scope.mobNo.push({'mobile': $scope.mobNoArr[i]});
            }//End For Loop
        }//End if Condition        


    }




    //Add Name of siblings in PAF
    $scope.nameOfSib = [];
    $scope.addNewNameOfSib = function() {
      var newItemNo = $scope.nameOfSib.length+1;
      $scope.nameOfSib.push({});
    };
    $scope.removeNameOfSib = function(item) {
      $scope.nameOfSib.splice(item, 1);
    };



    //Add and Remove Email
    $scope.email = [];
    $scope.addNewEmail = function() {
      var newItemNo = $scope.email.length+1;
      $scope.email.push({});
    };
    $scope.removeEmail = function(item) {
      $scope.email.splice(item, 1);
    };


        //Add and Remove Email
    $scope.mobNo = [];
    $scope.addNewMob = function() {
      var newItemNo = $scope.mobNo.length+1;
      $scope.mobNo.push({});
    };
    $scope.removeMob = function(item) {
      $scope.mobNo.splice(item, 1);
    };



}
