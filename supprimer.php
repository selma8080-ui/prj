<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coqueshop";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connexion échouée: " . $conn->connect_error); }

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM produits WHERE id_produits=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php")
        exit();
    } else {
        echo "Erreur: " . $conn->error;
    }
}
$conn->close();
?>
