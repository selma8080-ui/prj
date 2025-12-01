<?php
session_start();
if (isset($_POST['paiement'])) {
    $mode = $_POST['paiement'];
} else {
    $mode = "non spécifié";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation - CoqueShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #f8f9fa;">
<div class="container mt-5 text-center">
    <h2>Merci pour votre commande 🛍️</h2>
    <p>Mode de paiement choisi : <strong><?= htmlspecialchars($mode) ?></strong></p>
    <p>Votre commande sera traitée dans les plus brefs délais.</p>
    <a href="acceuil.php" class="btn btn-dark mt-3">Retour à l'accueil</a>
</div>
</body>
</html>
