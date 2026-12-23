<?php
// 1. Définir le fuseau horaire
date_default_timezone_set('Africa/Casablanca');

// 2. Déclarer les constantes NOM_SITE et SLOGAN
define('NOM_SITE', 'AutoLocation');
define('SLOGAN', 'Louez votre voiture en toute simplicité');

// 3. Déclarer le tableau associatif $menu
$menu = [
    "index.php"     => "Accueil",
    "catalogue.php" => "Nos Voitures",
    "apropos.php"   => "À propos",
    "contact.php"   => "Contact",
    "nouveautes.php" => "Nouveautés"
];
?>