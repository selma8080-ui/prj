<?php
session_start();

// Connexion à la base
$conn = new mysqli("localhost", "root", "", "coqueshop");

// Vérifie la connexion
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Initialisation du panier s'il n'existe pas encore
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

// Suppression d’un produit du panier
if (isset($_GET['supprimer'])) {
    $id = $_GET['supprimer'];
    unset($_SESSION['panier'][$id]);
}

// Si un produit est ajouté depuis une autre page
if (isset($_GET['ajouter'])) {
    $id = $_GET['ajouter'];
    $_SESSION['panier'][$id] = ($_SESSION['panier'][$id] ?? 0) + 1;
}

// Récupération des produits du panier depuis la base
$ids = array_keys($_SESSION['panier']);
$produits = [];

if (!empty($ids)) {
    $sql = "SELECT * FROM produits WHERE id_produits IN (" . implode(',', $ids) . ")";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
        $produits[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Panier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">🛒 Votre Panier</h2>

    <?php if (empty($produits)) { ?>
        <p>Votre panier est vide.</p>
    <?php } else { ?>
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Produit</th>
                    <th>Image</th>
                    <th>Prix</th>
                    <th>Quantité</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $total = 0;
                foreach ($produits as $p) {
                    $qte = $_SESSION['panier'][$p['id_produits']];
                    $sousTotal = $p['prix'] * $qte;
                    $total += $sousTotal;
                ?>
                    <tr>
                        <td><?= $p['nom'] ?></td>
                        <td><img src="<?= $p['image'] ?>" width="60"></td>
                        <td><?= $p['prix'] ?> dh</td>
                        <td><?= $qte ?></td>
                        <td><?= $sousTotal ?> dh</td>
                        <td><a href="panier.php?supprimer=<?= $p['id_produits'] ?>" class="btn btn-danger btn-sm">Supprimer</a></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <div class="text-end">
            <h4>Total : <strong><?= $total ?> dh</strong></h4>
            <a href="acceuil.php" class="btn btn-secondary">Continuer les achats</a>
        </div>
    <?php } ?>
    <div class="text-center mt-4">
    <a href="paiement.php" class="btn btn-success btn-lg">Commander</a>
</div>

</div>

</body>
</html>
