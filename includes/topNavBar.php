        <div class="top_nav" style="border:0px solid green">
          <div class="nav_menu" style="border:0px solid red">



          <div class="row" style="margin:0px;padding:0px">
            
            <div class="col-md-4 col-sm-12 col-xs-12">
              <div class="nav toggle">
                <a id="menu_toggle"><i class="fa fa-bars"></i></a>
              </div>
            </div>
            
            <div class="col-md-4 col-sm-12 col-xs-12">
              <center><img src="img/logo.png" width="200px" style="margin:0px;padding:0px"></center>
            </div>

            <div class="col-md-4 col-sm-12 col-xs-12">
                <!--Setting or Logout Dropdown-->
              <ul class="nav navbar-nav navbar-right">
                <li class="">
                  <a href="javascript:;" class="user-profile dropdown-toggle" data-toggle="dropdown" aria-expanded="false">

              <!--============ User Image ============-->
                <?php
                  if($_SESSION['ct_userImage']){
                    echo "<img src='uploads/".$_SESSION['ct_userImage']."' alt='...' style='border:2px solid #fcfcfc;width:40px;height:40px'>";
                  }else{
                    echo "<img src='img/user-icon.jpg' alt='...' style='border:2px solid #fcfcfc;width:40px;height:40px'>";
                  }
                ?>
                <!--============ /End User Image ============-->


                    <?php echo $_SESSION['fname_ct'];?>
                    <span class=" fa fa-angle-down"></span>
                  </a>
                  <ul class="dropdown-menu dropdown-usermenu pull-right">
                    <li><a href="javascript:;">Users Settings</a></li>
                    <li><a href="config/logout.php"><i class="fa fa-sign-out pull-right"></i> Log Out</a></li>
                  </ul>
                </li>
              </ul>
            <!--/Setting or Logout Dropdown-->
            </div>

          </div>



            <nav class="" role="navigation">




              



            

            </nav>
          </div>
        </div>

        <!--                 <li role="presentation" class="dropdown">
                  <a href="javascript:;" class="dropdown-toggle info-number" data-toggle="dropdown" aria-expanded="false">
                    <i class="fa fa-envelope-o"></i>
                    <span class="badge bg-green">6</span>
                  </a>
                  <ul id="menu1" class="dropdown-menu list-unstyled msg_list" role="menu">
                    <li>
                      <a>
                        <span class="image"><img src="temp/images/img.jpg" alt="Profile Image" /></span>
                        <span>
                          <span>John Smith</span>
                          <span class="time">3 mins ago</span>
                        </span>
                        <span class="message">
                          Film festivals used to be do-or-die moments for movie makers. They were where...
                        </span>
                      </a>
                    </li>
                    <li>
                      <a>
                        <span class="image"><img src="temp/images/img.jpg" alt="Profile Image" /></span>
                        <span>
                          <span>John Smith</span>
                          <span class="time">3 mins ago</span>
                        </span>
                        <span class="message">
                          Film festivals used to be do-or-die moments for movie makers. They were where...
                        </span>
                      </a>
                    </li>
                    <li>
                      <a>
                        <span class="image"><img src="temp/images/img.jpg" alt="Profile Image" /></span>
                        <span>
                          <span>John Smith</span>
                          <span class="time">3 mins ago</span>
                        </span>
                        <span class="message">
                          Film festivals used to be do-or-die moments for movie makers. They were where...
                        </span>
                      </a>
                    </li>
                    <li>
                      <a>
                        <span class="image"><img src="temp/images/img.jpg" alt="Profile Image" /></span>
                        <span>
                          <span>John Smith</span>
                          <span class="time">3 mins ago</span>
                        </span>
                        <span class="message">
                          Film festivals used to be do-or-die moments for movie makers. They were where...
                        </span>
                      </a>
                    </li>
                    <li>
                      <div class="text-center">
                        <a>
                          <strong>See All Alerts</strong>
                          <i class="fa fa-angle-right"></i>
                        </a>
                      </div>
                    </li>
                  </ul>
                </li> -->