<?php
$data=[
    "name"=>"Narmadha",
    "age"=>24,
    "city"=>"chennai"
];
$json=json_encode($data);
echo $json;
echo "<br>";
$json='{"name":"Narmadha","age":22,"city":"chennai"}';
$data1=json_decode($json,true);
echo $data1["name"];
echo "<br>";
echo $data1["age"];
?>