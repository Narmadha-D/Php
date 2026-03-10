<?php
// include "db.php";
// $sql="select * from images";
// $result=$myqli_query($conn,$sql);
// $display=[];
// while($row=mysqli_fetch_assoc($result)){
//     $display[]=$row;



// if(($file = fopen("mark.csv","r")) !== FALSE){
//     $row = fgetcsv($file);
//     var_dump($row);
// }
$sql="select *from";
$request=mysqli_query($conn,$sql);
$display=[];
while($row=mysqli_fetch_assoc($result)){
$display[]=$row;
}
if(file_exists("db_backup.csv")){
    if($file=fopen("db_backup.csv","w")!== false){

    }
}

//fputcsv();//fputcsv() is used to write an array of data into a CSV file.
//fgetcsv();//fgetcsv() is used to read CSV file line by line and convert it into an array
?>