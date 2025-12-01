<?php

$servername = "localhost";
$username = "root";
$passwordDB = "";
$dbname = "coqueshop";

$conn = new mysqli($servername, $username, $passwordDB, $dbname);


if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}


$sql = "SELECT * FROM produits";
$result = $conn->query($sql);
?>

<!DOCTYPE html> 
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="acceuil.css">
    <title>CoqueShop</title>
</head>
<body>

<header>
    <div class="navbar navbar-expand-lg" style="background-color: #222;">
        <h2>CoqueShop</h2>
        <div class="container-md" style="justify-content: flex-end;">
            <ul class="nav justify-content-end">
                <li class="nav-item">
                    <a class="nav-link" href="home.php" style="color: #fff;">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="panier.php" style="color: #fff;">
                        <i class="bi bi-cart"></i> Panier
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="About.php" style="color:#fff;">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="Pricing.php" style="color: #fff;">Tarifs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="Contact.php" style="color: red;">Contact</a>
                </li>
                <button class="btn btn-danger">Commencer!</button>
            </ul>
        </div>
    </div>

</header>
<br><br>

<div class="container">
    <div class="row">
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                ?>
                <div class="col-md-4 col-xs-12">
                    <img src="<?= $row['image'] ?>" height="315px" class="img-fluid" alt="<?= $row['nom'] ?>">
                    <p><strong><?= $row['nom'] ?></strong></p>
<p class="p1"><?= $row['description'] ?></p>
<p class="p2"><strong><?= $row['prix'] ?> dh</strong></p>

<form method="post" action="ajouter_panier.php">
    <input type="hidden" name="id_produits" value="<?= $row['id_produits'] ?>">
    <button type="submit" class="btn btn-primary btn-sm">
        <i class="bi bi-cart-plus"></i> Ajouter au panier
    </button>
</form>

                </div>
                <?php
            }
        } else {
            echo "<p>Produits indisponibles.</p>";
        }
        $conn->close();
        ?>
    </div>
</div>
<footer style="background-color: #222; color: #fff; padding: 20px 0; text-align: center; margin-top: 50px;">
    <div class="container">
        <p> 2025 CoqueShop. Tous droits réservés.</p>
        <p>
            <a href="About.php" style="color: #fff; text-decoration: none; margin: 0 10px;">À propos</a> |
            <a href="Contact.php" style="color: #fff; text-decoration: none; margin: 0 10px;">Contact</a> |
            <a href="Pricing.php" style="color: #fff; text-decoration: none; margin: 0 10px;">Tarifs</a>
        </p>
        <p>Suivez-nous : 
            <a href="#" style="color: #fff; margin: 0 5px;"><i class="bi bi-facebook"></i></a>
            <a href="#" style="color: #fff; margin: 0 5px;"><i class="bi bi-instagram"></i></a>
            <a href="#" style="color: #fff; margin: 0 5px;"><i class="bi bi-twitter"></i></a>
        </p>
    </div>
</footer>

</body>
</html>
