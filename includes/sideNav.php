        <div class="col-md-3 left_col" style="border:0px solid red;height:1000px">
          <div class="left_col scroll-view">

            <div class="nav_title" style="border: 0px solid red;height:1px;padding:-10px">
              <!--a href="#" class="site_title">
                <img src="img/logo.png" width="218px">
              </a-->
            </div>

            <div class="clearfix"></div>

            <!-- menu profile quick info -->
            <div class="profile">
              <div class="profile_pic">
              <!--============ User Image ============-->
                <?php
                  if($_SESSION['ct_userImage']){
                    echo "<img src='uploads/".$_SESSION['ct_userImage']."' alt='...' style='width:70px;height:70px' class='img-circle profile_img'>";
                  }else{
                    echo "<img src='img/user-icon.jpg' alt='...' class='img-circle profile_img'>";
                  }
                ?>
                <!--============ /End User Image ============-->

              </div>
              <div class="profile_info">
                <span>Welcome,</span>
                <h2><?php echo $_SESSION['fname_ct']." ".$_SESSION['lname_ct'];?></h2>
              </div>
            </div>
            <!-- /menu profile quick info -->

            <br/><br/><br/><br/><br/><br/>

                       <!-- sidebar menu -->
            <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
              <div class="menu_section">
                <h3></h3>
                <ul class="nav side-menu">

                  <!--======== Administrator ========-->
                  <?php
                    if($_SESSION['ct_role'] == 'Administrator' OR $_SESSION['ct_role'] == 'Principal' OR $_SESSION['ct_role'] == 'Vice Principal' OR $_SESSION['ct_role'] == 'Operations'){
                  ?>
                  <!--======== /End Administrator ========-->
                   <li><a href="#/dashboard"><i class="fa fa-home"></i> Dashboard </a></li>
                   <li><a href="#/postarticle"><i class="fa fa-home"></i> Internal CMS </a></li>
                  <li>
                    <a><i class="fa fa-users"></i>Students <span class="fa fa-chevron-down"></span></a>
                      <ul class="nav child_menu">

                        <?php if($_SESSION['ct_role'] == 'Administrator'){?>
                          <li><a href="#/addStudent">Add New Student</a></li>
                        <?php }?>
                        <li><a href="">Students Log</a>

                            <ul class="nav child_menu">
                              <li><a href="#student_log_school_select">School wise Log</a></li>
                              <li><a href="#student_log_class_select">Class wise Log</a></li>
                            </ul>

                        </li>
                      </ul>
                  </li>


                  <li>
          <a><i class="fa fa-users"></i>Parents <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">

                      <?php if($_SESSION['ct_role'] == 'Administrator'){?>
                        <li><a href="#/addParent">Add New Parent</a></li>
                      <?php } ?>

                      <li><a href="">Parents Log</a>

                          <ul class="nav child_menu">
                            <li><a href="#allParentLog">All Parents Log</a></li>
                            <li><a href="#parentLogSchoolSelect">School wise Log</a></li>
                            <li><a href="#parentLogClassSelect">Class wise Log</a></li>
                          </ul>

                      </li>
                    </ul>
                  </li>


          <li>
          <a><i class="fa fa-user"></i>Teachers <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">

                      <?php if($_SESSION['ct_role'] == 'Administrator'){?>
                          <li><a href="#/addTeacher">Add New Teacher</a></li>
                      <?php } ?>

                      <li><a>Teachers Log</a>

                          <ul class="nav child_menu">
                            <li><a href="#/teacherLogSchoolSelect">School Wise Log</a></li>
                            <li><a href="#/teacherLogClassSelect">Class Wise Log</a></li>
                          </ul>

                      </li>

                      <?php if($_SESSION['ct_role'] == 'Administrator'){?>
                      <li><a href="#/teacherAttendance">Teacher daily Attendance</a></li>
                      <li><a href="#/teacherEditAttendance">Teacher Edit Attendance</a></li>
                      <?php } ?>

                    </ul>
                  </li>

                  <?php if($_SESSION['ct_role'] == 'Administrator'){?>
                    <li><a><i class="fa fa-pencil-square-o"></i>Time Table <span class="fa fa-chevron-down"></span></a>
                      <ul class="nav child_menu">
                        <li><a href="#timetable_teacher">Teacher Time Table</a></li>
                        <li><a href="#timetable_class">Student / Class Time Table</a></li>
                      </ul>
                    </li>
                  <?php } ?>

                  <li><a><i class="glyphicon glyphicon-user"></i>&nbsp;&nbsp;&nbsp;Assessment for Learning <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="#createTest">Create Test</a></li>
                      <li><a href="#studentReportCard">Student Report Card</a></li>
                      <li><a href="#studentStatusReport">Student Status Report</a></li>
                      <li><a href="#">Enter Student Progress</a></li>
                      <li><a>Section Wise </a>

                          <ul class="nav child_menu">
                            <li><a href="#">Formative Report</a></li>
                            <li><a href="#">Summative Report</a></li>
                          </ul>

                       </li>
                    </ul>
                  </li>
                   <li>
					<a><i class="glyphicon glyphicon-book"></i>&nbsp;&nbsp;&nbsp;Students' Assignment <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="#/class_learning">Class Learning</a></li>
                      <li><a href="#/class_learning_details">Class Learning Details</a></li>
                      <li><a href="#/home_learning">Home Learning</a></li>
                      <li><a href="#/home_learning_details">Home Learning Details</a></li>
                    </ul>
                  </li>


                    <li><a><i class="fa fa-pencil-square-o"></i>Attendance<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">

                      <?php if($_SESSION['ct_role'] == 'Administrator'){?>
                        <li><a href="#/attendance">Enter daily Attendance</a></li>
                      <?php }?>

                          <li><a>Reports</a>
                          <ul class="nav child_menu">
                            <li><a href="#">Daily</a></li>
                            <li><a href="#student_weekly_attendance">Weekly (Student)</a></li>
                            <li><a href="#teacher_weekly_attendance">Weekly (Teacher)</a></li>
                            <li><a href="#student_monthly_attendance">Monthly (Student)</a></li>
                            <li><a href="#teacher_monthly_attendance">Monthly (Teacher)</a></li>
                          </ul>


                      </li>
                    </ul>
                  </li>
                  <!--======== Administrator ========-->
                  <?php
                    }
                  ?>
                  <!--======== /End Administrator ========-->



                  <!--======== Class Teacher OR Subject Head + Class Teacher ========-->
                  <?php if(($_SESSION['ct_role'] == 'Class Teacher') OR ($_SESSION['ct_role'] == 'Subject Head + Class Teacher')){ ?>
                  <!--======== /End Class Teacher OR Subject Head + Class Teacher ========-->

                  <li><a href="#studentLogTeacher"><i class="fa fa-pencil-square-o"></i>Students Log</a></li>
                  <li><a href="#teachersLogByClassTeacher"><i class="fa fa-pencil-square-o"></i>Teachers Log</a></li>
                  <li><a href="#parentsLogOfStudentsForClassTeacher"><i class="fa fa-pencil-square-o"></i>Parents Log</a></li>

                  <li><a><i class="fa fa-pencil-square-o"></i>Attendance<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="#studentAttendanceByClassTeacher">Student Attendance</a></li>
                      <li><a href="#studentEditAttendanceByClassTeacher">Edit Attendance</a></li>
                    </ul>
                  </li>

                  <li><a><i class="fa fa-pencil-square-o"></i>Attendance Reports<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="#attendanceWeeklyReportByClassTeacher">Weekly Report</a></li>
                      <li><a href="#student_monthly_attendance">Monthly Report</a></li>
                    </ul>
                  </li>

                  <li><a href="#class_learning_for_classTeacher"><i class="fa fa-pencil-square-o"></i>Class Learning</a></li>
                  <li><a href="#home_learning_for_classTeacher"><i class="fa fa-pencil-square-o"></i>Home Learning</a></li>
                  <li><a href="#studentMarks"><i class="fa fa-pencil-square-o"></i>Student Marks</a></li>
                  <li><a href="#studentStatus"><i class="fa fa-pencil-square-o"></i>Student Status</a></li>
                  <li><a href="#studentStatusRRT"><i class="fa fa-pencil-square-o"></i>Student Status Report</a></li>
                  <!--======== Class Teacher OR Subject Head + Class Teacher ========-->
                  <?php } ?>
                  <!--======== /End Class Teacher OR Subject Head + Class Teacher ========-->




                  <!--======== Subject Head ========-->
                  <?php if($_SESSION['ct_role'] == 'Subject Head'){?>
                  <!--======== /End Subject Head ========-->
                  <li><a href="#studentLogTeacher"><i class="fa fa-pencil-square-o"></i>Students Log</a></li>
                  <li><a href="#parentsLogOfStudentsForClassTeacher"><i class="fa fa-pencil-square-o"></i>Parents Log</a></li>
                  <!--======== Subject Head ========-->
                  <?php }?>
                  <!--======== /End Subject Head ========-->



                  <!--======== Teacher ========-->
                  <?php if($_SESSION['ct_role'] == 'Teacher'){?>
                  <!--======== /End Teacher ========-->
                  <li><a href="#studentLogTeacher"><i class="fa fa-pencil-square-o"></i>Students Log</a></li>
                  <li><a href="#parentsLogOfStudentsForClassTeacher"><i class="fa fa-pencil-square-o"></i>Parents Log</a></li>
                  <!--======== Teacher ========-->
                  <?php }?>
                  <!--======== /End Teacher ========-->



                  <!--======== Parent ========-->
                  <?php if($_SESSION['ct_role'] == 'Parent'){?>
                  <!--======== /End Parent ========-->
                  <li><a href="#studentLogForParents"><i class="fa fa-pencil-square-o"></i>Students Log</a></li>
                  <li><a href="#studentAttendanceReport"><i class="fa fa-pencil-square-o"></i>Attendance Report</a></li>
                  <li><a href="#classLearning_parents"><i class="fa fa-pencil-square-o"></i>Class Learning</a></li>
                  <li><a href="#homeLearning_parents"><i class="fa fa-pencil-square-o"></i>Home Learning</a></li>
                  <li><a href="#reportCard"><i class="fa fa-pencil-square-o"></i>Report Card</a></li>
                  <li><a href="#sStatusReportPRT"><i class="fa fa-pencil-square-o"></i>Student Status</a></li>
                  <!--======== Parent ========-->
                  <?php }?>
                  <!--======== /End Parent ========-->










				  <!--li><a href="#"><i class="glyphicon glyphicon-credit-card"></i>&nbsp;&nbsp;&nbsp;User Management</a>
                    <ul class="nav child_menu">
                      <li><a href="index.html">Dashboard</a></li>
                      <li><a href="index2.html">Dashboard2</a></li>
                      <li><a href="index3.html">Dashboard3</a></li>
                    </ul>
                  </li-->

                </ul>
              </div>
            <!--  <div class="menu_section">
               <!-- <h3>Live On</h3>-->
                <!--<ul class="nav side-menu">
                  <!-- <li><a><i class="fa fa-graduation-cap"></i> Exam <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="e_commerce.html">Exam List - 1</a></li>
                      <li><a href="projects.html">Exam List - 1</a></li>
                      <li><a href="project_detail.html">Exam Grades</a></li>
                      <li><a href="contacts.html">Marks</a></li>
                    </ul>
                  </li>-->
                 <!-- <li><a><i class="fa fa-windows"></i> Payment / Receiving <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="page_403.html">Fees</a></li>
                      <li><a href="page_404.html">Extra Charges</a></li>
                      <li><a href="page_500.html">ETC</a></li>
                    </ul>
                  </li>-->
                  <!--<li><a><i class="fa fa-sitemap"></i> Library <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                        <li><a href="#level1_1">Level One</a>
                        <li><a>Level One<span class="fa fa-chevron-down"></span></a>
                          <ul class="nav child_menu">
                            <li class="sub_menu"><a href="level2.html">Level Two</a>
                            </li>
                            <li><a href="#level2_1">Level Two</a>
                            </li>
                            <li><a href="#level2_2">Level Two</a>
                            </li>
                          </ul>
                        </li>
                        <li><a href="#level1_2">Level One</a>
                        </li>
                    </ul>
                  </li>      -->
                 <!-- <li><a href="javascript:void(0)"><i class="fa fa-laptop"></i> Settings</a></li>
                </ul>
              </div>-->

            </div>
            <!-- /sidebar menu -->

            <!-- /menu footer buttons -->
            <div class="sidebar-footer hidden-small">
              <a data-toggle="tooltip" data-placement="top" title="Settings">
                <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="FullScreen">
                <span class="glyphicon glyphicon-fullscreen" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="Lock">
                <span class="glyphicon glyphicon-eye-close" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="Logout">
                <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
              </a>
            </div>
            <!-- /menu footer buttons -->
          </div>
        </div>
