<?php
$host="localhost";
$user="root";
$password="";
$database="college";

$conn=mysqli_connect($host,$user,$password,$database);

if(!$conn){
 echo "Database connection failed";
}
?>