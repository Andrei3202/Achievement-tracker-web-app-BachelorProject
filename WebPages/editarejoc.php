<?php
session_start();
$conectare = mysql_connect("localhost", "root", "");
mysql_select_db("Licenta1");
$idjoc=$_POST['id'];
$nume=$_POST['nume'];
$descriere=$_POST['descriere'];
$sql="update Jocuri set nume ='$nume', descriere ='$descriere' where id_joc='$idjoc'";
$rez=mysql_query($sql);
header("Location: listajocuriadmin.php");
exit();
?>