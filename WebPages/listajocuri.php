<?php
session_start();
$name = $_SESSION['Username'];
$id=$_SESSION['id'];
?>
<!DOCTYPE html>
<HEAD>
<TITLE>Main page</TITLE>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.1/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
     <style>
     .star{
         color: #ffd700;
         font-size: 1.5em;
     }
     .star.selected {
      color: #FFD700;
    }
        table {
            width: 100%;
            border-collapse: collapse;
            font-family: 'Open Sans', Sans-Serif Fonts;
            font-size:16px;
        }
        th, td {
            border-collapse: collapse;
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #b0e0e6;
        }
        tr:nth-child(even) {
            background-color: #e6ffe6;
        }
        tr:nth-child(odd) {
            background-color: #9fe2bf;
        }
        tr:hover {
            background-color: white;
        }
    </style>
    <script>
    $(document).ready(function() {
      $('.rating-button').on('click',function(){
          var Idjoc=$(this).data('joc-id');
          var userid=$(this).data('user-id');
          $('#User').val(userid);
          $('#jocid').val(Idjoc);
          $('#ratignValue').val(0);
          $('#starRating .star').each(function(){
              $(this).removeClass('fas selected').addClass('far');
          });
      });

      $('#starRating .star').on('click', function(){
        var rating = $(this).data('value');
        $('#ratingValue').val(rating);
        $('#starRating .star').each(function(){
          var starVal = $(this).data('value');
          if(starVal <= rating) {
            $(this).removeClass('far').addClass('fas selected');
          } else {
            $(this).removeClass('fas selected').addClass('far');
          }
        });
      });


      $('#ratingForm').on('submit', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        $.ajax({
          url: 'rating.php',
          type: 'POST',
          data: formData,
          success: function(response) {
            alert('Rating trimis cu succes!');
            $('#ratingModal').modal('hide');
          },
          error: function(xhr, status, error) {
            alert('A apărut o eroare. Încearcă din nou.');
          }
        });
      });
    });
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

