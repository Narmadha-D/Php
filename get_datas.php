<?php
include("db1.php");
$sql="select * from student1";
$result=mysqli_query($conn,$sql);
while($row=mysqli_fetch_assoc($result)){
    echo $row['id'].""
    . $row['name'].""
    . $row['age'].""
    .$row['course'].""
    .$row['mark']."<br>";
}
echo "<br><br>Mysqli_fetch_array <br>";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_array($result);
print_r($row);

echo "<br><br>Mysqli_fetch_row <br>";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_row($result);
print_r($row);

echo "<br><br>Mysqli_fetch_all <br>";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_all($result);
print_r($row);
?>
