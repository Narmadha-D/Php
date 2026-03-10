<?php
include("db.php");

$data=json_decode(file_get_contents("php://input"),true);

if($data==null){
 echo "No JSON data received";
 exit();
}

$fname=$data["first_name"];
$age=$data["age"];
$mobile=$data["mobile_no"];
$city=$data["city"];

$sql="INSERT INTO student_detail(first_name,age,mobile_no,city)
VALUES('$fname','$age','$mobile','$city')";

$result=mysqli_query($conn,$sql);

if($result){
 echo "Data inserted";
}else{
 echo "Error";
}

?>