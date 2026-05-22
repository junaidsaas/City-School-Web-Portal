<?php
  //error_reporting(0);
  include "../../../includes/connection.php";
  $id = $_GET['id'];



  $sql = "SELECT * FROM $studentTestMarks WHERE test_RefId = '$id'";
  $request = mysqli_query($conn, $sql);

  $arr = array();
  while($stuMarksData = mysqli_fetch_assoc($request)){
    $arr[] = $stuMarksData;
  }//End while loop

  if(sizeof($arr) > 0){
    echo "false";
  }else{
    $sql = "SELECT * FROM $studentTest WHERE id = '$id'";
    $request = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($request);
    echo json_encode($row);
  }




?>
