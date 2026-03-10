<?php
$server_name = "localhost";//name of the server
$username = "root";//username of the database
$password = "";//password of the database
$database="college";//name of the database
$conn=mysqli_connect($server_name, $username, $password, $database);//function to connect to the database
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());//die() function is used to terminate the current script and display an error message if the connection fails
}else{
echo "Connected successfully";//echo "Connected successfully";
}
?>