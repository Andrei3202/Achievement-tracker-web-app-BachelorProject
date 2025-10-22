<?php
$conectare = mysql_connect("localhost", "root", "");
if(!$conectare){
echo "Eroare de conexiune la server MySql";
exit;
}
$db = mysql_select_db("Licenta1");
if(!$db){

$creare = "CREATE DATABASE Licenta1";
mysql_query($creare);
mysql_select_db("Licenta1");
}

$email = $_POST['email'];
$password = $_POST['password'];
$username = $_POST['username'];
$comanda = "SELECT * FROM Utilizatori WHERE email = '$email'";
$rez = mysql_query($comanda);
if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    if(mysql_num_rows($rez)==1){
	$Mesajnou = urlencode("email folosit");
	header("Location: crearecont.html?Mesajnou=" . $Mesajnou);
    exit();
}else{
$introducere = "INSERT INTO Utilizatori(email,nume,parola,tip) VALUES('$email','$username','$password', 'client')";
$rez = mysql_query($introducere);
if(!$rez){
    $Mesajnou = urlencode("Ceva nu e bine");
	header("Location: crearecont.html?Mesajnou=" . $Mesajnou);
    exit();
}else{
    $Mesajnou = urlencode("Cont creat cu succes");
	header("Location: logare.html?Mesajnou=" . $Mesajnou);
    exit();
}
}
} else {
    $Mesajnou = urlencode("Email-ul nu e valid");
	header("Location: crearecont.html?Mesajnou=" . $Mesajnou);
    exit();
}
?>
