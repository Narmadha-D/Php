<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FormData File Upload</title>

<style>
label{
width:150px;
display:inline-block;
padding:1%;
}

#formval{
margin:auto;
}
</style>

</head>

<body>
<?php

session_start();

if(isset($_SESSION["id"])) {
    $eid = $_SESSION["id"];
    echo $eid;
} else {
    echo "Session id not set";
}

if(isset($_COOKIE["fid"])) {
    $cid = $_COOKIE["fid"];
    echo $cid;
} else {
    echo "Cookie not set";
}?>

<section>

<form id="formval" action="file_form_post.php">

<div>
<label>First Name</label>
<input type="text" name="first_name" id="first_name" required>
</div>

<div>
<label>Age</label>
<input type="text" name="age" id="age" required>
</div>

<div>
<label>City</label>
<input type="text" name="city" id="city" required>
</div>

<div>
<label>Mobile Number</label>
<input type="number" name="mobile_number" id="mobile_number" required>
</div>

<div>
<label>Add Profile Image</label>
<input type="file" name="pro_image" id="form_files" required>
</div>

<div>
<input type="submit" name="submit" id="submit">
</div>

</form>

</section>

<script>

document.getElementById("formval").addEventListener("submit",function(e){

e.preventDefault();

let eform=document.getElementById("formval");

let formdata=new FormData(eform);

fetch("file_form_post.php",{

method:"POST",
body:formdata

})

.then(res=>res.text())
.then(data=>console.log(data))

})

</script>

</body>
</html>