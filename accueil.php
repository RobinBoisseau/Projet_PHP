<?php
session_start();
echo '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="index.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page d\'accueil</title>
</head>
<header>
    <div id="conteneur">';
    if (isset($_SESSION['login']) && isset($_SESSION['pwd'])) {
        echo '<div><button type="button" onclick="window.location.href=\'logout.php\';">Déconnexion</button></div>';
        echo '<div><h1>GameForUs</h1></div>';
        echo '<div><button type="button" onclick="window.location.href=\'ajouter_jeu.php\';">Ajouter un jeu</button></div>';
        echo '<div><button type="button" onclick="window.location.href=\'accueil.php\';">Retour à l\'accueil</button></div>';
    } else {
        echo '<div><button type="button" onclick="window.location.href=\'connexion.php\';">Connexion</button></div>';
        echo '<div><h1>GameForUs</h1></div>';
        echo '<div><button type="button" onclick="window.location.href=\'panier.php\';">Panier</button></div>';
    }
    echo '
    </div>
</header>
<body>
    <main>
        <h2>Bibliothèque de jeux</h2>
        <div id="carteJeuContainer">';
        
$bd = "jcampistr001_bd";
$host = "lakartxela.iutbayonne.univ-pau.fr";
$user =  "jcampistr001_bd";
$pass =  "jcampistr001_bd";

try {
    $connexion = new PDO('mysql:host='.$host.';dbname='.$bd, $user, $pass);
    $resultats = $connexion->query("SELECT * FROM jcampistr001_bd.R3_01_php_JEUX");
    $resultats->setFetchMode(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

while($tuple=$resultats->fetch()){
    $nom = $tuple->nom;
    $image = $tuple->image;
    $prix = $tuple->prix;
    $id = $tuple->id;
    echo "<div id='carteJeu'>";
    echo "<h2>$nom</h2>";
    echo "<IMG SRC='$image' width='200' height='200'></IMG>";
    echo "<h3>$prix €</h3>";
    if (isset($_SESSION['login']) && isset($_SESSION['pwd'])) {
        echo "<button onclick='location.href=\"Suppression.php?id=$id\";' type='button'>Supprimer le jeu</button>";
    } else {
        echo "<button onclick='location.href=\"Details.php?id=$id\";' type='button'>Voir les détails du jeu</button>";
    }
    echo "</div>";
}

echo '
    </div>
    </main>   
</body>
</html>';
?>
