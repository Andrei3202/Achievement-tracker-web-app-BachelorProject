<?php
session_start();
$name = $_SESSION['Username'];
$id=$_SESSION['id'];
$conectare = mysql_connect("localhost", "root", "");
mysql_select_db("Licenta1");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if(isset($_POST['schimbaimg'])){
                $valoare =$_POST['valoare'];
                $sql="SELECT id_poza from Utilizatori where id_user='$id'";
                $pozaveche=mysql_query($sql);
                $rand=mysql_fetch_array($pozaveche);
                $vechi=$rand[0];
                $sql2="DELETE from Poze where id_poza='$vechi' and tip_poza='Privat'";
                $sterge=mysql_query($sql2);
                $sql3 = "update Utilizatori set id_poza='$valoare' where id_user='$id'";
                $result=mysql_query($sql3);
            }
            if(isset($_POST['delogare'])){
                session_unset();
                session_destroy();
                header("Location: logare.html");
                exit();
            }
}
?>
<!DOCTYPE html>
<HEAD>
<TITLE>Main page</TITLE>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
    .textplacinta {
      text-align: center;
      margin-bottom: 10px;
      font-size: 1.2rem;
      font-weight: bold;
    }
    .pie-chart {
        width: 200px;
        height: 200px;
        border-radius: 50%;
        margin: 0 auto;
        position: relative;
        background: #eee;
    }
    .segment-label {
      position: absolute;
      font-size: 12px;
      font-weight: bold;
      color: #000;
      background: rgba(255, 255, 255, 0.7);
      padding: 2px 4px;
      border-radius: 4px;
      z-index: 2;
      pointer-events: none;
    }
    .custom-navbar {
    all: unset;
    border: 1px solid black;
    display: flex;
    justify-content: center;
    margin-top: 50px;
    border-radius: 25px;
    overflow: hidden;
    background-color: #FFFACD;
}
        table {
            width: 100%;
            border-collapse: collapse;
            display: none;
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
            background-color: #990000;
        }
        tr:nth-child(odd) {
            background-color: #009900;
        }
        tr:hover {
            background-color: white;
        }
        .gallery-image {
        width: 160px;
        height: 160px;
        object-fit: cover;
        border-radius: 50%;
        }
        #vizualizare{
            width: 160px;
            height: 160px;
            object-fit: cover;
            border-radius: 50%;
        }
        #verificapoza{
            width: 160px;
            height: 160px;
            object-fit: cover;
            border-radius: 50%;
        }
    </style>
    <script>
    function arataimaginea(event){
        const [file] = event.target.files;
        if(file){
            const verificapoza = document.getElementById('verificapoza');
            verificapoza.src = URL.createObjectURL(file);
            verificapoza.style.display = 'block';
        }
    }
    let create=false;
    let formVisible = false;
    let form;
    let create1=false;
    let formVisible1=false;
    let formpoza;
        function createFormChangePassword() {
            if (!create){
            form = document.createElement("form");
            form.setAttribute("method", "post");
            form.setAttribute("action", "changepassword.php");

            var text1 = document.createElement("p");
            text1.textContent = "Parolă veche:";
            form.appendChild(text1);

            var textbox1 = document.createElement("input");
            textbox1.setAttribute("type", "text");
            textbox1.setAttribute("class", "formular");
            textbox1.setAttribute("name", "textbox1");
            form.appendChild(textbox1);

            var lineBreak1 = document.createElement("br");
            form.appendChild(lineBreak1);

            var text2 = document.createElement("p");
            text2.textContent = "Parolă nouă:";
            form.appendChild(text2);

            var textbox2 = document.createElement("input");
            textbox2.setAttribute("type", "text");
            textbox2.setAttribute("class", "formular");
            textbox2.setAttribute("name", "textbox2");
            form.appendChild(textbox2);

            var lineBreak2 = document.createElement("br");
            form.appendChild(lineBreak2);

            var submitButton = document.createElement("input");
            submitButton.setAttribute("type", "submit");
            submitButton.value = "Schimbă Parola";
            form.appendChild(submitButton);

            document.body.appendChild(form);
            create=true;
            }

            if (formVisible) {
                form.style.display = "none";
                formVisible = false;
            } else {
                form.style.display = "block";
                formVisible = true;
            }
        }
        function realizari() {
            var table = document.getElementById('Realizariobtinute');
            if (table.style.display === 'none' || table.style.display === '') {
                table.style.display = 'table';
            } else {
                table.style.display = 'none';
            }
        }
        function stats() {
            var table = document.getElementById('Statistica');
            const pieChart = document.getElementById("pieChart");
            if (table.style.display === 'none' || table.style.display === '') {
                document.getElementById("textplacinta").removeAttribute("hidden");
                document.getElementById("textplacinta").innerText="Totalul de realizari procentual in functie de joc:"
                table.style.display = 'table';
                pieChart.classList.remove("d-none");
            } else {
                document.getElementById("textplacinta").setAttribute("hidden", "");;
                table.style.display = 'none';
                pieChart.classList.add("d-none");
            }
            updatePieChart();
        }
        function poze() {
            var gallery = document.getElementById('Galerie');
            if (gallery.style.display === 'none' || gallery.style.display === '') {
                gallery.style.display = 'block';
            } else {
                gallery.style.display = 'none';
            }
        }
        function pozapersonalizata(){
            if(!create1){
            formpoza = document.createElement('form');
            formpoza.id = 'personalizata';
            formpoza.action = 'Pozaprofiladmin.php';
            formpoza.method = 'POST';
            formpoza.enctype = 'multipart/form-data';

            const text = document.createElement('label');
            text.htmlFor = 'photoUpload';
            text.textContent = 'Selectează o poză din fisierele tale:';

            const inserare = document.createElement('input');
            inserare.type = 'file';
            inserare.id = 'inserarepoza';
            inserare.name = 'poza';
            inserare.accept = 'image/*';
            inserare.onchange = "aratapoza";

            const lineBreak = document.createElement('br');
            const finalizare = document.createElement('input');
            finalizare.type = 'submit';
            finalizare.value = 'insereaza poza';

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

            formpoza.appendChild(text);
            formpoza.appendChild(inserare);
            formpoza.appendChild(lineBreak);
            formpoza.appendChild(imagine);
            formpoza.appendChild(finalizare);

            document.body.appendChild(formpoza);
            create1=true;

            }
            if (formVisible1) {
                formpoza.style.display = "none";
                formVisible1 = false;
            } else {
                formpoza.style.display = "block";
                formVisible1 = true;
            }
        }
        function updatePieChart() {
            const tableRows = document.querySelectorAll("#Statistica tbody tr");
            let total = 0;
            tableRows.forEach(row => {
                const cell = row.querySelector(".nrrealizari");
                if (cell) {
                    total += parseInt(cell.textContent, 10);
                }
            });
            const colors = ['#ff6384', '#36a2eb', '#ffcd56', '#4bc0c0', '#9966ff', '#ff9f40'];
            let gradientParts = [];
            let accumulatedPercentage = 0;
            const pieChart = document.getElementById("pieChart");
            const existingLabels = pieChart.querySelectorAll(".segment-label");
            existingLabels.forEach(label => label.remove());
            const containerSize = 200;
            const center = containerSize / 2;  
            const labelRadius = 75; 
            tableRows.forEach((row, i) => {
                const cell = row.querySelector(".nrrealizari");
                const cell2 = row.querySelector(".nrjoc");
                if (cell) {
                    const count = parseInt(cell.textContent, 10);
                    const count2 = parseInt(cell2.textContent, 10);
                    const percentage = (count / total) * 100;
                    const numar = ((count / total) * 100).toFixed(1);
                    const start = accumulatedPercentage;
                    const end = accumulatedPercentage + percentage;
                    const color = colors[i % colors.length];
                    gradientParts.push(`${color} ${start}% ${end}%`);
                    const midPercentage = start + percentage / 2;
                    const midAngle = (midPercentage / 100) * 360; 
                    const adjustedAngle = midAngle - 90;
                    const rad = adjustedAngle * Math.PI / 180;
                    const x = center + labelRadius * Math.cos(rad) - 10; 
                    const y = center + labelRadius * Math.sin(rad) - 10;
                    const label = document.createElement("span");
                    label.classList.add("segment-label");
                    label.style.left = `${x}px`;
                    label.style.top = `${y}px`;
                    label.textContent =count2 + ": " + numar+"%";
                    pieChart.appendChild(label);
                    accumulatedPercentage += percentage;
                }
            });
            const gradientString = `conic-gradient(${gradientParts.join(", ")})`;
            pieChart.style.background = gradientString;
        }
    function piechartjoc(button){
        document.getElementById("pieChart").innerHTML = "";
        const row = button.parentNode.parentNode;
        const continut= row.getElementsByTagName("td");
        const obtinute = parseInt(continut[2].textContent.trim());
        const totale = parseInt(continut[3].textContent.trim());
        const necompletate = totale-obtinute;
        const partecompletate = (obtinute / totale) * 360;
        const culoarecompletat = "red";
        const culoarenecompletat = "blue";
        document.getElementById("textplacinta").innerText="Procentul de realizari pentru " + continut[1].textContent.trim();
        const pieChart = document.getElementById("pieChart");
        pieChart.style.backgroundImage = `conic-gradient(${culoarecompletat} 0deg ${partecompletate}deg, ${culoarenecompletat} ${partecompletate}deg 360deg)`;
        const pct1 = ((obtinute / totale) * 100).toFixed(1);
        const pct2 = ((necompletate / totale) * 100).toFixed(1);
        const containerSize = 200;
        const center = containerSize / 2;  
        const labelRadius = 75;
        var midPercentage = 0 + pct1 / 2;
        var midAngle = (midPercentage / 100) * 360; 
        var adjustedAngle = midAngle - 90;
        var rad = adjustedAngle * Math.PI / 180;
        var x = center + labelRadius * Math.cos(rad) - 10; 
        var y = center + labelRadius * Math.sin(rad) - 10;
        const label = document.createElement("span");
        label.classList.add("segment-label");
        label.style.left = `${x}px`;
        label.style.top = `${y}px`;
        label.textContent =pct1 + "% completate"; 
        pieChart.appendChild(label);
        midPercentage = pct1 + pct2 / 2;
        midAngle = (midPercentage / 100) * 360; 
        adjustedAngle = midAngle - 90;
        rad = adjustedAngle * Math.PI / 180;
        x = center + labelRadius * Math.cos(rad) - 10; 
        y = center + labelRadius * Math.sin(rad) - 10;
        label2 = document.createElement("span");
        label2.classList.add("segment-label");
        label2.style.left = `${x}px`;
        label2.style.top = `${y}px`;
        label2.textContent =pct2 +"% necompletate";
        pieChart.appendChild(label2);
    }
    </script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        $(document).on('click', '.img-thumbnail', function () {
            var imgSrc = $(this).data('image');
            $('#modalImage').attr('src', imgSrc);
            var imgNume = $(this).data('nume');
            $('#valoareInput').val(imgNume);
        });
    </script>

