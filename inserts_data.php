<?php
$server_name = "localhost";//name of the server
$username = "root";//username of the database
$password = "";//password of the database
$database="ajax";//name of the database
$conn=mysqli_connect($server_name, $username, $password, $database);//function to connect to the database
$name=$_POST["first_name"];
$age=$_POST["age"];
$mobile=$_POST["mobile"];
$sql="INSERT INTO stud(first_name,age,mobile) VALUES ('$name','$age','$mobile')";
if(mysqli_query($conn,$sql)){
    echo "Data Inserted Successfully";
}else{
    echo "Error:";
}


?>