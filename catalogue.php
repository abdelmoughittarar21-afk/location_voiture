<?php
// 1. Inclure config, données et fonctions
require_once 'includes/config.php';
require_once 'includes/donnees.php';
require_once 'includes/fonctions.php';

$titrePage = "Notre Catalogue";
include 'includes/header.php';

// 2. Afficher le nombre total de voitures
$nombreTotal = count($voitures);
?>

<h2>Notre Catalogue (<?= $nombreTotal ?> véhicules)</h2>

<?php
// Récupérer la liste des catégories triées
$listeCategories = categories($voitures);

// 3. Afficher les voitures groupées par catégorie
foreach ($listeCategories as $cat): 
?>
    <h3><?= $cat ?></h3>
    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
        <tr style="background-color: #f4f4f4;">
            <th>Véhicule</th>
            <th>Prix (par jour)</th>
            <th>Disponibilité</th>
        </tr>
        
        <?php 
        $voituresCat = voituresParCategorie($voitures, $cat);
        foreach ($voituresCat as $v): 
        ?>
            <tr>
                <td>
                    <?= $v['marque'] . ' ' . $v['modele'] ?>
                    <?php if ($v['nouveau']): // 4. Ajouter le badge "Nouveau" ?>
                        <span style="color: white; background: red; padding: 2px 5px; font-size: 12px; border-radius: 3px; margin-left: 10px;">Nouveau</span>
                    <?php endif; ?>
                </td>
                <td><?= formaterPrix($v['prix']) ?></td>
                <td><?= libelleStock($v['stock']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endforeach; ?>

<?php
// 5. Calculer et afficher en bas le prix moyen du catalogue
$sommePrix = 0;
foreach ($voitures as $v) {
    $sommePrix += $v['prix'];
}
$prixMoyen = $nombreTotal > 0 ? $sommePrix / $nombreTotal : 0;
?>

<p style="text-align: right; font-size: 1.2em;">
    <strong>Prix moyen de location : </strong> <?= formaterPrix($prixMoyen) ?>
</p>

<?php include 'includes/footer.php'; ?>