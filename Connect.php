<?php
$a=$_POST["a"];
$b=$_POST["b"];
$c=$_POST["c"];
$d=$_POST["d"];
$e=$_POST["e"];
$f=$_POST["f"];
$g=$_POST["g"];
$con=mysql_connect("localhost","root","");
mysql_select_db("jk");
mysql_query("insert into register(a,b,c,d,e,f,g) values('$a','$b','$c','$d','$e','$f','$g')");
echo("Successfully Register");
include("register.php");
mysql_close($con);
?>