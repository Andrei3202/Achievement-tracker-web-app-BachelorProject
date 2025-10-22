<?php
session_start();
$conectare = mysql_connect("localhost", "root", "");
$db = mysql_select_db("Licenta1");
$id = $_POST['IDjoc'];
$cale="pozejocuri/";
$file=basename($_FILES['poza']['name']);
$poza=$cale.$file;
move_uploaded_file($_FILES['poza']['tmp_name'],$poza);
$sql="update Jocuri set imagine ='$poza' where id_joc='$id'";
$update=mysql_query($sql);
header("Location: listajocuriadmin.php");
exit();
?>