</HEAD>
<BODY>
<?php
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
        <ul class="right list-unstyled d-flex mb-0">
           <li><a href="loginadmin.php">Home</a></li>
            <li><a href="listajocuriadmin.php">Lista jocuri</a></li>
            <li><a href="leaderboardadmin.php">Leaderboard</a></li>
        </ul>
    </nav>
     
    <main>
        <p>Nume: <?php echo $name ?><br>Poza de profil:<img src="<?php echo $imgprofil; ?>" alt="Imagine" style="width: 100px; height: 100px;"><br>
        Ce vrei sa vezi legat de profil?</p>
        <button class="button" type="button" onclick="createFormChangePassword()">Schimbă Parola</button>
        <br>
        <button class="button2" id="buttonrealizari" onclick="realizari()">Afișează realizările obținute</button>
        <br>
        <button class="button" id="buttonstatistica" onclick="stats()">Afișează statistica realizărilor obținute</button>
        <br>
        <button class="button2" id="buttonpoze" onclick="poze()">Afișează pozele de profil</button>
        <br>
        <button class="button2" id="buttoninserare" onclick="pozapersonalizata()">Alege o poză din PC-ul personal</button>
        <br>
        <form method="post">
        <input type="submit" name="delogare" value="Iesi din cont">
        </form>
        <div class="container mt-5">
        <p id="textplacinta" hidden>Hey</p>
        <div class="row">
        <div class="col-md-6 d-flex justify-content-center align-items-center">
        <div class="pie-chart d-none" id="pieChart"></div>
        </div>
        <div class="col-md-6">
        <table class="table table-striped" id=Statistica style=display: none;>
        <thead><tr><th>Id</th><th>Nume joc</th><th>Realizări completate</th><th>Realizări totale</th><th>Statistică joc</th></tr></thead>
        <tbody>
        <?php
        $conectare = mysql_connect("localhost", "root", "");
        mysql_select_db("Licenta1");
        $sql = "SELECT count(Statistica.id_realizare) as total,Jocuri.nume,Jocuri.id_joc FROM Statistica inner join Realizari on 
        Statistica.id_realizare=Realizari.id_realizare 
        inner join Jocuri on Realizari.id_joc=Jocuri.id_joc where Statistica.id_user=$id group by realizari.id_joc order by total DESC";
        $result = mysql_query($sql);
        $i=1;
        while($row = mysql_fetch_array($result)){
            echo "<tr>";
            echo "<td class = 'nrjoc'>". $i. "</td>";
            echo "<td>". $row[1]. "</td>";
            echo "<td class ='nrrealizari'>". $row[0]. "</td>";
            $sql="SELECT count(Realizari.id_realizare) as total FROM Realizari inner join Jocuri on Realizari.id_joc=Jocuri.id_joc where 
            Realizari.id_joc=". $row[2]. " group by Realizari.id_joc";
            $rez=mysql_query($sql);
            $realizaritotale = mysql_fetch_array($rez);
            echo "<td>". $realizaritotale[0]. "</td>";
            ?>
            <td><button class="button" id="butonstatistica" onclick="piechartjoc(this)">Afiseaza</button></td>
            <?php
            echo "</tr>";
            $i=$i+1;
            echo "<br>";
        }
        echo "</tbody>";
        echo "</table>";   
        ?>
        </div>
        </div>
        </div>
        <table id=Realizariobtinute style=display: none;>
        <tr><th>Imagine</th><th>Nume realizare</th><th>Nume joc</th></tr>
        <?php
        $sql = "SELECT Realizari.imagine,Realizari.nume,Jocuri.nume FROM Statistica inner join Realizari on Statistica.id_realizare=Realizari.id_realizare inner join Jocuri on Realizari.id_joc=Jocuri.id_joc where Statistica.id_user=$id";
        $result = mysql_query($sql);
        while($row = mysql_fetch_array($result)){
            echo "<tr>";
            echo "<td><img src='" . $row[0] . "' alt='" . $row[1]. "width='200' height='200'></td>";
            echo "<td>". $row[1]. "</td>";
            echo "<td>". $row[2]. "</td>";
            echo "</tr>";
            echo "<br>";
        }
