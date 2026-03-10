<?php
include('db.php');
$sql="update students set student_name='Jane Doe', marks=90, grade='A+', city='chennai', phone_no=9876543210 where id=101";
$result=mysqli_query($conn,$sql);
if($result){
    echo "Data updated successfully";
}else{
    echo "Error updating data: " . mysqli_error($conn);    
}
print_r($result);
?>
