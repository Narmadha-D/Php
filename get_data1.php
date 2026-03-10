<?php
include("db1.php");

$age = $_GET["age"];

$sql = "SELECT * FROM students WHERE age='$age'";

$result = mysqli_query($conn, $sql);

$display = [];

while($row = mysqli_fetch_assoc($result)){
    $display[] = $row;
}

echo json_encode($display);

?>