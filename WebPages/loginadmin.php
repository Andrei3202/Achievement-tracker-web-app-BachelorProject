<?php
session_start();
$name = $_SESSION['Username'];
$id=$_SESSION['id']
?>
<!DOCTYPE html>
<html lang="en">
<HEAD>
    <TITLE>Main page</TITLE>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</HEAD>
<BODY>
<?php
$conectare = mysql_connect("localhost", "root", "");
mysql_select_db("Licenta1");
$rez="SELECT Poze.imagine FROM Poze inner join Utilizatori on Poze.id_poza=Utilizatori.id_poza where Utilizatori.id_user=$id";
$result = mysql_query($rez);
if(($row = mysql_fetch_array($result))){
    $imgprofil=$row[0];
}
else{
    $imgprofil="pozejocuri/default.png";
}
?>
    <nav class="navbar custom-navbar">
        <ul class="right">
            <li><a href="loginadmin.php">Home</a></li>
            <li><a href="listajocuriadmin.php">Lista jocuri</a></li>
            <li><a href="leaderboardadmin.php">Leaderboard</a></li>
        </ul>
        <ul class="left">
            <li>
                <a href="Profileadmin.php">
                    <?php
                    echo $name;
                    ?>
                </a>
            </li>
            <li>
            <a href="Profileadmin.php">
            <img src="<?php echo $imgprofil; ?>" alt="Imagine" class="navbar-image" style="width: 35px; height: 35px;">
            </a>
         </div>
         </li>
        </ul>
    </nav>
    <main>
   <br>
        <p>Site-ul este făcut pentru a te ajuta la vânătoarea de realizări si posibil să îți ofere o experiență mai plăcută.Lucrurile pe care le poți face cu ajutorul nostru sunt:</p>
        <ul class="lista-personalizata">
        <li>Poți vizualiza lista de jocuri pe care le suportă site-ul și le recomandăm să le jucați, poate găsiți ceva nou de jucat</li>
        <li>Puteti da rating la jocuri ca sa ajutati alte persoane sa joace jocuri cat mai bine facute</li>
        <li>Fiecare realizare are un scurt ghid despre obținerea lui și dacă e nevoie și un tutorial pe youtube</li>
        <li>Puteți ține evidenta realizărilor completate de dumneavoastră pentru fiecare joc in parte</li>
        <li>Puteți vedea procentul de completare a unei realizări să vă faceți o idee despre dificultatea acesteia</li>
        <li>Avem și un leaderborad care ne prezintă utilizatori cu cele mai multe realizări pentru a vă motiva mai mult</li>
        <li>Puteți vedea o statistică pentru procentul de completare a jocurilor</li>
        <li>Puteți alege și o poză de profil ori dintr-o serie de imagini facute de noi sau puteți alege o poza personală</li>
        </ul>
        <br>
        <p>Sperăm să vă fie de ajutor!</p>
    </main>
</BODY>
</html>