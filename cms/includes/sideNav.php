        <div class="col-md-3 left_col menu_fixed" style="border:0px solid red;height:5000px">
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
                <?php error_reporting(0); session_start();
                  if($_SESSION['userImage_cms']){
                    echo "<img src='../uploads/".$_SESSION['userImage_cms']."' alt='...' style='width:70px;height:70px' class='img-circle profile_img'>";
                  }else{
                    echo "<img src='../img/user-icon.jpg' alt='...' class='img-circle profile_img'>";
                  }
                ?>
                <!--============ /End User Image ============-->
              </div>
              <div class="profile_info">
                <span>Welcome to CMS</span>
                <h2><?php echo $_SESSION['fname_cms']." ".$_SESSION['lname_cms'];?></h2>
              </div>
            </div>
            <!-- /menu profile quick info -->

            <br/><br/><br/><br/>

                       <!-- sidebar menu -->
            <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
              <div class="menu_section">
                <h3></h3>
                <ul class="nav side-menu">
                  <li><a href="#/dashboard"><i class="fa fa-home"></i> Dashboard </a></li>
                  <li><a href="#/postLog"><i class="fa fa-pencil-square"></i>Post News</a></li>
                 <li><a href="#/userLog"><i class="fa fa-user"></i>User Management</a></li>
                  

                  <!--li><a href="">Create Users</a>
                    <ul class="nav child_menu">
                      <li><a href="#addTeacher">Teachers</a></li>
                      <li><a href="#addParent">Parents</a></li>
                    </ul>
                  </li-->
            </ul>
          </div>
           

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