echo "</table>";   
?> 
<div id="Galerie" style="display: none;" class="container mt-5">
        <h1 class="text-center mb-4">Imagini de profil</h1>
        <div class="row">
            <?php
            $sql="SELECT * from Poze where tip_poza='Public'";
            $result = mysql_query($sql);
            while($row = mysql_fetch_array($result)){
                echo '<div class="col-md-4 mb-3">';
                echo '<img src="' . $row[1] . '" class="gallery-image img-thumbnail" data-toggle="modal" data-target="#imageModal" data-image="' . $row[1] . '" data-nume="' . $row[0] . '">';
                echo '</div>';
            }
            ?>
            <form action="adaugapozagalerie.php" method="post" enctype="multipart/form-data">
            <label for="PozaGalerie">Adaugă o poză nouă:</label>
            <input type="file" name="PozaGalerie" id="PozaGalerie" accept="image/*" onchange="arataimaginea(event)">
            <img id="verificapoza" alt="Imaginea selectata">
            <br>
            <input type="submit" value="Adaugă poză">
            <script>
            function arataimaginea(event){
                const [file] = event.target.files;
                if(file){
                    const verificapoza = document.getElementById('verificapoza');
                    verificapoza.src = URL.createObjectURL(file);
                    verificapoza.style.display = 'block';
                }
             }
            </script>
            </form>
        </div>
    </div>
    <div class="modal fade" id="imageModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <img id="modalImage" class="img-fluid" style="border-radius: 50%;" src="" alt="Imagine">
                </div>
                <div class="modal-footer">
                <form method="POST">
                    <input type="hidden" name="valoare" id="valoareInput" value="">
                    <button class="btn btn-secondary" data-dismiss="modal">Închide</button>
                    <button type="submit" name="schimbaimg" class="btn btn-primary">Schimbă poza</button>
                </form>
                </div>
            </div>
        </div>
    </div>
</BODY>
</HTML>