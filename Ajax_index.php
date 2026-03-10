<!DOCTYPE html>
<html>
<head>
<title>Student Search</title>
<style>
label{
width:150px;
display:inline-block;
padding:1%;
}
</style>
</head>
<body>
<label>Age</label>
<input type="text" id="age">
<button onclick="getData()">Submit</button>
<br><br>
<table border="2">
<thead>
<tr>
<th>Id</th>
<th>Name</th>
<th>Age</th>
<th>Course</th>
<th>Mark</th>
</tr>
</thead>
<tbody id="tbody">
</tbody>
</table>
<script>
function getData()
{
let age=document.getElementById("age").value;
fetch("ajax_getdata.php?age="+age)
.then(res=>res.text())
.then(data=>{
document.getElementById("tbody").innerHTML=data;
});
}
</script>
</body>
</html>