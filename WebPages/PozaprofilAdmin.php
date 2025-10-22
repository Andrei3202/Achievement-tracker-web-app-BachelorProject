<?php
session_start();
$name = $_SESSION['Username'];
$id=$_SESSION['id'];
$conectare = mysql_connect("localhost", "root", "");
mysql_select_db("Licenta1");
$cale="pozejocuri/";
$file=basename($_FILES['poza']['name']);
$poza=$cale.$file;
move_uploaded_file($_FILES['poza']['tmp_name'],$poza);
$inserare="insert into Poze (imagine,tip_poza) values('".$poza."','Privat')";
$rez=mysql_query($inserare);
$sql="SELECT id_poza from Utilizatori where id_user='$id'";
$pozaveche=mysql_query($sql);
$rand=mysql_fetch_array($pozaveche);
$vechi=$rand[0];
$sql2="DELETE from Poze where id_poza='$vechi' and tip_poza='Privat'";
$sterge=mysql_query($sql2);
$rez1="SELECT * from Poze where imagine='".$poza."'";
$result = mysql_query($rez1);
$row=mysql_fetch_array($result);
$idpoza=$row[0];
$schimba="update Utilizatori set id_poza='$idpoza' where id_user='$id'";
$rez2=mysql_query($schimba);
header("Location: Profileadmin.php");
exit();
?>