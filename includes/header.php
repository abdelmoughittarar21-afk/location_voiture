<?php 
// N3rfou smit l-page li m7loula daba bash nlownouha f l-menu
$pageCourante = basename($_SERVER['SCRIPT_NAME']); 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $titrePage ?? "Accueil" ?> — <?= NOM_SITE ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <h1><?= NOM_SITE ?></h1>
    <p><?= SLOGAN ?></p>
</header>
<nav>
    <?php foreach ($menu as $fichier => $libelle): ?>
        <a href="<?= $fichier ?>" class="<?= $fichier === $pageCourante ? 'actif' : '' ?>"><?= $libelle ?></a>
    <?php endforeach; ?>
</nav>
<main>