<?php
include "db.php";
$age=$_GET["age"];
$sql="SELECT * FROM student1 WHERE age='$age'";
$result=mysqli_query($conn,$sql);
while($row=mysqli_fetch_assoc($result))
{
echo "<tr>
<td>".$row["id"]."</td>
<td>".$row["name"]."</td>
<td>".$row["age"]."</td>
<td>".$row["course"]."</td>
<td>".$row["mark"]."</td>
</tr>";
}
?>