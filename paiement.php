<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement - CoqueShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #f8f9fa;">

<div class="container mt-5">
    <h2 class="text-center mb-4">Choisissez votre mode de paiement</h2>

    <form action="confirmation.php" method="POST" class="text-center">
        <div class="form-check mb-3">
            <input class="form-check-input" type="radio" name="paiement" id="carte" value="Carte Bancaire" required>
            <label class="form-check-label" for="carte">💳 Carte Bancaire</label>
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="radio" name="paiement" id="paypal" value="PayPal">
            <label class="form-check-label" for="paypal">🧾 PayPal / SPS</label>
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="radio" name="paiement" id="livraison" value="Paiement à la livraison">
            <label class="form-check-label" for="livraison">💵 Paiement à la livraison</label>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Valider le paiement</button>
    </form>
</div>

</body>
</html>
