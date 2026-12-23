<?php
// 1. formaterPrix : t9ad l-prix bash yban b7al "320,00 DH"
function formaterPrix(float $prix): string {
    return number_format($prix, 2, ',', ' ') . " DH";
}

// 2. libelleStock : tgol lina wach kayna rwa2a, wla "Plus que X !" (ila kano <= 3), wla "En stock"
function libelleStock(int $stock): string {
    if ($stock === 0) {
        return "Rupture";
    } elseif ($stock <= 3) {
        return "Plus que $stock !";
    } else {
        return "En stock";
    }
}

// 3. voituresParCategorie : t3zel lina les voitures 3la 7sab la catégorie dyalhom
function voituresParCategorie(array $voitures, string $categorie): array {
    $resultat = [];
    foreach ($voitures as $v) {
        if ($v['categorie'] === $categorie) {
            $resultat[] = $v;
        }
    }
    return $resultat;
}

// 4. categories : t3tina liste dyal les catégories (bla ma yt3awdou) w mratbin
function categories(array $voitures): array {
    $liste = [];
    foreach ($voitures as $v) {
        if (!in_array($v['categorie'], $liste)) {
            $liste[] = $v['categorie'];
        }
    }
    sort($liste); // bash n-rtbouhom alphabétiquement
    return $liste;
}
?>