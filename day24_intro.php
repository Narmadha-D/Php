<?php
echo("hello");
printf("welcome");
print("hai");
//variable.php
$var1=56;
echo($var1."<br>");

$fname="rahjan";
$lname='kumar';
$degree="mca";
//datatype
$age=45;
$price=67.54;
$bool=true;
$arr=array("kannan",45);//array printing panna use panradhu print_r
print_r($arr);
class per{
    public $col=68;
    public function printthis()
    {
        echo($col);
    }
}
$obj=new per();
$obj.printthis();
echo($fname."<br>");
echo($lname);
echo($degree."<br>");
printf("this is".$fname."hello");


?>
