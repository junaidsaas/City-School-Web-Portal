ang_mod.controller('studentWeekly_attendance_report_ctrl', function($scope,$http,$mdDialog) {

$scope.showAtt = false;

 //Geting Popup Dialog for Trash to Fresh//
    $scope.getLegend = function(ev,id){
        $mdDialog.show({
            controller: DialogController,
            templateUrl: 'dialog/student_weekly_att_dialog.php',
            parent: angular.element(document.body),
            targetEvent: ev,
            clickOutsideToClose:true,
        });
        
    };
    //Geting Popup Dialog for Trash to Fresh//

//========== Week Picker Jquery ==========//
$(function() {
    var startDate;
    var endDate;
    var selectCurrentWeek = function() {
        window.setTimeout(function () {
            $('.week-picker').find('.ui-datepicker-current-day a').addClass('ui-state-active')
        }, 1);
    }
    $('.week-picker').datepicker( {
        showOtherMonths: true,
        selectOtherMonths: true,
        onSelect: function(dateText, inst) { 
            var date = $(this).datepicker('getDate');
            startDate = new Date(date.getFullYear(), date.getMonth(), date.getDate() - date.getDay());
            endDate = new Date(date.getFullYear(), date.getMonth(), date.getDate() - date.getDay() + 6);
            //var dateFormat = inst.settings.dateFormat || $.datepicker._defaults.dateFormat;

            document.getElementById('startDate').value = $.datepicker.formatDate( 'dd-mm-yy', startDate, inst.settings );
            document.getElementById('endDate').value = $.datepicker.formatDate( 'dd-mm-yy', endDate, inst.settings );
            //$('#startDate2').text($.datepicker.formatDate( 'dd-mm-yy', startDate, inst.settings ));
            //$('#endDate2').text($.datepicker.formatDate( 'dd-mm-yy', endDate, inst.settings ));            
            selectCurrentWeek();
        },
        beforeShowDay: function(date) {
            var cssClass = '';
            if(date >= startDate && date <= endDate)
                cssClass = 'ui-datepicker-current-day';
            return [true, cssClass];
        },
        onChangeMonthYear: function(year, month, inst) {
            selectCurrentWeek();
        }


    });
    //$('.week-picker .ui-datepicker-calendar tr').live('mousemove', function() { $(this).find('td a').addClass('ui-state-hover'); });
    //$('.week-picker .ui-datepicker-calendar tr').live('mouseleave', function() { $(this).find('td a').removeClass('ui-state-hover'); });



});
//========== /End Week Picker Jquery ==========//



	//==Getting School Date from JSON==//
      $http.get('js/json/school.json').success(function(data){
        $scope.schoolData = data;
      });
    //== End Getting School Date from JSON==//

    //== Getting Class Date from JSON==//
	  $scope.getClassValue = function(schoolVal){
	      $http.get('js/json/class_'+schoolVal+'.json').success(function(data){
	        $scope.classData = data;
	      });
	  }//End getClassValue Function
  	//== End Getting Class Date from JSON==//

    //== Getting Section Date from JSON==//
		$scope.getSectionValue = function(classVal){
			$http.get('js/json/class_'+classVal+'_sec.json').success(function(data){
				$scope.sectionData = data;//Set data on the specific index for ng-repeat
			});
		}//End getSectionValue Function
  	//== End Getting Section Date from JSON==//



    //== Getting Student Date from JSON==//
		$scope.getStuData = function(classVal,sectionVal){
			$scope.showAtt = true;
			$http.get('config/ajax/getStudentLogData_class_wise.php?class='+classVal+'&sec='+sectionVal).success(function(data){
				$scope.stuData = data;//Set data on the specific index for ng-repeat
				console.log($scope.stuData);
			});
			
			var stDate = document.getElementById('startDate').value;
			$scope.sdAr = document.getElementById('startDate').value;


                var stDate   = document.getElementById('startDate').value;
                var stDay    = stDate.substr(0,2);
                var stMonth  = parseInt(stDate.substr(3,2)-1);
                var stYear   = stDate.substr(6,4);

			$http.get('config/ajax/getStudentAttendanceDataWeekly.php?class='+classVal+'&sec='+sectionVal+'&month='+stDate).success(function(data){
				$scope.stuAttData = data;//Set data on the specific index for ng-repeat
				console.log($scope.stuAttData);
				    
                    $scope.startingAttDate1 = new Date(stYear,stMonth,(parseInt(stDay)+1));
                    $scope.startingAttDate2 = new Date(stYear,stMonth,(parseInt(stDay)+2));
                    $scope.startingAttDate3 = new Date(stYear,stMonth,(parseInt(stDay)+3));
                    $scope.startingAttDate4 = new Date(stYear,stMonth,(parseInt(stDay)+4));
                    $scope.startingAttDate5 = new Date(stYear,stMonth,(parseInt(stDay)+5));
			});

			$scope.monthFull = ["","January","February","March","April","May","June","July","August","September","October","November","December"];

		}//End getSectionValue Function
  	//== Getting Student Date from JSON==//



})
