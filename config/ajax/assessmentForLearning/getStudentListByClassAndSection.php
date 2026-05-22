<?php
  include "../../../includes/connection.php";
  $firstClass 	= $_GET['class'];
  $firstSection 	= $_GET['sec'];

  $sql = "SELECT * FROM $studentInfo WHERE class = '$firstClass' AND section = '$firstSection' ORDER BY regNo";
  $result = mysqli_query($conn, $sql);
  $arr = array();
  while($stuData = mysqli_fetch_assoc($result)){
    $arr[] = $stuData;
  }
  echo json_encode($arr);
?>
