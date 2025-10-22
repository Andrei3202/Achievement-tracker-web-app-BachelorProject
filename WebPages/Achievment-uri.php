<?php
session_start();

if (isset($_GET['item'])) {
    $_SESSION['item'] = $_GET['item'];
}

$item = isset($_SESSION['item']) ? $_SESSION['item'] : 'No item selected';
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
            background-color: #6495ed;
        }
        tr:nth-child(odd) {
            background-color: #7fffd4;
        }
        tr:hover {
            background-color: white;
        }
    </style>
    <script>
        function Realizat(valoare, actiune) {
            const formData = new FormData();
            formData.append('valoare', valoare);
            formData.append('actiune', actiune);

            fetch('', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => console.log(data))
            .catch(error => console.error('Eroare:', error));
        }
    </script>
    <script>
    function sortTable(){
        const table = document.getElementById("listaachievment");
        const rows = Array.from(table.tBodies[0].rows);
        rows.sort((a,b) =>{
            const checkedA = a.cells[6].querySelector("input[type='checkbox']").checked;
            const checkedB = b.cells[6].querySelector("input[type='checkbox']").checked;
            return checkedA - checkedB;
        });

        rows.forEach(row => table.tBodies[0].appendChild(row));
    }
    window.onload = function(){
        sortTable();
    };
    </script>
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
            <li><a href="loginclient.php">Home</a></li>
            <li><a href="listajocuri.php">Lista jocuri</a></li>
            <li><a href="leaderboard.php">Leaderboard</a></li>
        </ul>
        <ul class="left">
            <li><a href="Profile.php"><?php
                    echo $name;
                    ?></a></li>
                    <li>
           <a href="Profile.php">
           <img src="<?php echo $imgprofil; ?>" alt="Imagine" class="navbar-image" style="width: 35px; height: 35px;">
           </a>
         </li>

        </ul>
    </nav>
    <main>
    <?php
$conectare = mysql_connect("localhost", "root", "");
mysql_select_db("Licenta1");
//$rez="select * from CompletedAchievment2";
//$result=mysql_query($rez);
/*
if(mysql_num_rows($result)==0){
    echo "nu e bine";
}
else {
	echo "nu stiu ce are";
}
*/
/*
$creare_tabel = "CREATE TABLE CompletedAchievment3 (username char(40),numejoc varchar(255),numeachievment varchar(255))";
$rez = mysql_query($creare_tabel);
if(!$rez){
echo "Eroare la introducerea datelor"."<BR>";
}else{
echo "cont creat cu succes";
}
*/


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valoare = $_POST['valoare'];
    $actiune = $_POST['actiune'];

    if ($actiune == "true") {
        $sql = "INSERT INTO Statistica (id_user,id_realizare) VALUES ('$id','$valoare')";
    } else {
        $sql = "DELETE FROM Statistica WHERE id_realizare = '$valoare' and id_user='$id'";
    }
    $rau=mysql_query($sql);
    if ($rau) {
        echo "Operațiune reușită!";
    } else {
        echo "Eroare: ";
    }
    exit;
}


$sql = "SELECT * FROM Realizari WHERE id_joc = '$item'";
if (isset($_GET['search']) && trim($_GET['search']) !== '') {
        $search = trim($_GET['search']);
        $sql = "SELECT * FROM Realizari WHERE nume LIKE '%$search%' and id_joc = '$item'";
        }
$result = mysql_query($sql);
?>
<form method="GET" action="">
        <input type="text" class="formular" name="search" placeholder="Caută după nume" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
        <input type="submit" value="Caută">
    </form>
    <?php
echo "<table id='listaachievment' border=1>";
echo "<thead>";
echo "<tr><th>Imagine</th><th>Nume</th><th>Descriere</th><th>Scurt guide</th><th>Video</th><th>Rata completare</th><th>Completat?</th></tr>";
echo "</thead>";
echo "<tbody>";
while($row = mysql_fetch_array($result)){
            echo "<tr>";
            echo "<td><img src='" . $row['imagine'] . "' alt='" . $row['nume']."width='100' height='100'></td>";
            echo "<td style='font-size: 20px;'>" . $row['nume'] . "</td>";
            echo "<td style='font-size: 18px;'>" . $row['descriere'] . "</td>";
            echo "<td style='font-size: 18px;'>" . $row['ghid'] . "</td>";
            $rez1="select link from Realizari WHERE nume = '".$row['nume']."' and link ='fara' and id_joc = '$item'";
            $rez2=mysql_query($rez1);
            if(mysql_num_rows($rez2)==0){
            echo "<td><a href='". $row['link']."'>Tutorial</td>";
            }
            else {
                echo "<td>Nu e nevoie</td>";
            }
            $rez="select COUNT(DISTINCT Statistica.id_user) FROM Statistica inner join Realizari on Statistica.id_realizare=Realizari.id_realizare inner join Jocuri on Realizari.id_joc=Jocuri.id_joc where Realizari.id_joc='$item'";
            $rez2=mysql_query($rez);
            $row2 = mysql_fetch_array($rez2);
            $rez="select COUNT(DISTINCT id_user) FROM Statistica where id_realizare = '".$row['id_realizare']."'";
            $rez2=mysql_query($rez);
            $row3=mysql_fetch_array($rez2);
            if($row2[0]==0){
                $procent=0;
            }
            else{
                $procent=($row3[0]/$row2[0])*100;
            }
            echo "<td>".$procent."%</td>";

            $rez1="select id_realizare from Statistica WHERE id_realizare = '".$row['id_realizare']."' and id_user ='$id'";
            $rez2=mysql_query($rez1);
            $realizat=$row['id_realizare'];
            
            if(mysql_num_rows($rez2)==0){
            echo "<td><input type='checkbox' onchange='sortTable()' onclick='Realizat(\"" . $realizat . "\", this.checked ? \"true\" : \"false\")'></td>";
            }
            else {
                echo "<td><input type='checkbox' checked onchange='sortTable()' onclick='Realizat(\"" . $realizat . "\", this.checked ? \"true\" : \"false\")'></td>";
            }
            
            echo "</tr";
            echo "<br>";
        }
        echo "</tbody>";
echo "</table>";   
?>
</main>
</BODY>
</HTML>