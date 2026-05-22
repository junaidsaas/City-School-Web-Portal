ang_mod.controller('teacherLogByClassTeacher_ctrl', function($scope,$http,Excel,$timeout,$mdDialog) {


    //$http.get('ajax/studentDemo.json').success(function(data){
    $http.get('config/ajax/teacherAccount/getAllTeachersForClassTeacher.php').success(function(data){
      
          $scope.list = data;
          console.log($scope.list);
          $scope.currentPage = 1; //current page
          $scope.entryLimit = 5; //max no of items to display in a page
          $scope.filteredItems = $scope.list.length; //Initially for no filter  
          $scope.totalItems = $scope.list.length;

          //$scope.sectionArr = $scope.list.section.split("=>");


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







    //Generating PDF using jsPDF framework
    $scope.genPDF = function(){
        var columns = [
          {title: "Employee No.", dataKey: "empNo"},
          {title: "Teacher Name", dataKey: "name"},
          {title: "Role", dataKey: "role"},
          {title: "Mobile No.", dataKey: "mobNo"},
          {title: "Email", dataKey: "email"}
        ];

          //For Hiding mobile number just show only one (first 12 character)
          $scope.UpdatedData = [];
          for (var i = 0; i < $scope.list.length; i++) {
                $scope.UpdatedData.push({
                    'empNo' : $scope.list[i].empNo,
                    'name' : $scope.list[i].tname +' '+ $scope.list[i].tfname,
                    'role' : $scope.list[i].role,
                    'mobNo' : $scope.list[i].mobNos.substring(3, 16),
                    'email' : ($scope.list[i].emails.substring(3,$scope.list[i].emails.indexOf('=>',3)).length > 3) ? $scope.list[i].emails.substring(3,$scope.list[i].emails.indexOf('=>',3)) : $scope.list[i].emails.substring(3,$scope.list[i].emails.indexOf('.com')+4)
                });
          }//End For Loop
          //For Hiding mobile number just show only one (first 12 character)

        var rows = $scope.UpdatedData;
        // Only pt supported (not mm or in)
        var doc = new jsPDF('p', 'pt',[1200,800]);
        doc.autoTable(columns, rows, {
            margin: {top: 60},
            beforePageContent: function(data) {
                doc.text("Teacher List", 40, 30);
            }
        });
        doc.save('Teacher_List.pdf');
    }
    //Generating PDF using jsPDF framework


    //Generating Excel using Excel Factory 
      $scope.exportToExcel=function(tableId){ // ex: '#my-table'
            var exportHref=Excel.tableToExcel(tableId,'Teacher Log');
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





//Geting Popup Dialog for Teacher View//
    $scope.getTeacherView = function(ev,id){
        $mdDialog.show({
            controller: DialogController,
            templateUrl: 'js/view/dialogs/teacher_detail_dialog.php?id='+id,
            parent: angular.element(document.body),
            targetEvent: ev,
            clickOutsideToClose:true,
        });
        
    };
    //Geting Popup Dialog for Teacher View//







});