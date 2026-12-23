<?php
$taux = ['EUR' => 0.092, 'USD' => 0.10, 'GBP' => 0.079];

$montant_saisi = $_GET['montant'] ?? '';
$devise_choisie = $_GET['devise'] ?? '';
$message = '';
$erreur = '';

if (isset($_GET['montant']) && isset($_GET['devise'])) {
    $montant_valide = filter_var($_GET['montant'], FILTER_VALIDATE_FLOAT);

    if ($montant_valide === false || $montant_valide <= 0) {
        $erreur = "Erreur : Veuillez entrer un montant numérique strictement positif.";
    } elseif (!array_key_exists($_GET['devise'], $taux)) {
        $erreur = "Erreur : La devise sélectionnée n'est pas reconnue.";
    } else {
        $resultat = $montant_valide * $taux[$_GET['devise']];
        $message = number_format($montant_valide, 2, ',', ' ') . " DH = " . 
                   number_format($resultat, 2, ',', ' ') . " " . htmlspecialchars($_GET['devise']);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">m
<head>
    <meta charset="UTF-8">
    <title>Convertisseur de devises</title>
</head>
<body>

    <?php if (!empty($erreur)): ?>
        <p style="color: red;"><?= htmlspecialchars($erreur) ?></p>
    <?php elseif (!empty($message)): ?>
        <p style="color: green;"><strong><?= $message ?></strong></p>
    <?php endif; ?>

    <form action="convertisseur.php" method="GET">
        <label for="montant">Montant (en dirhams) :</label>
        <input type="text" name="montant" id="montant" value="<?= htmlspecialchars($montant_saisi) ?>">

        <label for="devise">Devise :</label>
        <select name="devise" id="devise">
            <option value="EUR" <?= $devise_choisie === 'EUR' ? 'selected' : '' ?>>EUR</option>
            <option value="USD" <?= $devise_choisie === 'USD' ? 'selected' : '' ?>>USD</option>
            <option value="GBP" <?= $devise_choisie === 'GBP' ? 'selected' : '' ?>>GBP</option>
        </select>

        <button type="submit">Convertir</button>
    </form>

</body>
</html>