<?php

$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "coqueshop";

$conn = new mysqli($servername, $username, $password, $dbname);

if(isset($_POST['modifier'])){
    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $desc = $_POST['description'];
    $prix = $_POST['prix'];
    $image = $_POST['image'];

    $sql = "UPDATE produits SET nom='$nom', description='$desc', prix=$prix, image='$image' WHERE id_produits=$id";
    $conn->query($sql);
}


if ($conn->connect_error) {
    die("Connexion échouée: " . $conn->connect_error);
}

$sql = "SELECT id_produits, nom, prix, description, image FROM produits";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
    <title>Admin Panel</title>
</head>

<body>
    <header>
        <div class="navbar navbar-expand-lg">
            <h2 style="margin-left: 40px;">Admin Panel</h2>
            <div class="container-md" style="justify-content: flex-end;">
                <ul class="nav justify-content-end">
                    <li class="nav-item"><a class="nav-link" href="tableauBord.php" style="color: rgb(115, 102, 102)">Tableau de bord</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin.php" style="color: rgb(115, 102, 102);">Produits</a></li>
                    <li class="nav-item"><a class="nav-link" href="utilisateurs.php" style="color: rgb(115, 102, 102);">Utilisateurs</a></li>
                    <li class="nav-item"><a class="nav-link" href="commandes.php" style="color: rgb(115, 102, 102)">Commandes</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php" style="color: red">Déconnexion</a></li>
                </ul>
            </div>
        </div>
        <hr>

        <h2>Bienvenue Admin</h2>
        <p>Produits:</p>

        <table class="table table-striped table-hover table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        ?>
        <tr>
            <td><?= $row["id_produits"] ?></td>
            <td><?= $row["nom"] ?></td>
            <td><?= $row["prix"] ?> DH</td>
            <td><?= $row["description"] ?></td>
            <td><img src="<?= $row["image"] ?>" width="60"></td>
            <td>
                <form method="post" style="display:flex; gap:5px; align-items:center;">
                    <input type="hidden" name="id" value="<?= $row['id_produits'] ?>">
                    <input type="text" name="nom" value="<?= $row['nom'] ?>" class="form-control form-control-sm" style="width:100px;">
                    <input type="text" name="description" value="<?= $row['description'] ?>" class="form-control form-control-sm" style="width:120px;">
                    <input type="number" name="prix" value="<?= $row['prix'] ?>" class="form-control form-control-sm" style="width:80px;">
                    <input type="text" name="image" value="<?= $row['image'] ?>" class="form-control form-control-sm" style="width:150px;">
                    <button type="submit" name="modifier" class="btn btn-warning btn-sm">Modifier</button>
                </form>
                <a href="supprimer.php?id=<?= $row['id_produits'] ?>" class="btn btn-danger btn-sm mt-1">Supprimer</a>
            </td>
        </tr>
        <?php
    }
} else {
    echo "<tr><td colspan='6'>Aucun article trouvé</td></tr>";
}
?>
</tbody>

</html>

<?php $conn->close(); ?>
