<!DOCTYPE html>
<html lang="en" ng-app="studentFormModel">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>City School App | Version 0.1</title>
    
    <!--CSS Links-->
    <?php include "includes/cssLinksTheme.php";?>
    <!--/CSS Links-->


    <!--Angular Material Design-->
    <?php include "includes/ng-materialLinks.php";?>
    <!--/Angular Material Design-->


    <!--Custom Links-->
    <link href="css/dashboard.css" rel="stylesheet">
    <!--/Custom Links-->


<style type="text/css">
  /*Incresing the size of left col (Side Nav Col)*/
  .left_col {
    //background: #2A3F54;
    height: 900px;
    margin:0px;
  }
  .toggle a i{
    color: #5a738e;
  }
  .glyphicon {
    color: yellow;
  }
</style>


 <script type="text/javascript">    
 angular.module('studentFormModel', ['ngMaterial', 'ngMessages'])
  
  </script>

  </head>

  <body class="nav-md" ng-controller="studentFormCtrl" layout="column" ng-cloak>
    <div class="container body">
      <div class="main_container">

      <!--Side navigation-->
      <?php include "includes/sideNav.php";?>
      <!--/Side navigation-->

      <!-- top navigation -->
      <?php include "includes/topNavBar.php";?>
      <!-- /top navigation -->

        <!-- page content -->
        <div class="right_col" role="main">
          
        </div>
        <!-- /page content -->

        <!-- footer content -->
          <?php include "includes/footer.php";?>
        <!-- /footer content -->
      </div>
    </div>

      <!--JS Links Theme-->
      <?php include "includes/jsLinksThemes.php";?>
      <!--/JS Links Theme-->


       
       

    
  </body>
</html>