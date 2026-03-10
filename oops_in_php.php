<?php

echo "<h2>1. Encapsulation + Inheritance</h2>";

class Emp{ 

public $ename;
private $emp_no;
protected $emp_age;

public function putname($a){
    $this->emp_no=$a;
    echo "Employee No : ".$this->emp_no."<br>";
    $this->getname();
}
protected function getname(){
    echo "Welcome Employee <br>";
}
}
class Sal extends Emp{
public function putsalary(){
    parent::getname();
}
}
$sl= new Sal();
$sl->putsalary();
$sl->putname("EMP101");
$sl->ename="Rasu";
echo "Employee Name : ".$sl->ename;

echo "<hr>";
echo "<h2>2. Method Overriding + Polymorphism</h2>";
class Par{
public function prin(){
echo "From Parent Class<br>";
}
}
class Chil extends Par{
public function prin(){
echo "From Child Class<br>";
}

}

class Chil1 extends Par{

public function prin(){
echo "From Child2 Class<br>";
}

}

$ch=[new Par(), new Chil1(),new Chil()];

foreach ($ch as $vl){

$vl->prin();

}



echo "<hr>";
echo "<h2>3. Parent Method + Child Method</h2>";

class ParentClass{

public function prin(){
echo "From Parent Class<br>";
}

public function putname(){
echo "Parent Method<br>";
}

}

class ChildClass extends ParentClass{

public function prin(){
echo "From Child Class<br>";
}

public function printname(){
echo "Hello From Child<br>";
}

}

class ChildClass2 extends ParentClass{

public function prin(){
echo "From Child2 Class<br>";
}

}

$obj=[new ParentClass(), new ChildClass2(),new ChildClass()];

$obj[2]->printname();
$obj[2]->putname();

foreach ($obj as $v){

$v->prin();

}

echo "<hr>";
echo "<h2>4. Interface Example</h2>";

interface Abs{
public function getname();
}

interface Abs2{
public function get_name();
}
class Abs_child implements Abs, Abs2{
public function getname(){
echo "Hello Interface 1<br>";
}
public function get_name(){
echo "Hello Interface 2<br>";
}
}
$abs=new Abs_child();
$abs->getname();
$abs->get_name();

?>