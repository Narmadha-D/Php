<?php

include("db.php");

$fname=$_POST["first_name"];
$age=$_POST["age"];
$city=$_POST["city"];
$mobile_no=$_POST["mobile_number"];

$image_name=rand(1000,100000)."-".$_FILES["pro_image"]["name"];
$temp_folder=$_FILES["pro_image"]["tmp_name"];

$des_folder="img/";

if(move_uploaded_file($temp_folder,$des_folder.$image_name))
{

echo "Image Uploaded <br>";

$sql="INSERT INTO student_details(student_name,age,city,mobile_number,pro_image)
VALUES('$fname','$age','$city','$mobile_no','$image_name')";

$result=mysqli_query($conn,$sql);

if($result)
{
echo "Data Inserted Successfully";
}
else
{
echo "Data Not Inserted";
}

}

?>