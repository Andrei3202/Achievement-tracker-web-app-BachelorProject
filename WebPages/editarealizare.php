<?php
session_start();
$conectare = mysql_connect("localhost", "root", "");
mysql_select_db("Licenta1");
$idrealizare=$_POST['id'];
$nume=$_POST['nume'];
$ghid=$_POST['ghid'];
$descriere=$_POST['descriere'];
$sql="update Realizari set nume ='$nume', descriere ='$descriere', ghid ='$ghid' where id_realizare='$idrealizare'";
$rez=mysql_query($sql);
header("Location: Achievment-uriadmin.php");
exit();
?>