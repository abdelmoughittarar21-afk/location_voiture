<?php
require_once 'includes/config.php';
require_once 'includes/donnees.php';
require_once 'includes/fonctions.php';

$titrePage = "Nouveautés";
include 'includes/header.php';
?>

<h2>Nos Nouvelles Voitures</h2>
<p>Découvrez nos véhicules récemment ajoutés à la flotte :</p>

<ul>
<?php 
// N'affichiw ghir les voitures li "nouveau" dyalhom = true
foreach ($voitures as $v):
    if ($v['nouveau'] === true): 
?>
    <li style="margin-bottom: 10px;">
        <strong><?= $v['marque'] ?> <?= $v['modele'] ?></strong> 
        <span style="color: white; background: red; padding: 2px 5px; font-size: 12px; border-radius: 3px; margin-left: 10px;">Nouveau</span><br>
        Catégorie : <?= $v['categorie'] ?> | Prix : <?= formaterPrix($v['prix']) ?> / jour
    </li>
<?php 
    endif;
endforeach; 
?>
</ul>

<?php include 'includes/footer.php'; ?>