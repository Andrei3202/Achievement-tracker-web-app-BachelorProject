-- phpMyAdmin SQL Dump
-- version 3.3.9
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Oct 22, 2025 at 06:22 PM
-- Server version: 5.1.54
-- PHP Version: 5.3.5

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `licenta1`
--

-- --------------------------------------------------------

--
-- Table structure for table `jocuri`
--

CREATE TABLE IF NOT EXISTS `jocuri` (
  `id_joc` int(11) NOT NULL AUTO_INCREMENT,
  `imagine` varchar(255) DEFAULT NULL,
  `nume` varchar(255) DEFAULT NULL,
  `descriere` varchar(2000) DEFAULT NULL,
  PRIMARY KEY (`id_joc`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=8 ;

--
-- Dumping data for table `jocuri`
--

INSERT INTO `jocuri` (`id_joc`, `imagine`, `nume`, `descriere`) VALUES
(5, 'pozejocuri/nierautomata.png', 'Nier Automata', 'NieR: Autoaaaaaaaata spune povestea androizilor 2B, 9S È™i A2 È™i a luptei lor pentru a recupera distopia condusÄƒ de maÈ™ini, invadatÄƒ de maÈ™ini puternice. Omenirea a fost alungatÄƒ de pe PÄƒmÃ¢nt de fiinÈ›e mecanice dintr-o altÄƒ lume. ÃŽntr-un ultim efort de a recupera planeta, rezistenÈ›a umanÄƒ trimite o forÈ›Äƒ de soldaÈ›i androizi pentru a-i distruge pe invadatori. Acum, un rÄƒzboi Ã®ntre maÈ™ini È™i androizi face ravagii... Un rÄƒzboi care ar putea dezvÄƒlui Ã®n curÃ¢nd un adevÄƒr de mult uitat despre lume.'),
(6, 'pozejocuri/GOWR.jpg', 'God of war Ragnarok', 'Intrati Ã®n taramul nordic\r\nDupa ce a trecut ani de zile de razbunare impotriva zeilor Olimpului, Kratos traieÈ™te acum ca om Ã®n taramul zeilor È™i monÈ™trilor nordici. ÃŽn aceasta lume dura È™i neiertatoare trebuie sa lupte pentru a supravieÈ›ui... si sa-si invete fiul sa faca acelasi lucru.\r\nPrindeti o a doua sansa\r\nKratos este din nou tata. Ca mentor si protector al lui Atreus, un fiu hotarat sa-i castige respectul, este forÈ›at sa faca fata si sa controleze furia care l-a definit mult timp, in timp ce se afla Ã®ntr-o lume foarte periculoasa alaturi de fiul sau.'),
(2, 'pozejocuri/nierreplicant.png', 'Nier Replicant', 'O minciunÄƒ de o mie de ani care ar trÄƒi pentru eternitate...NieR Replicant ver.1.22474487139... este o versiune actualizatÄƒ a NieR Replicant, lansatÄƒ anterior doar Ã®n Japonia.DescoperiÈ›i prequelul unic la capodopera apreciatÄƒ de critici NieR:Automata. Acum, cu un upgrade modern, experimenteazÄƒ imagini reÃ®nviate cu mÄƒiestrie, o poveste fascinantÄƒ È™i multe altele!Protagonistul este un tÃ¢nÄƒr amabil care trÄƒieÈ™te Ã®ntr-un sat Ã®ndepÄƒrtat. Pentru a-È™i salva sora Yonah, care s-a Ã®mbolnÄƒvit de Black Scrawl, porneÈ™te Ã®mpreunÄƒ cu Grimoire Weiss, un tom de vorbÄƒ ciudat, sÄƒ caute â€žVersurile pecetluiteâ€.ExperimenteazÄƒ povestea NieR Replicant pentru prima datÄƒ Ã®n vest prin ochii protagonistului ca frate.');

-- --------------------------------------------------------

--
-- Table structure for table `poze`
--

CREATE TABLE IF NOT EXISTS `poze` (
  `id_poza` int(11) NOT NULL AUTO_INCREMENT,
  `imagine` varchar(255) DEFAULT NULL,
  `tip_poza` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_poza`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=36 ;

--
-- Dumping data for table `poze`
--

INSERT INTO `poze` (`id_poza`, `imagine`, `tip_poza`) VALUES
(1, 'pozejocuri/default.png', 'Public'),
(2, 'pozejocuri/profilWitcher.png', 'Public'),
(3, 'pozejocuri/profilRE2.png', 'Public'),
(4, 'pozejocuri/profilLadyMaria.png', 'Public'),
(35, 'pozejocuri/EldenRing.jpg', 'Public');

-- --------------------------------------------------------

--
-- Table structure for table `realizari`
--

CREATE TABLE IF NOT EXISTS `realizari` (
  `id_realizare` int(11) NOT NULL AUTO_INCREMENT,
  `id_joc` int(11) DEFAULT NULL,
  `imagine` varchar(255) DEFAULT NULL,
  `nume` varchar(255) DEFAULT NULL,
  `descriere` varchar(1000) DEFAULT NULL,
  `ghid` varchar(2000) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_realizare`),
  KEY `id_joc` (`id_joc`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=40 ;

--
-- Dumping data for table `realizari`
--

INSERT INTO `realizari` (`id_realizare`, `id_joc`, `imagine`, `nume`, `descriere`, `ghid`, `link`) VALUES
(1, 2, 'pozejocuri/TheFinalVerse.png', 'The Final Verse', 'Felicitari! Multumesc pentru joc!', 'Deblocati toate celelalte achievment-uri.', 'fara'),
(2, 2, 'pozejocuri/TheBookofLegend.png', 'The Book of Legend', 'Grimoire Weiss s-a alaturat echipei tale', 'Accepta ajutorul lui Grimoire Weiss cand il intalnesti in varful Lost Shrine.', 'fara'),
(3, 2, 'pozejocuri/TheWildCompanion.png', 'The Wild Companion', 'Kaine s-a alaturat echipei', 'Du-te la Kaine la prima platforma din The Aerie dupa ce l-ai invins definitiv pe Hook.', 'fara'),
(4, 2, 'pozejocuri/TheMellowCompanion.png', 'The Mellow Companion', 'Emil s-a alaturat echipei.', 'Intalneste-l pe Emil dupa timeskip.', 'fara'),
(5, 5, 'pozejocuri/Final_Words.png', 'Final Words', 'Multumesc pentru joc', 'Deblocati toate celelalte achievment-uri.', 'fara'),
(6, 5, 'pozejocuri/TheCircleofDeath.png', 'The Circle of Death', 'Adunati-va corpul.', 'Dupa moarte in NieR Automata, toate jetoanele pe care 2B le-a echipat pe ea vor fi lasate pe cadavrul ei. Apoi se poate intoarce la locul mortii lui 2B si le poate colecta din cadavrul ei. Facand acest lucru pentru prima data, veti debloca acest achievment.', 'https://www.youtube.com/watch?v=2DZ-CY6bW_U'),
(7, 5, 'pozejocuri/CherishOurResources.png', 'Cherish Our Resources', 'Colecteaza 100 de cadavre', 'Pentru acest achievment trebuie ca setarea pentru network sa fie pe On.Pentu deblocare trebuie sa colectezi 100 de cadavre lasate de alti jucatori, un loc bun e la casa lui Emil sau in the Copied City unde a fost lupta cu Adam.', 'https://www.youtube.com/watch?v=ZpTk7X-D1H8'),
(8, 5, 'pozejocuri/FirstErrand.png', 'First Errand', 'Completeaza prima ta misiune', 'Obtinut destul de devreme, deoarece cererea comerciantului de arme si solicitarea comerciantului de provizii sunt necesare pentru a progresa povestea. Prin urmare, aceasta realizare nu poate fi achizitionata de la Strange Resistance Woman.', 'fara'),
(9, 5, 'pozejocuri/TheMercenary.png', 'The Mercenary', '80% din toate misiunile completate', 'Pentru deblocare trebuie sa fie completate 48 din cele 60 de misiuni.Misiunile care fac parte din DLC-ul 3C3C1D119440927 nu se pun pentru achievment', 'fara'),
(10, 5, 'pozejocuri/InformationMaster.png', 'Information Master', '80% din toate arhivele gasite.', 'Pentru deblocare trebuie gasite 45 din cele 56 de arhive majoritatea fiind gasite in chesturi pe care doar 9S le poate gasite restul sunt pe parcursul povesti.Acest achievment poate fi cumparat la finalul jocului.', 'https://www.youtube.com/watch?v=QL1MQwlk2eM'),
(11, 5, 'pozejocuri/DestructionisMyJob.png', 'Destruction is My Job', '80% din toate datele unitatii au fost deblocate.', 'Pentru deblocare trebuie sa te vorbesti/invingi 80% din caracterele prietenoase/inamici din joc.In totatl sunt 182 de caractere de inregistrat.Poate fi cumparat la finalul jocului.', 'https://www.youtube.com/watch?v=Mt-G7r4AcdQ'),
(20, 5, 'pozejocuri/8_Chip_Collector.webp', 'Chip Collector', '80% din toate cipurile plug-in colectate.', 'ColecteazÄƒ 44 din cele 55 de jetoane disponibile Ã®n joc. Realizarea poate fi cumpÄƒratÄƒ de la Femeia CiudatÄƒ a RezistenÈ›ei pentru 50.000 G dupÄƒ finalizarea etapelor A, B È™i C/D.', 'https://www.youtube.com/watch?v=AKzEK45NNwI'),
(22, 5, 'pozejocuri/Wait27t_Kill_Me.webp', 'Wait! Do not Kill Me!', '10 forme de viaÈ›Äƒ-maÈ™inÄƒ prietenoase distruse.', 'MaÈ™inile prietenoase sunt marcate prin barele lor de sÄƒnÄƒtate albastru-verzui, spre deosebire de bejul obiÈ™nuit. Satul lui Pascal È™i Fabrica AbandonatÄƒ din timpul celei de-a doua pÄƒrÈ›i a jocului, precum È™i vizita lui Pascal, sunt o sursÄƒ bunÄƒ a acestor unitÄƒÈ›i.', 'https://www.youtube.com/watch?v=oE-f9DQrEXI'),
(23, 5, 'pozejocuri/Transcendent_Being.webp', 'Transcendent Being', ' Toate finalurile au fost deblocate.', 'VedeÈ›i toate cele 26 de finaluri din joc. Acesta nu include finalul â—¬ adÄƒugat Ã®n DLC-ul 3C3C1D119440927. Poate fi cumpÄƒrat È™i de la Femeia Stranie din RezistenÈ›Äƒ dupÄƒ vizualizarea finalului C sau D.', 'https://www.youtube.com/watch?v=NnJtl1qZ5nw'),
(24, 5, 'pozejocuri/Lunar_Tear.webp', 'Lunar Tear', ' Locul amintirilor a fost vizitat.', 'CompleteazÄƒ Amintirile lui Emil. Realizarea poate fi cumpÄƒratÄƒ de la Femeia Stranie din RezistenÈ›Äƒ pentru 50.000 G dupÄƒ finalizarea acÈ›iunilor A, B È™i C/D.', 'https://www.youtube.com/watch?v=cccqm4o3vXU'),
(25, 5, 'pozejocuri/Naughty_Children.webp', 'Naughty Children', 'Emil a fost distrus', 'ÃŽnvinge-l pe Emil la reÈ™edinÈ›a sa subteranÄƒ. Aceasta este una dintre cele mai dificile lupte cu È™efii din joc, deoarece este la nivelul 99. FoloseÈ™te abilitÄƒÈ›ile de hacking ale lui 9S pentru o luptÄƒ mai uÈ™oarÄƒ.', 'https://www.youtube.com/watch?v=1q-bkLp9xgk'),
(26, 5, 'pozejocuri/11_Inorganic_Blade.webp', 'Inorganic Blade', 'Toate armele au fost modernizate la cel mai Ã®nalt nivel.', 'ModernizeazÄƒ toate cele 40 de arme la nivelul 4. Realizarea poate fi cumpÄƒratÄƒ de la Femeia CiudatÄƒ a RezistenÈ›ei pentru 100.000 G dupÄƒ finalizarea etapelor A, B È™i C/D. NumÄƒrul realizÄƒrii este 29. Determinarea lui Emil devine disponibilÄƒ odatÄƒ ce toate armele au fost modernizate.', 'https://www.youtube.com/watch?v=hXxtpPMNmfs'),
(27, 2, 'pozejocuri/12_Wordsmith_122.webp', 'Wordsmith', 'Ai adunat 50% din toate cuvintele.', 'OdatÄƒ ce Grimoire Weiss Ã®nsoÈ›eÈ™te jucÄƒtorul dupÄƒ ce pÄƒrÄƒseÈ™te Altarul Pierdut, Shades va avea o È™ansÄƒ stabilitÄƒ de a rosti cuvinte atunci cÃ¢nd este Ã®nvins.', 'https://www.youtube.com/watch?v=DDyFmyT6Qw8'),
(28, 2, 'pozejocuri/13_Weapons_Collector_122.webp', 'Weapons Collector', 'Ai gÄƒsit toate armele.', 'Se obÈ›ine prin gÄƒsirea tuturor armelor (non-DLC), care pot fi uÈ™or ratate din cauza evenimentelor care au loc Ã®n Aerie Ã®n a doua jumÄƒtate a jocului.', 'https://www.youtube.com/watch?v=zo_EzT-XpMc'),
(29, 2, 'pozejocuri/25_Legendary_Gardener_122.webp', 'Legendary Gardener', 'Ai cultivat cu succes floarea legendarÄƒ.', 'ObÈ›ine o SÄƒmÃ¢nÈ›Äƒ de Floare-LunÄƒ AlbÄƒ. Obiectul poate fi obÈ›inut doar din grÄƒdinÄƒ. AceastÄƒ realizare depinde Ã®n mare mÄƒsurÄƒ de noroc. JucÄƒtorul poate opta sÄƒ ajusteze ceasul sistemului pe platforma doritÄƒ, ceea ce accelereazÄƒ procesul cu multe sÄƒptÄƒmÃ¢ni Ã®n timp real.', 'https://www.youtube.com/watch?v=Ai-Xut0YPPQ'),
(30, 2, 'pozejocuri/32_All_Aboared_122.webp', 'All Aboared!', 'Ai cÄƒlÄƒrit un mistreÈ› timp de cel puÈ›in cinci minute.', ' CÄƒlÄƒria pe mistreÈ›i necesitÄƒ FildeÈ™ul de MistreÈ› din misiunea secundarÄƒ VÃ¢nÄƒtoarea de MistreÈ›i!. De asemenea, dacÄƒ stai pe mistreÈ› timp de cinci minute, vei obÈ›ine realizarea, dar fii atent cÄƒ Umbrele vor Ã®ncerca sÄƒ-l doboare pe Nier.', 'https://www.youtube.com/watch?v=K5HDgpdUsPY'),
(31, 2, 'pozejocuri/26_Fish_of_Legend_122.webp', 'Fish of Legend', ' Ai prins un rizodon.', 'Prinde un rizodon fie la feribotul DeÈ™ertului, fie la rÃ¢ul nisipos din nord-est, folosind sardine ca momealÄƒ. Sardinele pot fi prinse la malul mÄƒrii sau cumpÄƒrate de la pescÄƒresc pentru 250 de aur fiecare.', 'https://www.youtube.com/watch?v=oHKeMRlo5Y8'),
(32, 2, 'pozejocuri/09_Combo_Fanatic_122.webp', 'Combo Fanatic', ' Ai reuÈ™it un combo de 50 de lovituri.', 'UÈ™or de realizat Ã®n prolog, fie la dificultate NormalÄƒ, fie la DificilÄƒ. ÃŽn Normal, o combinaÈ›ie de 50 de lovituri poate fi executatÄƒ asupra valurilor de Umbre care atacÄƒ, sau, Ã®n DificilÄƒ, asupra primelor trei Umbre Ã®ntÃ¢lnite.', 'https://www.youtube.com/watch?v=e53SP_STiLc'),
(33, 6, 'pozejocuri/Spartan.webp', 'Spartan Ways', ' AmintiÈ›i-vÄƒ de Ã®nvÄƒÈ›Äƒturile spartane', 'Legat de poveste, nu trebuie ratat. O bunÄƒ parte din joc (dupÄƒ ce Kratos s-a Ã®ntors Ã®n Midgard È™i imediat dupÄƒ ce casa lui Sindri este atacatÄƒ), Kratos va Ã®nvÄƒÈ›a a treia È™i ultima sa Furie SpartanÄƒ. De Ã®ndatÄƒ ce o va face, Ã®n timpul acestei bÄƒtÄƒlii, È™i scenele intermediare se vor termina, acest trofeu va apÄƒrea.', 'fara'),
(34, 6, 'pozejocuri/Skill.webp', 'Knock off the Rust', 'AchiziÈ›ionaÈ›i o abilitate', 'ÃŽn timp ce traversezi PÄƒdurea SÄƒlbaticÄƒ de Jos, Ã®n drum spre templu, È›i se va cere sÄƒ deblochezi o abilitate cu XP-ul acumulat pÃ¢nÄƒ Ã®n acest moment. Pur È™i simplu selecteazÄƒ o abilitate care nu are contur È™i È›ine apÄƒsat butonul pÄƒtrat pentru a o debloca. AtÃ¢t de simplu.', 'fara'),
(35, 6, 'pozejocuri/Shield.webp', 'Phalanx', ' ObÈ›ineÈ›i toate scuturile', 'RomÃ¢nÄƒ There are 5 shields you need to collect in God of War Ragnarok if you want the Phalanx trophy. Some are story related, some you have to craft, and others youâ€™ll find in Legendary Chests.  ExistÄƒ 5 scuturi pe care trebuie sÄƒ le colecÈ›ionezi Ã®n God of War Ragnarok dacÄƒ vrei trofeul Phalanx. Unele sunt legate de poveste, altele trebuie sÄƒ le creezi, iar altele le vei gÄƒsi Ã®n Cufere Legendare.', 'https://www.youtube.com/watch?v=BK6ENhuUWeE'),
(36, 6, 'pozejocuri/Amulet.webp', 'How it is Going', 'ReparaÈ›i complet Amuleta lui Yggdrasil', 'DupÄƒ ce gÄƒseÈ™ti amuleta, ai doar 2 sloturi Ã®n care poÈ›i introduce ÃŽmbunÄƒtÄƒÈ›iri pentru AmuletÄƒ, celelalte 7 sunt rupte. Pentru a repara un slot de pe Amuleta lui Yggdrasil, trebuie sÄƒ gÄƒseÈ™ti ceea ce este cunoscut sub numele de â€žBijuteria lui Yggdrasilâ€. DupÄƒ ce gÄƒseÈ™ti una Ã®n cele nouÄƒ tÄƒrÃ¢muri È™i o jefuieÈ™ti, te poÈ›i Ã®ntoarce pur È™i simplu la oricare dintre fierarii jocului È™i poÈ›i folosi Bijuteria respectivÄƒ pentru a repara unul dintre sloturile rupte.', 'https://www.youtube.com/watch?v=b0at9rtfISo'),
(37, 6, 'pozejocuri/Flower.webp', 'The Florist', 'ColecteazÄƒ cÃ¢te o floare din fiecare dintre cele nouÄƒ tÄƒrÃ¢muri', 'Trofeul Floristului se referÄƒ de fapt la o misiune secundarÄƒ din God of War Ragnarok, È™i anume, favoarea Cele NouÄƒ TÄƒrÃ¢muri Ã®nflorite. ÃŽn aceastÄƒ misiune va trebui sÄƒ gÄƒseÈ™ti 9 flori din 9 tÄƒrÃ¢muri. Probabil cÄƒ nu vei da peste asta decÃ¢t dupÄƒ o perioadÄƒ destul de lungÄƒ Ã®n joc, probabil cÃ¢nd te Ã®ntorci È™i explorezi Nisipurile Interzise din Alfheim.', 'https://www.youtube.com/watch?v=QN4SevOczQI'),
(38, 6, 'pozejocuri/Bear.webp', 'A Grizzly Encounter', ' LuptÄƒ cu Ursul', 'Primul boss principal din God of War: Ragnarok nu este altul decÃ¢t un urs grizzly uriaÈ™. Acesta este un È™ef legat de poveste È™i nu trebuie ratat.', 'fara');

-- --------------------------------------------------------

--
-- Table structure for table `recenzie`
--

CREATE TABLE IF NOT EXISTS `recenzie` (
  `id_recenzie` int(11) NOT NULL AUTO_INCREMENT,
  `id_joc` int(11) DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL,
  `recenzie` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_recenzie`),
  KEY `id_joc` (`id_joc`),
  KEY `id_user` (`id_user`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=14 ;

--
-- Dumping data for table `recenzie`
--

INSERT INTO `recenzie` (`id_recenzie`, `id_joc`, `id_user`, `recenzie`) VALUES
(1, 5, 1, 5),
(2, 5, 2, 4),
(6, 2, 1, 4),
(7, 2, 2, 1),
(8, 5, 3, 5),
(9, 2, 3, 5),
(11, 6, 3, 3),
(12, 2, 5, 5),
(13, 5, 5, 1);

-- --------------------------------------------------------

--
-- Table structure for table `statistica`
--

CREATE TABLE IF NOT EXISTS `statistica` (
  `id_statistica` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) DEFAULT NULL,
  `id_realizare` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_statistica`),
  KEY `id_user` (`id_user`),
  KEY `id_realizare` (`id_realizare`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=47 ;

--
-- Dumping data for table `statistica`
--

INSERT INTO `statistica` (`id_statistica`, `id_user`, `id_realizare`) VALUES
(29, 5, 2),
(2, 1, 9),
(4, 1, 2),
(5, 2, 6),
(6, 2, 8),
(7, 2, 7),
(8, 2, 3),
(9, 2, 4),
(10, 1, 8),
(11, 1, 10),
(13, 1, 3),
(30, 5, 3),
(15, 1, 4),
(16, 1, 5),
(32, 6, 6),
(31, 6, 7),
(27, 3, 5),
(20, 3, 9),
(21, 3, 8),
(22, 3, 7),
(23, 3, 3),
(24, 3, 2),
(33, 6, 9),
(34, 5, 7),
(35, 5, 6),
(36, 6, 8),
(37, 6, 10),
(38, 6, 4),
(39, 4, 33),
(40, 5, 33),
(41, 5, 34),
(42, 6, 36),
(43, 6, 35),
(44, 7, 36),
(45, 5, 22),
(46, 5, 8);

-- --------------------------------------------------------

--
-- Table structure for table `utilizatori`
--

CREATE TABLE IF NOT EXISTS `utilizatori` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) DEFAULT NULL,
  `nume` varchar(255) DEFAULT NULL,
  `parola` varchar(255) DEFAULT NULL,
  `tip` varchar(255) DEFAULT NULL,
  `id_poza` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_user`),
  KEY `id_poza` (`id_poza`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=8 ;

--
-- Dumping data for table `utilizatori`
--

INSERT INTO `utilizatori` (`id_user`, `email`, `nume`, `parola`, `tip`, `id_poza`) VALUES
(1, 'Alex2', 'Alex', 'Alex2', 'client', 2),
(2, 'Mihai2', 'Mihai', 'Mihai2', 'client', 4),
(3, 'Admin', 'Ion', 'Admin', 'admin', 3),
(4, 'Ionel@gmail.com', 'Ionel', 'Ionel', 'client', NULL),
(5, 'Admin@gmail.com', 'Stefan', 'AdminStefan', 'admin', 2),
(6, 'Nelu@gmail.com', 'Nelu', 'Nelu', 'client', 4),
(7, 'Ion@gmail.com', 'Ionut', 'Ionel', 'client', 2);
