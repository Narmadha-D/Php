<?php
require("header.php");
require("index2.html");
echo "<br>";//Same as include but more strict.If the file is missing, PHP shows fatal error and stops the program.
require("header.php");
require_once("validations.php");
require_once("validations.php");//require_once is used to include another PHP file only one time.Important file + load only once
?>