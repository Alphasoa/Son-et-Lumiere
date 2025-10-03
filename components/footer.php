<?php

  $lien = basename($_SERVER['PHP_SELF']);
  
  // Définir les chemins en fonction de la page
  if ($lien == "index.php") {
      $chemin = "./media/photoSite/";
      $liens = "./pages/";
      $index = "./";
      $script = './js/';
      $style = './css/';
  } elseif ($lien == "About-us.php" || $lien == "Galerie.php" || $lien == "La-presse-en-parle.php" || $lien == "Partenaires.php") {
      $chemin = "../media/photoSite/";
      $liens = "../pages/";
      $index = '../';
      $script = '../js/';
      $style = '../css/';
  }
?>

<footer>
    <div class="links">
        <a href="<?php echo $liens;?>About-Us.php"><strong>À propos de nous</strong></a>
        <a href="<?php echo $liens;?>Partenaires.php"><strong>Les Partenaires</strong></a>
        <div class="reseaux">
            <a target="_blank" rel="noopener noreferrer" href="https://www.facebook.com/CollegeSaintJosephAumale/?locale=fr_FR">
                <img src="<?php echo $chemin;?>facebook.png" class="facebook" alt="">
            </a>
            <a target="_blank" rel="noopener noreferrer" href="https://www.instagram.com/collegesaintjosephaumale/">
                <img src="<?php echo $chemin;?>insta.png" class="insta" alt="">
            </a>
        </div>
        <div class="contact">
            <a><strong>Contact</strong></a>
            <ul>
                <li><a href="mailto:secretariat@stjoaumale.com">secretariat@stjoaumale.com</a></li>
                <li><a href="tel:+33235934042">02 35 93 40 42</a></li>
                <li><a target="_blank" rel="noopener noreferrer" href="https://www.google.com/maps/place/Coll%C3%A8ge+Saint-Joseph/@49.7686303,1.7488181,17z/data=!3m1!4b1!4m6!3m5!1s0x47e743d2bf8ebd69:0xb7aa726cd97cb1fa!8m2!3d49.7686269!4d1.751393!16s%2Fg%2F1vzv2_dk?entry=ttu&g_ep=EgoyMDI1MDQyMy4wIKXMDSoASAFQAw%3D%3D" >20 Rue Claude Damois, 76390 Aumale</a></li>
            </ul>
        </div>
      </div>
</footer>