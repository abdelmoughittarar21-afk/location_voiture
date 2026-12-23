<?php
require_once 'includes/config.php';
require_once 'includes/donnees.php';
require_once 'includes/fonctions.php';

$titrePage = "Accueil";
include 'includes/header.php';
?>

<h2>Bienvenue chez <?= NOM_SITE ?></h2>
<p>Découvrez notre large gamme de voitures à louer au meilleur prix.</p>

<h3>Nos petits prix</h3>
<ul>
<?php
// 1. N3ezlou ghir tonobilat li f stock
$voituresEnStock = [];
foreach ($voitures as $v) {
    if ($v['stock'] > 0) {
        $voituresEnStock[] = $v;
    }
}

// 2. Nrtbouhom 3la 7sab l-prix (mn rkhiss l ghali)
usort($voituresEnStock, function($a, $b) {
    return $a['prix'] <=> $b['prix'];
});

// 3. N3zlou 3 lewlin (arkhass 3)
$top3 = array_slice($voituresEnStock, 0, 3);

// 4. N'affichiw hom
foreach ($top3 as $v):
?>
    <li>
        <?= $v['marque'] ?> <?= $v['modele'] ?> - 
        <strong style="color: green;"><?= formaterPrix($v['prix']) ?> / jour</strong>
    </li>
<?php endforeach; ?>
</ul>

<?php include 'includes/footer.php'; ?>