<?php  session_start();
  include "../../includes/connection.php";

  date_default_timezone_set("Asia/Karachi"); 
  $cDate = date('d-m-Y');
  //$time = date('h:i:s a');

  $sql = "SELECT id FROM $studentInfo";
  $result = mysqli_query($conn, $sql);
  $totalStudents = mysqli_num_rows($result);

  $sql = "SELECT id FROM $stuAttendance WHERE attDate = '$cDate' AND status = 'Present'";
  $result = mysqli_query($conn, $sql);
  $totalStuPresent = mysqli_num_rows($result);

  $sql = "SELECT id FROM $teacherInfo";
  $result = mysqli_query($conn, $sql);
  $totalTeachers = mysqli_num_rows($result);

  $sql = "SELECT id FROM $teacheratten WHERE attDate = '$cDate' AND status = 'Present'";
  $result = mysqli_query($conn, $sql);
  $totalTesPresent = mysqli_num_rows($result);
  
    $loginid = $_SESSION['refId_ct'];
    $sql14 = "SELECT * FROM $users where refId = '$loginid'";
	$run_user = mysqli_query($conn,$sql14);
	$row=mysqli_fetch_array($run_user);
	$usercategory = $row['role'];
  
?>


          <!--Top Heading out of Row Class-->
    <div class="row" style="border:0px solid red">
      <div class="col-md-6 col-sm-6 col-xs-12"><h3>Dashboard</h3></div>
      <div class="col-md-6 col-sm-6 col-xs-12" style="text-align:right"><button data-toggle="modal" data-target="#newPost" class="btn btn-primary">Add New Post</button></div>
    </div>
	
	<!-- internal cms starts here model -->
	<!-- Modal For New POST-->
  <div class="modal fade" id="newPost" role="dialog">
    <div class="modal-dialog modal-md">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header" style="background:#EDEDED;">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Add New Post</h4>
        </div>

        <form method="POST" action="internal_cms/internalcms.php" enctype="multipart/form-data">
                <div class="modal-body">
                        <input type="text" name="post_title" class="form-control" placeholder="Post Title" required>
						<br/>
						<input type="file" name="doc_file" class="form-control"/>
                        <br/>
                        
        <!--div text-angular="text-angular" name="htmlcontent" ng-model="htmlcontent" style="background:#fff;border:2px solid red;"></div-->
       <text-angular ta-toolbar="[['h1','h2','h3'],['bold','italics']]" ng-model="msg"></text-angular>
        <input type="hidden" name="message" value="{{msg}}">
        



                </div><!--End Body-->
                <div class="modal-footer">
                        <div class="row">
                                <div class="col-md-8 col-sm-6 col-sx-12">
                                        <select name="satus" class="form-control" style="width:200px" required>
                                                <option value="">Select Status</option>
                                                <option>Publish</option>
                                                <option>Draft</option>
                                        </select>                                
                                </div>
                                <div class="col-md-4 col-sm-6 col-sx-12">
                                        <input type="submit" name="cms_post" class="btn btn-primary" value="Submit"/>
                                </div>
                        </div>

                </div><!--end Footer-->
        </form>
      </div>
      
    </div>
  </div>
	
	
	
	
	<!-- internal cms ends here modal -->
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
    </div>
          <hr/>
          <!--/Top Heading out of Row Class-->

          <div class="row">
            <div class="col-md-9 col-sm-12 col-xs-12" style="border:0px solid yellow">
              

              <?php include "dashboard_includes/administrator_dashboard.php";?>


            </div><!--End col-md-9 col-sm-12 col-xs-12 (First Col)-->

            <div class="col-md-3 col-sm-12 col-xs-12" style="border:0px solid red">
              

                        <!--Students Widget-->
						<?php if(!($usercategory == 'Class Teacher') AND !($usercategory == 'Parent') AND !($usercategory == 'Subject Head') AND !($usercategory == 'Teacher') AND !($usercategory == 'Operations')){?>
                        <div class="tile-stats tile-stats-student-custom" style="background:#0073b7;">
                          <div class="icon" style="color:#fff;padding:35px 40px 0px 0px;"><i class="fa fa-group (alias)"></i></div>
                          <div class="count"><?php echo $totalStudents; ?></div>
                          <h3 style="color:#fff">Total<br/>Students</h3>
                          <!-- <p><b>Total students in school: <?php echo $totalStudents; ?></b></p> -->
                        </div>
						<?php } ?>
                        <!--/Students Widget-->
                     
                        <!--Teachers Widget-->
						<?php if(!($usercategory == 'Class Teacher') AND !($usercategory == 'Parent') AND !($usercategory == 'Subject Head') AND !($usercategory == 'Teacher') AND !($usercategory == 'Operations')){?>
                        <div class="tile-stats tile-stats-teacher-custom">
                        <div class="icon" style="color:#fff;padding:35px 30px 0px 0px;"><i class="fa fa-group (alias)"></i></div>
                          <div class="count"><?php echo $totalStuPresent; ?></div>
                          <h3 style="color:#fff">Students<br/>Present</h3>
                          <!-- <p><b>Total students present today: 68</b></p> -->
                        </div>
						<?php }?>
                        <!--/Teachers Widget-->

                        <!--Parents Widget-->
						<?php if(!($usercategory == 'Class Teacher') AND !($usercategory == 'Parent') AND !($usercategory == 'Subject Head') AND !($usercategory == 'Teacher') AND !($usercategory == 'Operations')){?>
                        <div class="tile-stats tile-stats-parent-custom" style="background:#663399;">
                          <div class="icon" style="color:#fff;padding:35px 30px 0px 0px;"><i class="glyphicon glyphicon-user"></i></div>
                          <div class="count"><?php echo $totalTeachers; ?></div>
                          <h3 style="color:#fff">Total<br/>Teachers</h3>
                          <!-- <p>Total teachers in school: 12</p> -->
                        </div>
						<?php }?>
                        <!--/Parents Widget-->

                        <!--Attendance Widget-->
						<?php if(!($usercategory == 'Class Teacher') AND !($usercategory == 'Parent') AND !($usercategory == 'Subject Head') AND !($usercategory == 'Teacher') AND !($usercategory == 'Operations')){?>
                        <div class="tile-stats tile-stats-parent-custom" style="background:#8B0000">
                          <div class="icon" style="color:#fff;padding:35px 30px 0px 0px;"><i class="glyphicon glyphicon-user"></i></div>
                          <div class="count"><?php echo $totalTesPresent ?></div>
                          <h3 style="color:#fff">Teachers<br/> Present</h3>
                          <!-- <p>Total teachers absent today: 1199</p> -->
                        </div>
						<?php }?>
                        <!--/Attendance Widget-->

                    
            </div><!--End col-md-3 col-sm-12 col-xs-12 (Second Col)-->
          </div><!--End Main Row Class-->
