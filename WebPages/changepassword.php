<?php
session_start();
$conectare = mysql_connect("localhost", "root", "");
$db = mysql_select_db("Licenta1");
$oldpassword=$_POST['textbox1'];
$newpassword=$_POST['textbox2'];
$username = $_SESSION['Username'];
$update="UPDATE Utilizatori set parola='$newpassword' where nume='$username' and parola='$oldpassword'";
$rez="SELECT * FROM Utilizatori where nume='$username' and parola='$oldpassword'";
$rez1=mysql_query($rez);
if(mysql_num_rows($rez1)==1){
	$rez = mysql_query($update);
	header("Location: loginclient.php");
}
?>