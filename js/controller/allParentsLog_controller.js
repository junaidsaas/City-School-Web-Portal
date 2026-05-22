ang_mod.controller('allParent_ctrl', function($scope,$http,$routeParams,Excel,$timeout,$mdDialog) {
	
//Getting url data (if available)  
$scope.school = $routeParams.school;
$scope.class = $routeParams.class;
$scope.section = $routeParams.section;

if($scope.school == undefined){$scope.school = ""}else{
  
        switch ($routeParams.school) {
            case 'senior':
                $scope.school = "Senior";
                break; 
            case 'junior':
                $scope.school = "Junior";
                break; 
            case 'presenior':
                $scope.school = "Prep";
                break; 
            case 'prejunior':
                $scope.school = "Pre-Junior";
                break;                
            case 'al':
                $scope.school = "A-levels";
                break;                                 
        }

}
if($scope.class == undefined){$scope.class = ""}
if($scope.section == undefined){$scope.section = ""}


    //$http.get('ajax/studentDemo.json').success(function(data){
    $http.get('config/ajax/getParents.php?school='+$scope.school+'&class='+$scope.class+'&section='+$scope.section).success(function(data){
      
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






    //Generating PDF using jsPDF framework
    $scope.genPDF = function(){
        var columns = [
          {title: "Registration #", dataKey: "regNo"},
          {title: "Parent / Guardian Name", dataKey: "parentGurdian"},
          {title: "Children in School", dataKey: "noOfChildrens"},
          {title: "Phone No.", dataKey: "phone"},
          {title: "Mobile No.", dataKey: "mobile"},
          {title: "Emails", dataKey: "emsils"}
        ];

          //For Hiding mobile number just show only one (first 12 character)
          $scope.UpdatedData = [];
          for (var i = 0; i < $scope.list.length; i++) {
                $scope.UpdatedData.push({
                    'regNo' : $scope.list[i].regNo,
                    'parentGurdian' : $scope.list[i].gurdianName,
                    'noOfChildrens' : $scope.list[i].stuName.split('=>').length,
                    'phone' : $scope.list[i].phone.substring(0, 12),
                    'mobile' : $scope.list[i].mobNo.substring(0, 12),
                    'emsils' : ($scope.list[i].email.substring(3,$scope.list[i].email.indexOf('=>',3)).length > 3) ? $scope.list[i].email.substring(0,$scope.list[i].email.indexOf('=>',3)) : $scope.list[i].email.substring(0,$scope.list[i].email.indexOf('.com')+4)
                });
          }//End For Loop
          //For Hiding mobile number just show only one (first 12 character)

        var rows = $scope.UpdatedData;
        // Only pt supported (not mm or in)
        var doc = new jsPDF('p', 'pt');
        doc.autoTable(columns, rows, {
            margin: {top: 60},
            beforePageContent: function(data) {
                doc.text("Parents Report", 40, 30);
            }
        });
        doc.save('Parents_Reports_all.pdf');
    }
    //Generating PDF using jsPDF framework


    //Generating Excel using Excel Factory 
      $scope.exportToExcel=function(tableId){ // ex: '#my-table'
            var exportHref=Excel.tableToExcel(tableId,'Parents Log');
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





  //Geting Popup Dialog for Parents View//
    $scope.getParentView = function(ev,id){
        $mdDialog.show({
            controller: DialogController,
            templateUrl: 'js/view/dialogs/parent_detail_dialog.php?id='+id,
            parent: angular.element(document.body),
            targetEvent: ev,
            clickOutsideToClose:true,
        });
        
    };
    //Geting Popup Dialog for Parents View//


  //Geting Popup Dialog for Num of Students View//
    $scope.viewNumOfStudents = function(ev,id){
        $mdDialog.show({
            controller: DialogController,
            templateUrl: 'js/view/dialogs/viewNumOfStudents_dialog.php?id='+id,
            parent: angular.element(document.body),
            targetEvent: ev,
            clickOutsideToClose:true,
        });
        
    };
    //Geting Popup Dialog for Num of Students View//



//Geting Popup Dialog for Delete Parents//
    $scope.parentDelete = function(ev,id){
        $mdDialog.show({
            controller: DialogController,
            templateUrl: 'js/view/dialogs/parent_delete_dialog.php?id='+id,
            parent: angular.element(document.body),
            targetEvent: ev,
            clickOutsideToClose:true,
        });
        
    };
    //Geting Popup Dialog for Delete Parents//








})
