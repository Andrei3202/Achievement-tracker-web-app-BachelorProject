<?php
session_start();
$conectare = mysql_connect("localhost", "root", "");
$db = mysql_select_db("Licenta1");
$id_realizare=$_POST['id'];
$rez="delete from Statistica where id_realizare=$id_realizare";
$rez1=mysql_query($rez);
$rez="delete from Realizari where id_realizare=$id_realizare";
$rez1=mysql_query($rez);
header("Location: Achievment-uriadmin.php");
exit();
?>