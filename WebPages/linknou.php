<?php
session_start();
$conectare = mysql_connect("localhost", "root", "");
$db = mysql_select_db("Licenta1");
$id = $_POST['IDrealizare'];
$link=$_POST['link'];
$sql="update Realizari set link ='$link' where id_realizare='$id'";
$update=mysql_query($sql);
header("Location: Achievment-uriadmin.php");
exit();
?>