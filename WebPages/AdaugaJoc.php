<?php
session_start();
$conectare = mysql_connect("localhost", "root", "");
$db = mysql_select_db("Licenta1");
$nume=$_POST['nume'];
$descriere=$_POST['descriere'];
$cale="pozejocuri/";
$file=basename($_FILES['poza']['name']);
$poza=$cale.$file;
move_uploaded_file($_FILES['poza']['tmp_name'],$poza);
$rez="insert into Jocuri (imagine,nume,descriere) values ('$poza','$nume','$descriere')";
$result=mysql_query($rez);
header("Location: listajocuriadmin.php");
exit();
?>