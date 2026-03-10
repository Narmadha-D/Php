<?php
include "db1.php";

$sql="UPDATE student1 
SET name='naru', age=25, course='MCA', mark=95 
WHERE id=6";

$result=mysqli_query($conn,$sql);

if($result)
{
    echo "Data updated";
}
else
{
    echo "Not worked";
}
?>