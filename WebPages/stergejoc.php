<?php
session_start();
$conectare = mysql_connect("localhost", "root", "");
$db = mysql_select_db("Licenta1");
$id_joc=$_POST['id'];
$rez = "delete from Realizari where id_joc=$id_joc";
$rez1=mysql_query($rez);
$rez = "delete from Recenzie where id_joc=$id_joc";
$rez1=mysql_query($rez);
$rez="delete from Jocuri where id_joc=$id_joc";
$rez1=mysql_query($rez);
header("Location: listajocuriadmin.php");
exit();
?>