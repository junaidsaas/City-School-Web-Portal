var ang_mod = angular.module('cms', ['ngMaterial','ngRoute','ui.bootstrap','textAngular','ui-notification']); 

ang_mod.run(function($rootScope) {
    $rootScope.session = "avail";
});


ang_mod.filter('startFrom', function() {
    return function(input, start) {
        if(input) {
            start = +start; //parse to int
            return input.slice(start);
        }
        return [];
    }
});

//Angular-ui-notification-master-settings--//
ang_mod.config(function(NotificationProvider) {
    NotificationProvider.setOptions({
        delay: 3000,
        startTop: 20,
        startRight: 10,
        verticalSpacing: 20,
        horizontalSpacing: 20,
        positionX: 'right',
        positionY: 'bottom'
    });
});
//Angular-ui-notification-master-settings--//

ang_mod.config(['$routeProvider',function($routeProvider){
    $routeProvider.
    when('/dashboard',{
        templateUrl : "js/view/dashboard.php",
        controller  : 'dashboard_Ctrl'
    }). 
    when('/postLog',{
        templateUrl : "js/view/postLog.php",
        controller  : 'postLog_Ctrl'
    }).
    when('/userLog',{
        templateUrl : "js/view/userLog.php",
        controller  : 'userLog_Ctrl'
    }).
    when('/addTeacher',{
        templateUrl : "js/view/add_teacher_form.php",
        controller  : 'teacherFormCtrl'
    }).
    when('/addParent',{
        templateUrl : "js/view/add_parent.php",
        controller  : 'parent_form_ctrl'
    }).    
    otherwise({
        redirectTo : '/dashboard'
    }); 
}]);