ang_mod.controller('studentLogForParents_ctrl', function($scope,$http,$mdDialog) {

		    $http.get('config/ajax/parentAccount/getStudentsForParent.php').success(function(data){
		          $scope.list = data;
              console.log($scope.list);
	      });


    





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





});
