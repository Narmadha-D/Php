<html>
    <head>
</head>
<body>
<script>
document.getElementById("formval").addEventListener("submit",function(e){
e.preventDefault();
let fname=document.getElementById("first_name").value;
let age=document.getElementById("age").value;
let city=document.getElementById("city").value;
let mob=document.getElementById("mobile_number").value;
fetch("json_insert_data.php",{
method:"POST",
headers:{
"Content-Type":"application/json"
},
body:JSON.stringify({
first_name:fname,
age:age,
city:city,
mobile_no:mob
})
})
.then(res=>res.text())
.then(data=>console.log(data));
});
</script>
</body>
</html>