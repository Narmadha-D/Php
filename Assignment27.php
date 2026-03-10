<?php
$file=fopen("student.txt","w");
fwrite($file,"Ajith - 90 Marks\n");
fwrite($file,"Ajith - 90 Marks\n");
fclose($file);
if(file_exists("student.txt")){
    echo "File Created Successfully <br>";
}
echo"<h3>Reading file:</h3>";
echo file_get_contents("student.txt");
echo "<br><br>File Size: ".filesize("student.txt")." bytes";
copy("student.txt","copy_student.txt");
echo "<br>File copied successfully";
rename("copy_student.txt","new_student.txt");
echo "<br>File renamed successfully";
unlink("new_student.txt");
echo "<br>File deleted successfully";
echo "<br><br>";
echo"<h3>Directories:</h3>";
mkdir("students");
echo "Directory Created";
$dir = opendir(".");
while(($file = readdir($dir)) !== false){
echo $file."<br>";
}
echo "<br>";
echo"<h3>List Directory Files:</h3>";
$files=scandir(".");
print_r($files);
echo "<br>";
echo"<h3>folder exists or not:</h3>";
if(is_dir("students")){
echo "Folder exists";
}
else{
echo "Folder not found";
}
echo "<br>";
echo"<h3>remove directorty:</h3>";
rmdir("students");
echo "directory deleted";
echo "<br>";
echo"<h3>folder exists or not:</h3>";
if(is_dir("students")){
echo "Folder exists";
}
else{
echo "Folder not found";
}
closedir($dir)

?>