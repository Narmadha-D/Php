<?php
include("db1.php");

if(isset($_POST["submit"])){

    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $marks = $_POST["marks"];
    $feedback = $_POST["feedback"];

    $sql = "INSERT INTO users (name,email,password,marks,feedback)
            VALUES ('$name','$email','$password','$marks','$feedback')";

    mysqli_query($conn,$sql);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>User Registration</title>

<style>

body{
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg,#667eea,#764ba2);
    margin:0;
    padding:0;
}

.container{
    width: 80%;
    margin: 40px auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    color:#333;
}

input, textarea{
    width:100%;
    padding:10px;
    margin:8px 0;
    border-radius:6px;
    border:1px solid #ccc;
}

button{
    background:#667eea;
    color:white;
    padding:10px 20px;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

button:hover{
    background:#5563c1;
}

table{
    width:100%;
    border-collapse: collapse;
    margin-top:20px;
}

th{
    background:#667eea;
    color:white;
    padding:10px;
}

td{
    padding:8px;
    text-align:center;
}

tr:nth-child(even){
    background:#f2f2f2;
}

.download-btn{
    display:inline-block;
    margin-top:15px;
    background:#28a745;
    padding:10px 15px;
    color:white;
    text-decoration:none;
    border-radius:6px;
}

.download-btn:hover{
    background:#1e7e34;
}

</style>
</head>

<body>

<div class="container">

<h2>User Registration</h2>

<form method="post">
Name:
<input type="text" name="name" required>

Email:
<input type="email" name="email" required>

Password:
<input type="password" name="password" required>

Marks:
<input type="number" name="marks" required>

Feedback:
<textarea name="feedback"></textarea>

<br>
<button type="submit" name="submit">Submit</button>
</form>

<hr>

<h2>Stored Data</h2>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Marks</th>
<th>Feedback</th>
</tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM users ORDER BY id DESC");

while($row = mysqli_fetch_assoc($result)){
    echo "<tr>
            <td>".$row["id"]."</td>
            <td>".$row["name"]."</td>
            <td>".$row["email"]."</td>
            <td>".$row["marks"]."</td>
            <td>".$row["feedback"]."</td>
          </tr>";
}
?>

</table>

<br>
<a href="download.php" class="download-btn">Download Data (CSV)</a>

</div>

</body>
</html>