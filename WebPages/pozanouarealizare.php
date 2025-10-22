<?php
session_start();
$conectare = mysql_connect("localhost", "root", "");
$db = mysql_select_db("Licenta1");
$id = $_POST['IDrealizare'];
$cale="pozejocuri/";
$file=basename($_FILES['poza']['name']);
$poza=$cale.$file;
move_uploaded_file($_FILES['poza']['tmp_name'],$poza);
$sql="update Realizari set imagine ='$poza' where id_realizare='$id'";
$update=mysql_query($sql);
header("Location: Achievment-uriadmin.php");
exit();
?>