<?php
session_start();
if (isset($_SESSION['login']) && isset($_SESSION['pwd'])) {
    echo'<!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="index.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Page d\'accueil</title>

    </head>
    <header>
        <div id = "conteneur">
            <!-- CORRECTION ICI : utilisation de guillemets simples pour les URLs -->
            <div><button type="button" onclick="window.location.href=\'login.php\';">Connexion</button></div>
            <div><h1>GameForUs</h1></div>
            <!-- CORRECTION ICI : utilisation de guillemets simples pour les URLs -->
            <div><button type="button" onclick="window.location.href=\'panier.php\';">Panier</button></div>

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
    $connexion = new PDO('mysql:host='.$host.';dbname = '.$bd, $user, $pass);
 
    $resultats = $connexion->query("SELECT * FROM jcampistr001_bd.R3_01_php_JEUX");
    $resultats->setFetchMode(PDO::FETCH_OBJ);
    } catch (PDOException $e) { // Il faut spécifier l'exception PDOException
        die("Erreur de connexion à la base de données : " . $e->getMessage());
    }
    while($tuple=$resultats->fetch()){
        $nom=$tuple->nom;
        $image=$tuple->image;
        $prix=$tuple->prix;
        $id=$tuple->id;
        print "<div id='carteJeu'>";
        print "<h2>$nom</h2>";
        print  "<IMG SRC='$image' width='200' height='200'></IMG>";
        print "<h3>$prix €</h3>";
        print "<button onclick='location.href=\"Details.php?id=$id\";' type='button'>Voir les détails du jeu</button>";
        print "</div>";
    }
    
echo'
    </div>
    </main>   
    </body>
    </html>';
}
else{
    echo 'Erreur : Mot de Passe ou login non renseigné';
    echo '<br>';
    echo '<a href ="./connexion.php">Connexion</a>';
}
?>