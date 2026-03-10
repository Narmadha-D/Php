<!DOCTYPE html>
<html>
<head>
<title>Simple Header</title>

<style>

body{
    margin:0;
    font-family: Arial;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    background-color:#222;
    padding:15px 40px;
}

.logo{
    color:white;
    font-size:22px;
    font-weight:bold;
}

.menu a{
    color:white;
    text-decoration:none;
    margin-left:20px;
    font-size:16px;
}

.menu a:hover{
    color:yellow;
}

</style>

</head>

<body>

<header class="header">

<div class="logo">
Crush on Coding
</div>

<nav class="menu">
<a href="#">Home</a>
<a href="#">About</a>
<a href="#">Services</a>
<a href="#">Contact</a>
</nav>

</header>

</body>
</html>