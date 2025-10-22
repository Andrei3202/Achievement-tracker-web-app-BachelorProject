<?php
session_start();
$conectare = mysql_connect("localhost", "root", "");
mysql_select_db("Licenta1");
$cale="pozejocuri/";
$file=basename($_FILES['PozaGalerie']['name']);
$poza=$cale.$file;
move_uploaded_file($_FILES['poza']['tmp_name'],$poza);
$inserare="insert into Poze (imagine,tip_poza) values('".$poza."','Public')";
$rez=mysql_query($inserare);
header("Location: Profileadmin.php");
exit();
?>