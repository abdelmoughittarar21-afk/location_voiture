<?php
require_once 'includes/config.php';
$titrePage = "Contact";
include 'includes/header.php';
?>

<h2>Contactez-nous</h2>
<form action="" method="post" style="margin-top: 20px;">
    <label for="nom">Nom :</label><br>
    <input type="text" id="nom" name="nom" required style="margin-bottom: 10px;"><br>

    <label for="email">Email :</label><br>
    <input type="email" id="email" name="email" required style="margin-bottom: 10px;"><br>

    <label for="message">Message :</label><br>
    <textarea id="message" name="message" rows="5" required style="margin-bottom: 10px; width: 300px;"></textarea><br>

    <button type="submit">Envoyer le message</button>
</form>

<?php include 'includes/footer.php'; ?>