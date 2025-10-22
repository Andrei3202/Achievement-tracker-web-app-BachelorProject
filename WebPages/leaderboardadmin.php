<?php
session_start();
$name = $_SESSION['Username'];
$id=$_SESSION['id']
?>
<!DOCTYPE html>
<HEAD>
<TITLE>Main page</TITLE>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
         <style>
        table {
            width: 100%;
            border-collapse: collapse;
            font-family: 'Open Sans', Sans-Serif Fonts;
            font-size:16px;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #b0e0e6;
        }
        tr:nth-child(even) {
            background-color: #ffcccc;
        }
        tr:nth-child(odd) {
            background-color: #cccc00;
        }
        tr:hover {
            background-color: white;
        }
    </style>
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
            <li><a href="Profileadmin.php"><?php
                    echo $name;
                    ?></a></li>
                    <li>
            <a href="Profileadmin.php">
            <img src="<?php echo $imgprofil; ?>" alt="Imagine" class="navbar-image" style="width: 35px; height: 35px;">
            </a>
         </li>
        </ul>
    </nav>
    <main>
     <?php
        $conectare = mysql_connect("localhost", "root", "");
        mysql_select_db("Licenta1");
        
        $sql = "SELECT Poze.Imagine, Utilizatori.nume,count(Statistica.id_realizare) as totalarealizari FROM Utilizatori inner join Poze on
        Utilizatori.id_poza=Poze.id_poza inner join Statistica on Statistica.id_user=Utilizatori.id_user group by Utilizatori.id_user 
        order by totalarealizari DESC LIMIT 100";
        $result = mysql_query($sql);
        echo "<table border=1>";
        echo "<tr><th>Utilizatori</th><th>Realizări completate</th></tr>";
        while($row = mysql_fetch_array($result)){
            ?>
            <tr>
            <td><img src="<?php echo $row[0]; ?>" alt="ImgProfil" style="width: 35px; height: 35px; border-radius: 50%;">
            <?php echo $row[1];?>
            </td>
            <td><?php echo $row[2]; ?></td>
            </tr>
            <br>
            <?php
        }
        echo "</table>";   
        ?>
    </main>
</BODY>
</HTML>