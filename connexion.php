<?php
$servername = "localhost";
$username = "root";
$passwordDB = "";
$dbname = "coqueshop";

$conn = new mysqli($servername, $username, $passwordDB, $dbname);
if ($conn->connect_error) die("Connexion échouée: " . $conn->connect_error);


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    if (empty($email) || empty($password)) {
        $message = "Veuillez remplir tous les champs.";
    } else {
        $sql = "SELECT * FROM utilisateur WHERE email='$email' AND mot_de_passe='$password'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            if ($row['role'] == 'admin') {
                header("Location: admin.php");
                exit();
            } else {
                header("Location: acceuil.php");
                exit();
            }
        } else {
            $message = "Email ou mot de passe incorrect.";
        }
    }
}
$conn->close();
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="connexion.css">
    <title>Connexion</title>
</head>
<body>
    <div class="login-box">
        <h4>Connexion</h4>
        <form method="post" action="">
            <input type="email" placeholder="Adresse email" name="email" required>
            <input type="password" placeholder="Mot de passe" name="password" required>
            <button type="submit" value="envoyer">Se connecter</button>
        </form>

        <?php
        if (!empty($message)) {
            echo "<p style='color:red;'>$message</p>";
        }
        ?>
    </div>
</body>
</html>
