


<!--  <ul class="nav nav-tabs">
    <li class="active"><a data-toggle="tab" href=".home">Inbox</a></li>
    <li><a data-toggle="tab" href=".menu1">Sent</a></li>
    <li>
      <button data-toggle="modal" data-target="#newPost" class="btn btn-primary" style="width:100%;height:40px">Sent Notification</button>
    </li>
  </ul>-->

<h5 style="color:#333;"><b>News and Events</b></h5>
  <div class="tab-content tabsStyles">
  
    <div class="tab-pane fade in active home" style="overflow:auto;height:500px">
			<div style="border:0px solid red; background:#fff;padding:5px">
					<marquee onMouseOver="this.stop();" onMouseOut="this.start();" direction="up" scrollamount="4" loop="true" height="500px">

						<?php 
						include "../../includes/connection.php";
						//==== Getting Posts for verticle marquee ====//
						$sql = "SELECT * FROM $internalcms WHERE `post_status` = 'Publish' ORDER BY `id` DESC LIMIT 5000";
						$result = mysqli_query($conn,$sql);
						//==== Getting Posts for verticle marquee ====//
						
						$arr = array();
						if(mysqli_num_rows($result) > 0){
							while($row = mysqli_fetch_assoc($result)) {
								$arr[] = $row;	
							}	
						}

						foreach ($arr as $value) {
							echo "<div style=' border: 1px solid #999;margin: 10px;padding: 10px;border-radius: 5px;box-shadow: 2px 2px 2px #999;'>";
							echo "<b><u>".$value['title']."</u></b><br/>";
							echo $value['message']."<br/>";
							if($value['post_img'] != ""){
								echo "<a href=uploads/internalcms/".$value['post_img']." target='_blank'>Download</a><br/>";
							}
							echo "<b>Date : </b>".$value['post_date'];
							echo "</div>";
						}

						?>

					</marquee>
			</div>

    </div>

  </div>
