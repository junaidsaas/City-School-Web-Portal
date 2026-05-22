ang_mod.controller('teacherFormCtrl', function($scope,$http,functionService,Notification,$rootScope) {


  $scope.showHints = true;
    $scope.user = {};

    $scope.email = [{id: 'email1'}];
    $scope.phoNo = [{id: 'pho1'}];
    $scope.mobNo = [{id: 'mob1'}];
    $scope.qualificationData = [{}];
    $scope.empHistoryData = [{}];


      $http.get('js/json/school.json').success(function(data){
        $scope.schoolData = data;
      });


    //Add Sections
       $scope.sectionChipArray = [ [] ];
       $scope.sectionChipItems = [ [] ];
       $scope.subjData = [ [] ];
       //$scope.items = ["Test1","Test2","Test3","Test4","Test5","Test6","Test7","Test8"];

  $scope.getSectionValue = function(classVal,index){
    //$scope.sectionChipArray[index] = [];
    //$scope.sectionChipItems[index] = [];

     $http.get('js/json/class_'+classVal+'_sec.json').success(function(data){
       $scope.sectionChipItems[index] = data;//Set data on the specific index for ng-repeat
     });

     $http.get('js/json/class_'+classVal+'_sub.json').success(function(data2){
        console.log(data2);
       $scope.subjData[index] = data2;//Set data on the specific index for ng-repeat
     });


  }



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


    //Add and Remove Whole Class Row
    $scope.classRow = [{}];
    $scope.addNewClassRow = function() {
      var newItemNo = $scope.classRow.length+1;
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
      });
  }

       
$scope.addMoreElement = function(array){
  functionService.addMoreElement(array);
}
$scope.removeElement = function(array,item){
  functionService.removeElement(array,item);
}


    $scope.getSuccessMsg = function(){
      if($rootScope.session == "avail"){
        Notification.success({message: 'Teacher has been updated successfully.',title: 'Success!'});
      }
      $rootScope.session = "not-avail";
    }



                /*===============================================================*/
                //Checking Email available---------------//
                $http.get('config/ajax/getEmails.php').success(function(data){
                    $scope.list2 = data;
                    console.log($scope.list2);
                 });
                //Checking Email available---------------//
                $scope.checkEmail = function(){
                    var i = null;
                    for(i=0; i < $scope.list2.length; i++){
                        if($scope.list2[i].username == $scope.userEmail){
                            $scope.emailError = "This username already exists";
                            $scope.emailValid = "false";
                            break;
                        }else{
                            $scope.emailError = "";
                            $scope.emailValid = "true";
                        }
                    }
                }
                //Checking Email available---------------//
              /*===============================================================*/


});

