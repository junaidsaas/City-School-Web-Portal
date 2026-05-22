<?php
  error_reporting(0);
  include "../../../includes/connection.php";

  $sql = "SELECT * FROM $studentTest";
  $request = mysqli_query($conn, $sql);

  $arr = array();
  while($row = mysqli_fetch_assoc($request)){$arr[] = $row;}//End while loop

  echo json_encode($arr);
?>
