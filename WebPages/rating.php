<?php
$conectare = mysql_connect("localhost", "root", "");
mysql_select_db("Licenta1");
	$rating = $_POST['rating'];
	$IdJoc = $_POST['IdJoc'];
	$IdUser = $_POST['IdUser'];
$select="select * from Recenzie where id_joc='$IdJoc' and id_user='$IdUser'";
$rez1=mysql_query($select);
if(($row = mysql_fetch_array($rez1))){
	$update="update Recenzie set recenzie='$rating' where id_joc='$IdJoc' and id_user='$IdUser'";
	$rez=mysql_query($update);
}else{
$insert="insert into Recenzie (id_joc,id_user,recenzie) values ('$IdJoc','$IdUser','$rating')";
$rez=mysql_query($insert);
}
?>