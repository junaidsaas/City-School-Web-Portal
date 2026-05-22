<link rel="stylesheet" type="text/css" href="../../lib/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="../../styles/attendance.css">
<style type="text/css">
body{
	background:#f7f7f7;
}        
</style>

<?php
error_reporting(0);
if($_POST['month']){




	include "../../includes/connection.php";


	$regNo= $_POST['reg'];
	$month= $_POST['month'];

	$sql = "SELECT * FROM $teacheratten WHERE teaRegNo = '$regNo' AND attDate LIKE '%-".$month."%'";
	$result = mysqli_query($conn, $sql);
	
	

	$arr = array();
	if(mysqli_num_rows($result) > 0){
		while($row = mysqli_fetch_assoc($result)) {
			$arr[] = $row;	
		}
	}







/* Set the default timezone */
date_default_timezone_set("America/Montreal");

/* Set the date */
$date = strtotime(date("Y-m-d"));

$month = substr($_POST['month'],0,2);
$year = substr($_POST['month'],3,4);
$firstDay = mktime(0,0,0,$month, 1, $year);
$title = strftime('%B', $firstDay);
$dayOfWeek = date('D', $firstDay);
$daysInMonth = cal_days_in_month(0, $month, $year);
/* Get the name of the week days */
$timestamp = strtotime('next Sunday');
$weekDays = array();
for ($i = 0; $i < 7; $i++) {
  $weekDays[] = strftime('%A', $timestamp);
  $timestamp = strtotime('+1 day', $timestamp);
}
$blank = date('w', strtotime("{$year}-{$month}-01"));
?>



<table class='table table-bordered' style="font-size:12px;font-weight:bold;background:#fff;border:1px solid #d6d6d6;text-align:center">
  <tr>
    <!--Week Name-->
    <?php foreach($weekDays as $key => $weekDay) : ?>
      <td class="text-center" style="background:#e9e9ea;"><?php echo $weekDay ?></td>
    <?php endforeach ?>
    <!--/End Week Name-->
  </tr>
  <tr>
    <!--Week Days if Blank-->
    <?php for($i = 0; $i < $blank; $i++): ?>
      <td style="background:#7f7f7f"></td>
    <?php endfor; ?>
    <!--/End Week Days if Blank-->

      <?php for($i = 1; $i <= $daysInMonth; $i++): ?>
        
        <td class="colorWorkingDays">
           
           <?php echo $i; ?>




           <?php 
           //print_r($arr);
	           foreach ($arr as $key => $value) {
	           	if($i == substr($value['attDate'],0,2)){
	           		 if($value['status'] == 'Present'){echo "<span class='present'><b>".$i."</b></span>";}
					       if($value['status'] == 'Absent'){echo "<span class='absent'><b>".$i."</b></span>";}
					       if($value['status'] == 'Exemption'){echo "<span class='exemption'><b>".$i."</b></span>";}
					       if($value['status'] == 'Leave'){echo "<span class='leave'><b>".$i."</b></span>";}
					       if($value['status'] == 'Late'){echo "<span class='late'><b>".$i."</b></span>";}
	           	}
	           }
           ?>


        </td>
    
      <?php if(($i + $blank) % 7 == 0): ?>
    </tr>
    <tr>
    <?php endif; ?>
    <?php endfor; ?>

    <!--Week Days if Blank-->
    <?php for($i = 0; ($i + $blank + $daysInMonth) % 7 != 0; $i++): ?>
      <td style="background:#7f7f7f"></td>
    <?php endfor; ?>
    <!--/End Week Days if Blank-->

  </tr>
</table>


<?php } ?>