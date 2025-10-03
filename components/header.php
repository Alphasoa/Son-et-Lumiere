<?php
  $lien = basename($_SERVER['PHP_SELF']);
  

  if ($lien == "index.php") {
      $chemin = "./media/photoSite/";
      $banner = "./media/photo2022/";
      $liens = "./pages/";
      $index = "./";
      $script = './js/';
      $style = './css/';
  } elseif ($lien === "About-Us.php" || $lien === "Galerie.php" || $lien === "La-presse-en-parle.php" || $lien === "Partenaires.php") {
      $chemin = "../media/photoSite/";
      $banner = "../media/photo2022/";
      $liens = "../pages/";
      $index = '../';
      $script = '../js/';
      $style = '../css/';
  }
?>

<?php
$titre = "Titre par défaut";

$page = basename($_SERVER['PHP_SELF']);
$images = [];


switch ($page) {
    case "index.php":
        $titre = "Son et Lumière";
        $images = [
            $banner . 'enfants.jpg',
            $banner . 'fond.jpg',
            $banner . 'Aumale_2022.jpg',
            $banner . 'bonnets.jpg'
        ];
        break;
    case "Galerie.php":
        $titre = "La Galerie";
        $images = [
            $banner . 'bonnets.jpg',
            $banner . 'enfants.jpg',
            $banner . 'fond.jpg',
            $banner . 'Aumale_2022.jpg'
        ];
        break;
    case "About-Us.php":
        $titre = "À propos de nous";
        $images = [
            $banner . 'Aumale_2022.jpg',
            $banner . 'bonnets.jpg',
            $banner . 'fond.jpg',
            $banner . 'enfants.jpg'
        ];
        break;
    case "Partenaires.php":
        $titre = "Les Partenaires";
        $images = [
            $banner . 'enfants.jpg',
            $banner . 'Aumale_2022.jpg.jpg',
            $banner . 'bonnets.jpg',
            $banner . 'fond.jpg'
        ];
        break;
    case "La-presse-en-parle.php":
        $titre = "La Presse en Parle";
        $images = [
            $banner . 'fond.jpg',
            $banner . 'Aumale_2022.jpg',
            $banner . 'bonnets.jpg',
            $banner . 'enfants.jpg'
        ];
        break;
}
shuffle($images);
?>


<script>
  document.addEventListener("contextmenu", event => event.preventDefault());

  document.addEventListener("DOMContentLoaded", function() {
    const banner = document.querySelector(".banner");

    if (banner) {
        const images = <?php echo json_encode($images); ?>;
        
        let index = Math.floor(Math.random() * images.length);

        function changeBackground() {
            banner.classList.add("hidden");
            setTimeout(() => {
                banner.style.backgroundImage = `url('${images[index]}')`;
                index = (index + 1) % images.length;
                banner.classList.remove("hidden");
            }, 1000); 
        }

        setInterval(changeBackground, 4000);
    } else {
        console.error("L'élément avec la classe .banner n'existe pas !");
    }
  });
</script>





<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="pragma" content="no-cache">
    <title>Aumale sur Scène : Son et Lumière</title>
    <link rel="stylesheet" href="<?php echo $style; ?>style.css">
    <link rel="stylesheet" href="<?php echo $style; ?>timeline.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.1/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</head>
<header>
  <nav class="navbar" id="navbar">
    <div class="nav_left">
        <a target="_blank" rel="noopener noreferrer" href="https://www.facebook.com/groups/2219239878151747/?locale=fr_FR">
            <img src="<?php echo $chemin;?>logo-les-Ptits-heritiers-dAumale.png" class="heritier" alt="">
        </a>
        <a target="_blank" rel="noopener noreferrer" href="https://www.fffsh.eu/">
            <img src="<?php echo $chemin;?>logo_fffsh.png" class="fffsh" alt="">
        </a>
        <a target="_blank" rel="noopener noreferrer" href="https://college-saint-joseph.com/">
            <img src="<?php echo $chemin;?>logo_saint_josheph.png" class="college" alt="">
        </a>
        <a target="_blank" rel="noopener noreferrer" href="https://www.google.com/maps/place/Ecole+Jeanne+D'arc+(Aumale)/@49.7705091,1.7510469,17z">
            <img src="<?php echo $chemin;?>ecole.png" class="ecole" alt="">
        </a>
        <img src="<?php echo $chemin;?>qrcode.png" class="qrcode" alt="">
    </div>
    <div class="nav_center"><h4><strong><?php echo $titre;?></strong></h4></div>
    <button class="hamburger" id="hamburger-button">☰</button>
    <div class="nav_links" id="nav-links">
        <div class="nav_right">
            <a href="<?php echo $index;?>index.php"><h5>Accueil</h5></a>
            <a href="<?php echo $liens;?>Galerie.php"><h5>Galerie</h5></a>
            <a href="<?php echo $liens;?>La-presse-en-parle.php"><h5>La presse en parle</h5></a>
        </div>
    </div>
</nav>
<div class="banner">
    <div class="banner-text">Le seul son et lumière de France interprété par des enfants</div>
</div>
<script src="<?php echo $script; ?>script.js"></script> 
