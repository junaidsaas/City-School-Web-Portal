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
          <h3 style="margin-top:65px;">Dashboard</h3>
          <hr/>
          <!--/Top Heading out of Row Class-->

          <div class="row">
            <div class="col-md-9 col-sm-12 col-xs-12" style="border:0px solid yellow">
              

              <?php //include "dashboard_includes/administrator_dashboard.php";?>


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
