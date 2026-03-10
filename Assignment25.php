<?php
//numericarray
$arr=[1,"red",true];
$arr[5]="green";
echo $arr[5];echo"<br>";
print_r($arr);echo"<br>";

//multidimensionalarray
$multi=[[10,20,30],[40,50,60]];
echo $multi[0][1];echo"<br>";

//associativearray
$assoc=["a"=>"Apple","b"=>"Banana","c"=>"Mango"];
echo $assoc["b"];echo"<br>";

//multiassociativearray
$macc_arr=[
"ahjfg"=>"Apple",
"bdfgdf"=>"Banana",
"c"=>["d"=>"Mango","e"=>["f"=>"Orange"]]
];
echo $macc_arr["c"]["e"]["f"];echo"<br>";

//arrayoperations
$arr2=$arr;
array_pop($arr2);
print_r($arr2);echo"<br>";

array_push($arr2,"er",4);
print_r($arr2);echo"<br>";

array_shift($arr2);
print_r($arr2);echo"<br>";

array_unshift($arr2,"first","second");
print_r($arr2);echo"<br>";

//sorting
$arr5=[1,45,67,4,12,43,11];
sort($arr5);
print_r($arr5);echo"<br>";
rsort($arr5);
print_r($arr5);echo"<br>";

//arrayslice
$arr3=array_slice($arr2,2,4);
print_r($arr3);echo"<br>";

//arraymerge
$merge=array_merge($arr3,$arr);
print_r($merge);echo"<br>";

//arrayunique
$arr_uni=[1,2,1,2,4,1,2,3,4,5];
$unique=array_unique($arr_uni);
print_r($unique);echo"<br>";

//typechecking
$v_int="45";
if(is_int($v_int)){
echo"integer";
}else{
echo"notinteger";
}
echo"<br>";

if(is_numeric($v_int)){
echo"numeric";
}
echo"<br>";

//empty
$val="";
if(empty($val)){
echo"empty";
}else{
echo"value";
}
echo"<br>";

//isset
$name="raj";
if(isset($name)){
echo"exist";
}
echo"<br>";

//typeconversion
$str="45";
$num=intval($str);
echo gettype($num);echo"<br>";
echo $num;echo"<br>";

//boolval
$val=0;
echo boolval($val);echo"<br>";

//settype
$number="100";
settype($number,"integer");
echo gettype($number);echo"<br>";
echo $number;echo"<br>";

//unset
$a=50;
unset($a);
if(isset($a)){
echo"value";
}else{
echo"removed";
}
?>