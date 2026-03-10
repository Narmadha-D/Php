<?php
include("header.php");
include("index2.html");
echo "<br>";//include multiple times, the file will be loaded multiple times.
include("header.php");
include_once("validation.php");
include_once("validation.php");//include_once also includes a file, but only one time.
?>
<br>
<a href="form.validation.php">Click Here</a>