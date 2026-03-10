<?php
$conn=mysqli_connect("localhost","root","","college");
$age=$_GET["age"];
$sql="select * from student1 where age='$age'";
$result=mysqli_query($conn,$sql);
$data=[];
while($row=mysqli_fetch_assoc($result)){
    $data[]=$row;
}
echo json_encode($data);
?>

