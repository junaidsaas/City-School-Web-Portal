<?php
  error_reporting(0);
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
    $sql = "DELETE FROM $studentTest WHERE id = '$id'";
    if(mysqli_query($conn, $sql)){echo "Deleted";
    }else{echo mysqli_error($conn);}
  }







?>
