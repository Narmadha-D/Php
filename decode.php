<?php
$json='{"name":"Narmadha","age":21,"city":"chennai"}';
$data=json_decode($json,true);
echo "Name:".$data["name"];
echo "<br>";
echo "Age:".$data["age"];
echo "<br>";
echo "City:".$data["city"];
echo "<br>";
?>

