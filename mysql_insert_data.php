<?php
include("db.php");
$fname=$_POST["first_name"];
$age=$_POST["age"];
$mobile=$_POST["mobile_no"];
$city=$_POST["city"];
$sql="insert into student_detail values('','$fname',$age,$mobile,'$city')";
$result=mysqli_query($conn,$sql);
if($result)
{
 echo "Data inserted";
}
else
{
 echo "Not inserted";
}
?>