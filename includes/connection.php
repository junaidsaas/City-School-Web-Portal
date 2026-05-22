<?php

//Local Info
//$servername = "localhost";
//$username = "root";
//$password = "";
//$dbname = "ctschools";


//Hosting Info
//$servername = "localhost";
//$username = "nrcompk_haris";
//$password = "p9~BRh{_qIIc";
//$dbname = "nrcompk_cityschool";



//New Hostiong
$servername = "localhost";
$username = "pafiantr_kashif";
$password = "kma123$";
$dbname = "pafiantr_cts";


// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
/*if (!$conn) {
    die("Cretical Error:" . mysqli_connect_error());
}*/


//echo "Connected successfully";

$studentInfo = "studentInfo";
$teacherInfo = "teacherInfo";
$stuAttendance = "stuattendance";
$teacheratten = "teacheratten";
$parentInfo = "parentInfo";
$sectionTimeTable = "sectionTimeTable";
$classLearning = "classlearning";
$homeLearning = "homelearning";
$studentMarks = "studentmarks";
$post = "post";
$users = "users";
$internalcms = "internalcms";
$studentTest = "studenttest";
$studentTestMarks = "studentTestMarks";
$studentStatus = "studentsstatus";
?>


