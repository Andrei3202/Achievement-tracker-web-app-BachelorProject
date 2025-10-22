<?php
session_start();

if (isset($_GET['Idjoc'])) {
    $_SESSION['Idjoc'] = $_GET['Idjoc'];
}

$idjoc = $_SESSION['Idjoc'];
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
        #vizualizare{
            width: 200px;
            height: 200px;
            object-fit: cover;
        }
        #Preview{
            width: 200px;
            height: 200px;
            object-fit: cover;
        }
    </style>
    <script>
    let schimb = false;
    let vizibil = false;
    let schimba;
    let crearelinknou = false;
    let linkafisare = false;
    let linknou;
    function schimbalink(button){
        if(!crearelinknou){
            linknou = document.createElement('form');
        linknou.id = 'linknou';
        linknou.action = 'linknou.php';
        linknou.method = 'POST';
        var textlink = document.createElement("p");
            textlink.textContent = "Linkul realizări(dacă nu e nevoie scrieți fara):";
            linknou.appendChild(textlink);
            
            var link = document.createElement("input");
            link.setAttribute("type", "text");
            link.setAttribute("class", "formular");
            link.setAttribute("name", "link");
            linknou.appendChild(link);

            const valoarebuton = button.value;
            const Realizareid = document.createElement('input');
            Realizareid.type = 'hidden';
            Realizareid.name = 'IDrealizare';
            Realizareid.value = valoarebuton;
            linknou.appendChild(Realizareid);

            var adauga = document.createElement("input");
            adauga.setAttribute("type", "submit");
            adauga.value = "Schimbă link-ul";
            linknou.appendChild(adauga);
            var afisare = document.getElementById("realizare");
            afisare.appendChild(linknou);
            crearelinknou=true;
        }
        if(linkafisare){
            linknou.style.display = "none";
            linkafisare = false;
        } else {
            linknou.style.display = "block";
            linkafisare = true;
        }
    }
    function schimbapoza(button){
        if(!schimb){
            schimba = document.createElement('form');
            schimba.id = 'pozanoua';
            schimba.action = 'pozanouarealizare.php';
            schimba.method = 'POST';
            schimba.enctype = 'multipart/form-data';
            var textpoza = document.createElement("label");
            textpoza.textContent = "Alege o poză nouă:";
            schimba.appendChild(textpoza);
            
            const valoarebuton = button.value;
            const Realizareid = document.createElement('input');
            Realizareid.type = 'hidden';
            Realizareid.name = 'IDrealizare';
            Realizareid.value = valoarebuton;
            schimba.appendChild(Realizareid);

            const insereaza = document.createElement('input');
            insereaza.type = 'file';
            insereaza.id = 'inserarepoza';
            insereaza.name = 'poza';
            insereaza.accept = 'image/*';
            schimba.appendChild(insereaza);
            
            var lineBreak = document.createElement("br");
            schimba.appendChild(lineBreak);
            
            const imaginenoua = document.createElement('img');
            imaginenoua.id = 'Preview';
            imaginenoua.alt = 'Poza selectata';
            insereaza.addEventListener('change',function(event){
                const [file] = event.target.files;
                if(file){
                    Preview.src = URL.createObjectURL(file);
                    Preview.style.display = 'block';
                }
            });
            schimba.appendChild(imaginenoua);

            var adaugapoza = document.createElement("input");
            adaugapoza.setAttribute("type", "submit");
            adaugapoza.value = "schimba poza";
            schimba.appendChild(adaugapoza);

            var afisare = document.getElementById("realizare");
            afisare.appendChild(schimba);
            schimb=true;
        }
        if(vizibil){
            schimba.style.display = "none";
            vizibil = false;
        } else {
            schimba.style.display = "block";
            vizibil = true;
        }
    }
    function editeaza(button) {
      var row = button.parentNode.parentNode;
      var continut= row.getElementsByTagName("td");
      var nume = continut[1].innerText.trim();
      var descriere = continut[2].innerText.trim();
      var ghid = continut[3].innerText.trim();
      var id = button.value;
      
      var formData = new FormData();
      formData.append("id", id);
      formData.append("nume", nume);
      formData.append("descriere", descriere);
      formData.append("ghid",ghid);
      
      fetch('editarealizare.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.text())
      .then(result => {
        alert('Totul e bine');
      })
      .catch(error => {
        alert('Nu e bine');
      });
    }
    let create=false;
    let formVisible = false;
    let adaugare;
    function realizarenoua(){
        if(!create){
            adaugare = document.createElement('form');
            adaugare.id = 'adaugarerealizare';
            adaugare.action = 'AdaugaRealizare.php';
            adaugare.method = 'POST';
            adaugare.enctype = 'multipart/form-data';
            
            var textnume = document.createElement("p");
            textnume.textContent = "Numele realizări:";
            adaugare.appendChild(textnume);
            
            var nume = document.createElement("input");
            nume.setAttribute("type", "text");
            nume.setAttribute("class", "formular");
            nume.setAttribute("name", "nume");
            adaugare.appendChild(nume);
            
            var lineBreak1 = document.createElement("br");
            adaugare.appendChild(lineBreak1);
            
            var textdescriere = document.createElement("p");
            textdescriere.textContent = "Descrierea realizări:";
            adaugare.appendChild(textdescriere);
            
            var descriere = document.createElement("input");
            descriere.setAttribute("type", "text");
            descriere.setAttribute("class", "formular");
            descriere.setAttribute("name", "descriere");
            adaugare.appendChild(descriere);
            
            var lineBreak2 = document.createElement("br");
            adaugare.appendChild(lineBreak2);

            var textghid = document.createElement("p");
            textghid.textContent = "Ghidul realizări:";
            adaugare.appendChild(textghid);
            
            var ghid = document.createElement("input");
            ghid.setAttribute("type", "text");
            ghid.setAttribute("class", "formular");
            ghid.setAttribute("name", "ghid");
            adaugare.appendChild(ghid);
            
            var lineBreak4 = document.createElement("br");
            adaugare.appendChild(lineBreak4);

            var textlink = document.createElement("p");
            textlink.textContent = "Linkul realizari(daca nu e nevoie scrieți fara):";
            adaugare.appendChild(textlink);
            
            var link = document.createElement("input");
            link.setAttribute("type", "text");
            link.setAttribute("class", "formular");
            link.setAttribute("name", "link");
            adaugare.appendChild(link);
            
            var lineBreak5 = document.createElement("br");
            adaugare.appendChild(lineBreak5);
            
            var textpoza = document.createElement("label");
            textpoza.textContent = "Poza realizari:";
            adaugare.appendChild(textpoza);
            
            const inserare = document.createElement('input');
            inserare.type = 'file';
            inserare.id = 'inserarepoza';
            inserare.name = 'poza';
            inserare.accept = 'image/*';
            adaugare.appendChild(inserare);
            
            var lineBreak3 = document.createElement("br");
            adaugare.appendChild(lineBreak3);

            const imagine = document.createElement('img');
            imagine.id = 'vizualizare';
            imagine.alt = 'Poza selectata';

            inserare.addEventListener('change',function(event){
                const [file] = event.target.files;
                if(file){
                    vizualizare.src = URL.createObjectURL(file);
                    vizualizare.style.display = 'block';
                }
            });

            adaugare.appendChild(imagine);
            
            var adauga = document.createElement("input");
            adauga.setAttribute("type", "submit");
            adauga.value = "adaugă realizare";
            adaugare.appendChild(adauga);
            
            var container = document.getElementById("realizare");
            container.appendChild(adaugare);
            create=true;
        }
        if (formVisible) {
            adaugare.style.display = "none";
            formVisible = false;
} else {
    adaugare.style.display = "block";
    formVisible = true;
}
}
        function trimiteActiune(valoare, actiune) {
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
        echo "Operatiune reutita!";
    } else {
        echo "Eroare: ";
    }
    exit;
}


