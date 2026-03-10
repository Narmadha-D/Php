<?php
include('db1.php');
$sql="insert into student1 values(8,'Narmadha',22,'Msc',88),(7,'prithi',23,'bsc',90),(9,'sanjay',24,'mca',95)";
$result=mysqli_query($conn,$sql);
if($result){
    echo "Data inserted successfully";
}else{
    echo "Error inserting data: " . mysqli_error($conn);    
}
print_r($result);
?>