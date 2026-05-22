 
  <ul class="nav nav-tabs">
    <li class="active"><a data-toggle="tab" href=".home">Inbox</a></li>
    <li><a data-toggle="tab" href=".menu1">Sent</a></li>
    <li>
      <button data-toggle="modal" data-target="#newPost" class="btn btn-primary" style="width:100%;height:40px">Sent Notification</button>
    </li>
  </ul>


  <div class="tab-content tabsStyles">
    <div class="tab-pane fade in active home" style="overflow:auto;height:500px">

             <md-content>
                <md-list>
                  <md-list-item class="md-3-line" ng-repeat="item in [1,2,3,4,5,6,7,8,9,0]" style="border:0px solid red;height: auto;    padding: 10px 20px;">
                    <img ng-src="{{item.face}}?{{$index}}" class="md-avatar" alt="{{item.who}}">
                    <div class="md-list-item-text">
                      <h3>Notification title</h3>
                      <h4>Administrator</h4>
                      <p>Column selection can be used to select a rectangular area of a file. Column selection doesn't operate via a separate mode, instead it makes use of multiple selections. You can use additive selections to select multiple blocks of text, or subtractive selections to remove a block.</p>
                      <hr style="margin:2px 0px">
                      <p><strong>Attachment : </strong> <a href="" target="_blank">View file</a>
                        <strong>Date:</strong>15-06-2016</p>
                      <hr style="border:1px dashed #999;margin:10px 0px 2px 0px"/>
                    </div>
                    <!-- <md-divider md-inset ng-if="!$last"></md-divider> -->
                  </md-list-item>
                </md-list>
              </md-content>

    </div>
    <div class="tab-pane fade menu1">


           <md-content>
              <md-list>
                <md-list-item class="md-3-line" ng-repeat="item in [1,2,3]" style="border:0px solid red;height: auto;    padding: 10px 20px;">
                  <div class="md-list-item-text">
                    <h3>Title</h3>
                    <h4>Receiver details</h4>
                    <p>Column selection can be used to select a rectangular area of a file. Column selection doesn't operate via a separate mode, instead it makes use of multiple selections. You can use additive selections to select multiple blocks of text, or subtractive selections to remove a block.</p>
                      <hr style="margin:2px 0px">
                      <p><strong>Attachment : </strong> <a href="" target="_blank">View file</a>
                        <strong>Date:</strong>15-06-2016</p>
                      <hr style="border:1px dashed #999;margin:10px 0px 2px 0px"/>
                  </div>
                </md-list-item>
              </md-list>
            </md-content>




    </div>
  </div>











<!-- Modal For New POST-->
  <div class="modal fade" id="newPost" role="dialog">
    <div class="modal-dialog modal-md">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Add Notification</h4>
        </div>

        <form method="POST" action="config/addNotification.php" enctype="multipart/form-data">
          
          <div class="modal-body">
            <input type="text" name="post_title" class="form-control" placeholder="Notification Title" required>
            <br/>
            <!--div text-angular="text-angular" name="htmlcontent" ng-model="htmlcontent" style="background:#fff;border:2px solid red;"></div-->
            <text-angular ta-toolbar="[['h1','h2','h3'],['bold','italics']]" ng-model="msg"></text-angular>
            <input type="hidden" name="message" value="{{msg}}">
            <input type="file" name="doc_file" class="form-control"/>
        
          </div><!--End Body-->
          
          <div class="modal-footer">
            <div class="row">
              <div class="col-md-4">
                
                <select name="receiver" ng-model="receiver" class="form-control" required>
                  <option value="">Select Receiver</option>
                  <option>All Teachers</option>
                  <option>Specific Teacher</option>
                  <option>All Parents</option>
                  <option>Specific Parent</option>
                </select>

              </div><!--end col-md-4-->
              <div class="col-md-4">
                
                <select ng-if="receiver == 'All Teachers' || receiver == 'All Parents'" name="class" ng-model="class" class="form-control" required>
                  <option value="">Select Class</option>
                  <option>All Classes</option>
                  <option>1</option>
                  <option>2</option>
                  <option>3</option>
                  <option>4</option>
                </select>

                <input type="text" ng-if="receiver == 'Specific Teacher'" ng-model="empNum" class="form-control" placeholder="Teacher EmpNo" required>
                <input type="text" ng-if="receiver == 'Specific Parent'" ng-model="empNum" class="form-control" placeholder="Student RegNo" required>

              </div><!--end col-md-4-->
              <div class="col-md-4">
                <select name="section" ng-if="class != '' && receiver == 'All Parents' || class != '' && receiver == 'All Teachers'" class="form-control" required>
                  <option value="">Select Section</option>
                  <option>All Section</option>
                  <option>A</option>
                  <option>B</option>
                  <option>C</option>
                  <option>D</option>
                </select>
              </div><!--end col-md-4-->
            </div><!--End Row-->

            <hr/>

              <div style="width:100%;text-align:right">
                <input type="submit" name="cms_post" class="btn btn-primary" value="Send"/>
              </div>
          </div><!--end Footer-->

        </form>
      </div>
      
    </div>
  </div>
