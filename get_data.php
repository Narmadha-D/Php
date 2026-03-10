
<table border="1">
    <thead>
        <tr>
            <th>Student Name</th>
            <th>Marks</th>
            <th>Grade</th>
        </tr>
    <?php
include('db.php');
$sql = "SELECT * FROM students";
$result=mysqli_query($conn,$sql);
//$result=$conn->query($sql);
//print_r($result);
// $row=mysqli_fetch_assoc($result);
// print_r($row);
// $row=mysqli_fetch_row($result);// 1st row only displayed
// print_r($row);
// $row=mysqli_fetch_array($result);
// print_r($row);
// $row=mysqli_fetch_all($result);//all row displayed
// print_r($row);
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['student_name']}</td>
            <td>{$row['marks']}</td>
            <td>{$row['grade']}</td>
          </tr>";
}
mysqli_close($conn);


?>
</thead>
</table>