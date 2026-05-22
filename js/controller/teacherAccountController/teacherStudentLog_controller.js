ang_mod.controller('teacherStudentLog_ctrl', function($scope,$http,$mdDialog,Excel,$timeout) {

	$scope.class = 'all';

	/*==== Getting Class list for Teacher====*/
    $http.get('config/ajax/teacherAccount/getTeacherClassList.php').success(function(data){
          $scope.classList = data;
      });		
	/*==== /End Getting Class list for Teacher====*/

	$scope.getDataForClass = function(classVal){
		    $http.get('config/ajax/teacherAccount/getAllStudentofTeacherClass.php?class='+classVal).success(function(data){
		      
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
	}//End getDataForClass function
	$scope.getDataForClass($scope.class);

    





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
        var doc = new jsPDF('p', 'pt',[1200,800]);
        doc.autoTable(columns, rows, {
            margin: {top: 60},
            beforePageContent: function(data) {
                doc.text("Students list | Class : "+$scope.class, 40, 30);
            }
        });
        doc.save('studentLog_List.pdf');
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