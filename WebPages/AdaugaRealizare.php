<?php
session_start();
$conectare = mysql_connect("localhost", "root", "");
$db = mysql_select_db("Licenta1");
$nume=$_POST['nume'];
$descriere=$_POST['descriere'];
$idjoc=$_SESSION['Idjoc'];
$ghid=$_POST['ghid'];
$link=$_POST['link'];
$cale="pozejocuri/";
$file=basename($_FILES['poza']['name']);
$poza=$cale.$file;
move_uploaded_file($_FILES['poza']['tmp_name'],$poza);
$rez="insert into Realizari (id_joc,imagine,nume,descriere,ghid,link) values ($idjoc,'$poza','$nume','$descriere','$ghid','$link')";
$result=mysql_query($rez);
header("Location: Achievment-uriadmin.php");
exit();
?>