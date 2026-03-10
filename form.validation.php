<!DOCTYPE html>
<html>
<head>
<title>Simple Form</title>

<style>

body{
    font-family:Arial;
    background:#f2f2f2;
}

.container{
    width:400px;
    background:white;
    margin:60px auto;
    padding:20px;
    border-radius:8px;
    box-shadow:0 0 10px gray;
}

h2{
    text-align:center;
}

label{
    display:block;
    margin-top:10px;
}

input{
    width:100%;
    padding:8px;
    margin-top:5px;
}

button{
    width:100%;
    padding:10px;
    margin-top:15px;
    background:#007BFF;
    color:white;
    border:none;
    cursor:pointer;
}

button:hover{
    background:#0056b3;
}

</style>

</head>

<body>

<div class="container">
<form id="form_val" method="post" action="insertdata_.php">


<h2>Registration Form</h2>

<label>First Name</label>
<input type="text"  name="first_name" id="first_name" required>

<label>Second Name</label>
<input type="text" name="second_name" id="second_name" required>

<label>Email</label>
<input type="email" name="email" id="email" required>

<label>Password</label>
<input type="password" minlength="6" name="password" id="password" required>

<label>Mobile Number</label>
<input type="tel" pattern="[0-9]{10}" placeholder="10 digit number" name="mobile_no" required>

<button type="submit">Submit</button>

</form>

</div>

</body>
</html>