/*
$creare_tabel = "CREATE TABLE  listaachievment (numejoc varchar(255),Imagine varchar(255), name varchar(255) PRIMARY KEY, descriere varchar(3000), Guide varchar(4000),link varchar(255))";
$rez1=mysql_query($creare_tabel);
$introducere = "INSERT INTO listaachievment VALUES('Nier Replicant','pozejocuri/TheFinalVerse.png','The Final Verse','Felicitari! Multumesc pentru joc!','Deblocati toate celelalte achievment-uri.', 'fara'),
('Nier Replicant','pozejocuri/TheBookofLegend.png','The Book of Legend','Grimoire Weiss s-a alaturat echipei tale','Accepta ajutorul lui Grimoire Weiss cand il intalnesti in varful Lost Shrine.', 'fara'),
('Nier Replicant','pozejocuri/TheWildCompanion.png','The Wild Companion','Kaine s-a alaturat echipei','Du-te la Kaine la prima platforma din The Aerie dupa ce l-ai invins definitiv pe Hook.', 'fara'),
('Nier Replicant','pozejocuri/TheMellowCompanion.png','The Mellow Companion','Emil s-a alaturat echipei.','Intalneste-l pe Emil dupa timeskip.', 'fara'),
('Nier Automata','pozejocuri/Final_Words.png','Final Words','Multumesc pentru joc','Deblocati toate celelalte achievment-uri.', 'fara'),
('Nier Automata','pozejocuri/TheCircleofDeath.png','The Circle of Death','Adunati-va corpul.','Dupa moarte in NieR Automata, toate jetoanele pe care 2B le-a echipat pe ea vor fi lasate pe cadavrul ei. Apoi se poate intoarce la locul mortii lui 2B si le poate colecta din cadavrul ei. Facand acest lucru pentru prima data, veti debloca acest achievment.', 'https://www.youtube.com/watch?v=2DZ-CY6bW_U'),
('Nier Automata','pozejocuri/CherishOurResources.png','Cherish Our Resources','Colecteaza 100 de cadavre','Pentru acest achievment trebuie ca setarea pentru network sa fie pe On.Pentu deblocare trebuie sa colectezi 100 de cadavre lasate de alti jucatori, un loc bun e la casa lui Emil sau in the Copied City unde a fost lupta cu Adam.', 'https://www.youtube.com/watch?v=ZpTk7X-D1H8'),
('Nier Automata','pozejocuri/FirstErrand.png','First Errand','Completeaza prima ta misiune','Obtinut destul de devreme, deoarece cererea comerciantului de arme si solicitarea comerciantului de provizii sunt necesare pentru a progresa povestea. Prin urmare, aceasta realizare nu poate fi achizitionata de la Strange Resistance Woman.', 'fara'),
('Nier Automata','pozejocuri/TheMercenary.png','The Mercenary','80% din toate misiunile completate','Pentru deblocare trebuie sa fie completate 48 din cele 60 de misiuni.Misiunile care fac parte din DLC-ul 3C3C1D119440927 nu se pun pentru achievment', 'fara'),
('Nier Automata','pozejocuri/InformationMaster.png','Information Master','80% din toate arhivele gasite.','Pentru deblocare trebuie gasite 45 din cele 56 de arhive majoritatea fiind gasite in chesturi pe care doar 9S le poate gasite restul sunt pe parcursul povesti.Acest achievment poate fi cumparat la finalul jocului.', 'https://www.youtube.com/watch?v=QL1MQwlk2eM'),
('Nier Automata','pozejocuri/DestructionisMyJob.png','Destruction is My Job','80% din toate datele unitatii au fost deblocate.','Pentru deblocare trebuie sa te vorbesti/invingi 80% din caracterele prietenoase/inamici din joc.In totatl sunt 182 de caractere de inregistrat.Poate fi cumparat la finalul jocului.', 'https://www.youtube.com/watch?v=Mt-G7r4AcdQ')";
$rez1=mysql_query($introducere);
*/
        ?>
        <?php
        $sql = "SELECT * FROM Jocuri";
        if (isset($_GET['search']) && trim($_GET['search']) !== '') {
        $search = trim($_GET['search']);
        $sql = "SELECT * FROM Jocuri WHERE nume LIKE '%$search%'";
        }
        $result = mysql_query($sql);
        ?>
        <form method="GET" action="">
        <input type="text" class="formular" name="search" placeholder="Caută după nume" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
        <input type="submit" value="Caută">
    </form>
  </div>
  <div id="ratingModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="labelr" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title" id="labelr">Trimite rating</h2>
          <button type="button" class="close" data-dismiss="modal" aria-label="Închide">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form id="ratingForm">
            <div class="form-group text-center">
              <h2>Ce rating oferi jocului?</h2>
              <div id="starRating">
                <i class="far fa-star star" data-value="1"></i>
                <i class="far fa-star star" data-value="2"></i>
                <i class="far fa-star star" data-value="3"></i>
                <i class="far fa-star star" data-value="4"></i>
                <i class="far fa-star star" data-value="5"></i>
              </div>
              <input type="hidden" name="rating" id="ratingValue" value="0">
              <input type="hidden" name="IdJoc" id="jocid" value"">
              <input type="hidden" name="IdUser" id="User" value"">
            </div>
            <button type="submit" class="btn btn-primary">Trimite</button>
          </form>
        </div>
      </div>
    </div>
  </div>
        <table>
        <tr><th>Nume</th><th>Imagine</th><th>Descriere</th><th>Rating</th></tr>
        <?php
        while($row = mysql_fetch_array($result)){
            echo "<tr>";
            echo "<td style='font-size: 20px;'><a href='Achievment-uri.php?item=". htmlspecialchars($row['id_joc']) . "'>" . $row['nume'] . "</td>";
            echo "<td><img src='" . $row['imagine'] . "' alt='" . $row['nume']. "width='200' height='200'></td>";
            echo "<td style='font-size: 18px;'>" . $row['descriere'] . "</td>";
            $rating="select AVG(recenzie) as rating from Recenzie where id_joc =" .$row['id_joc'];
            $res = mysql_query($rating);
            $res1 = mysql_fetch_array($res);
            echo "<td>";
            for($i = 1; $i <= 5; $i++){
            if($i<=$res1['rating']){
                echo'<i class="fas fa-star star"></i>';
            }else{
                echo '<i class="far fa-star star"></i>';
            }
            }
            ?>
             <div class="container mt-5 text-center">
             <button class="btn btn-primary rating-button" data-joc-id="<?php echo $row['id_joc']; ?>" data-user-id = "<?php echo $id; ?>" 
             data-toggle="modal" data-target="#ratingModal">
             Rating
             </button>
            <?php
            echo "</td>";
            echo "</tr>";
            echo "<br>";
        }
        echo "</table>";
        ?>
    </main>
</BODY>
</HTML>
