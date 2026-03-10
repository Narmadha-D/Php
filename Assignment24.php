<?php

$name="Rajan";
$age=45;
$degree="BSC";

echo $name."<br>";
echo $age."<br>";
echo $degree."<br>";

$arr=array("Hello","World","PHP","Program");

print_r($arr);
echo "<br>";

$str=implode(" - ",$arr);
echo $str."<br>";

echo strlen($str)."<br>";
echo substr("Hello World",2,5)."<br>";
echo str_replace("Hello","Hi","Hello World")."<br>";
echo str_repeat("PHP ",3)."<br>";
echo str_pad("PHP",10,"*")."<br>";

function add($a){
return $a+$a;
}

echo add(10)."<br>";

function sum($a,$b=50){
return $a+$b;
}

echo sum(20)."<br>";
echo sum(20,10)."<br>";

function total(...$num){
$sum=0;
foreach($num as $v){
$sum+=$v;
}
return $sum;
}

echo total(1,2,3,4,5)."<br>";

function change(&$x){
$x=$x+10;
}

$a=20;
change($a);
echo $a."<br>";

$bn=null;

$res=$bn ?? 1;
var_dump($res);

echo "<br>";

$res2=($bn>0)?$bn:1;
var_dump($res2);

echo "<br>";

$mark=60;

if($mark>50){
echo "Pass<br>";
}
else{
echo "Fail<br>";
}

$day=2;

switch($day){

case 1:
echo "Monday<br>";
break;

case 2:
echo "Tuesday<br>";
break;

default:
echo "Other Day<br>";

}

for($i=1;$i<=3;$i++){
echo $i."<br>";
}

?>