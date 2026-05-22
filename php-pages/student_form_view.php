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



    <!--Custom Links-->
    <link href="css/dashboard.css" rel="stylesheet">
    <!--/Custom Links-->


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
          

              <!--Top Heading out of Row Class-->
              <h1 style="margin-top:65px;">Student form View</h1>
              <hr/>
              <!--/Top Heading out of Row Class-->

     



          <!--Form First Row-->
          <div class="row">
            
            <div class="col-md-12 col-sm-12 col-xs-12" style="border:0px solid red">












<!--[Preview Covering Note]-->
    <div class="panel panel-default panel-primary" id="panel">
        <div class="panel-heading"><h1 class="panel-title">Registration No. 457979</h1></div><!--Panel Heading Close-->
        <div class="panel-body" id="panelBody">
        <div class="col-md-2"><center><img src="img/user-icon.jpg" width="150px" style="border:2px solid #cfcfcf;border-radius:10px"></center></div>

        <div class="col-md-10">
        	

          <table border="0" class="table table-striped" style="margin:0px">
            <tr>
              <td width="25%"><b>Name</b></td>
              <td width="25%">Kashif Fazal</td>
              <td width="25%"><b>Gender</b></td>
              <td width="25%">Male</td>              
            </tr>
            <tr>
              <td><b>Class</b></td>
              <td>10th</td>
              <td><b>Section</b></td>
              <td>A</td>              
            </tr>
            <tr>
              <td><b>Name of Sibling in PAF</b></td>
              <td>None</td>
              <td><b>Class / Section of Sibling</b></td>
              <td>None</td>              
            </tr>
            <tr>
              <td><b>Email Address</b></td>
              <td>
              	<ul style="margin:0px;padding:0px">
              		<li>kashiffazal@gmail.com</li>
					<li>kashif.fazal@newtalesinc.com</li>
              	</ul>
              </td>
              <td><b>Mobile No.</b></td>
              <td>
              	<ul style="margin:0px;padding:0px">
              		<li>0315-2048416</li>
					<li>0311-4679248</li>
              	</ul>              	
              </td>              
            </tr>            
           </table>

        </div>




        </div><!--Panel Body Close-->
    </div><!--Main Panel Close-->
    <!--[Preview Covering Note]-->















            </div><!--End col-md-3 col-sm-6 col-xs-12 (First Col)-->
            
          </div><!--End Main Row Class-->
          <!--/Form Fifth Row-->
       




           
          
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