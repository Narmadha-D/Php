<?php
include("db1.php");

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="users_data.csv"');

$output = fopen("php://output", "w");

// Column headings
fputcsv($output, array("ID","Name","Email","Marks","Feedback"));

$result = mysqli_query($conn,"SELECT * FROM users");

while($row = mysqli_fetch_assoc($result)){
    fputcsv($output, $row);
}

fclose($output);
exit;
?>