$sql = "SELECT * FROM Realizari WHERE id_joc = '$idjoc'";
if (isset($_GET['search']) && trim($_GET['search']) !== '') {
        $search = trim($_GET['search']);
        $sql = "SELECT * FROM Realizari WHERE nume LIKE '%$search%' and id_joc = '$idjoc'";
        }
$result = mysql_query($sql);
?>
<form method="GET" action="">
        <input type="text" class="formular" name="search" placeholder="Caută după nume" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
        <input type="submit" value="Cauta">
    </form>
    <button class='button' id="nouarealizare" onclick="realizarenoua()">Adaugă realizare</button>
    <div id="realizare"></div>
    <br>
    <?php
echo "<table id='listaachievment' border=1>";
echo "<thead>";
echo "<tr><th>Imagine</th><th>Nume</th><th>Descriere</th><th>Scurt guide</th><th>Video</th><th>Rata completare</th><th>Completat?</th><th>Comenzi</th></tr>";
echo "</thead>";
echo "<tbody>";
while($row = mysql_fetch_array($result)){
    echo "<tr>";
    echo "<td><img src='" . $row['imagine'] . "' alt='" . $row['nume']."width='100' height='100'>";
    ?>
    <button  class='button2' value="<?php echo $row['id_realizare']; ?>" onclick="schimbapoza(this)">Schimbă</button>
    </td>
    <?php
            echo "<td style='font-size: 20px;' contenteditable=true>" . $row['nume'] . "</td>";
            echo "<td style='font-size: 18px;' contenteditable=true>" . $row['descriere'] . "</td>";
            echo "<td style='font-size: 18px;' contenteditable=true>" . $row['ghid'] . "</td>";
            $rez1="select link from Realizari WHERE nume = '".$row['nume']."' and link ='fara' and id_joc = '$idjoc'";
            $rez2=mysql_query($rez1);
            if(mysql_num_rows($rez2)==0){
            echo "<td><a href='". $row['link']."'>Tutorial</a>";
            ?>
            <button  class='button' value="<?php echo $row['id_realizare']; ?>" onclick="schimbalink(this)">Schimbă</button>
            </td>
            <?php
            }
            else {
                echo "<td>Nu e nevoie";
                ?>
            <button  class='button' value="<?php echo $row['id_realizare']; ?>" onclick="schimbalink(this)">Schimbă</button>
            </td>
            <?php
            }
            $rez="select COUNT(DISTINCT Statistica.id_user) FROM Statistica inner join Realizari on Statistica.id_realizare=Realizari.id_realizare inner join Jocuri on Realizari.id_joc=Jocuri.id_joc where Realizari.id_joc='$idjoc'";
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
            $valoare=$row['id_realizare'];
            
            if(mysql_num_rows($rez2)==0){
            echo "<td><input type='checkbox' onchange='sortTable()' onclick='trimiteActiune(\"" . $valoare . "\", this.checked ? \"true\" : \"false\")'></td>";
            }
            else {
                echo "<td><input type='checkbox' checked onchange='sortTable()' onclick='trimiteActiune(\"" . $valoare . "\", this.checked ? \"true\" : \"false\")'></td>";
            }
            ?>
            <td><form action="stergerealizare.php" method="post">
            <input type="hidden" name="id" value="<?php echo $row['id_realizare']; ?>">
            <input type="submit" value="Șterge realizare">
            </form>
            <br>
            <button  class='button2' value="<?php echo $row['id_realizare']; ?>" onclick="editeaza(this)">Salvează</button>
            </td>
            </tr>
            <?php
        }
        echo "</tbody>";
echo "</table>";   
?>
</main>
</BODY>
</HTML>