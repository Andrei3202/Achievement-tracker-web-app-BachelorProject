<?php
session_start();
$conectare = mysql_connect("localhost", "root", "");
if(!$conectare){
echo "Eroare de conexiune la server MySql";
exit;
}
$db = mysql_select_db("Licenta1");
if(!$db){
echo "Eroare la selectarea bazei de date!";
}
$email=$_POST['email'];
$password=$_POST['password'];
$comanda = "SELECT * FROM Utilizatori WHERE email = '$email' and parola='$password'";
$comanda2 = "SELECT * FROM Utilizatori WHERE email = '$email' and tip = 'admin'";
$rez = mysql_query($comanda);
if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    if(mysql_num_rows($rez)==1){
	while ($x = mysql_fetch_array($rez)){
		$_SESSION['Username']=$x['nume'];
		$_SESSION['id']=$x['id_user'];
	}
	$rez = mysql_query($comanda2);
	if(mysql_num_rows($rez)==1){
		header("Location: loginadmin.php");
	}
	else{
header("Location: loginclient.php");
}
}else{
	$Mesajnou = urlencode("Date introduse incorect");
	header("Location: logare.html?Mesajnou=" . $Mesajnou);
    exit();
exit;
}
} else {
    $Mesajnou = urlencode("Email invalid");
	header("Location: logare.html?Mesajnou=" . $Mesajnou);
    exit();
}
?>