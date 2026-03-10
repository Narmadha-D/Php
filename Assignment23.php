<?php
$fname='rajen';
$lname='kumar';
$degree="Bsc";
echo"<h1>Welcome".$fname."".$lname."</h1>";
echo"<h3>Degree:".$degree."</h3>";
$age=45;
$price=67.90;
$bool=true;
$e=Null;
$str="Narmadha";
echo"<h3>Datatypes</h3>";
var_dump($age);
echo"<br>";
var_dump($price);
echo"<br>";
var_dump($bool);
echo"<br>";
var_dump($e);
echo"<br>";
var_dump($str);
echo"<br>";
echo "<h1>Array</h1>";
$arr=array("Narmadha",45,"chennai");
print_r($arr);
echo "<br>";
echo "<br><input type='text' placeholder='name'>";
//class and object
class person{
    public $college="ABC College";
    public function show(){
        return "welcome to".$this->college;
    }
}
$obj=new Person();
echo"<br><br>";
echo $obj->show();
//function
function add($a){
    return $a+$a;
}
echo"<br><br>";
echo "Add result:".add(10);
function sum($a,$b=50){
    return $a+$b;
}
echo"<br><br>";
echo"Default parameter :".sum(20);
function total(...$num){
    $sum=0;
    foreach($num as $value){
        $sum += $value;
    }
    return $sum;
}
echo "<br>";
echo "variable length sum:".total(1,2,3,4,5);
//call by value
function callbyvalue($a){
    $a =$a+20;
}
$x=40;
callbyvalue($x);
echo"<br>";
echo"call by value x=".$x;
//call by reference
function callbyreference($a){
    $a=$a+20;
}
$y=40;
callbyreference($y);
echo "<br>";
echo"call by reference y=".$y;

