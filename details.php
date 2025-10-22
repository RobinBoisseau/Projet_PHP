<?php
session_start();
if (isset($_SESSION['login']) && isset($_SESSION['pwd'])) {
    echo'<!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="index.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Détails Jeu</title>

    </head>
    <header>
        <div id = "conteneur">
            <div> <button type="button" onclick="window.location.href="login.php";">Connexion</button> </div>
            <div><h1>GameForUs</h1></div>
            <div><button type="button" onclick="window.location.href="panier.php";">Panier</button></div>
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

    $idJeu = isset($_GET['id']) ? intval($_GET['id']) : 0;

    $resultats = $connexion->query("SELECT * FROM jcampistr001_bd.R3_01_php_JEUX JEUX WHERE JEUX.id = $idJeu");
    $resultats->setFetchMode(PDO::FETCH_OBJ);
    } catch (e) {
        die(e);
    }

    if($resultats){
        while($tuple=$resultats->fetch()){
            $nom=$tuple->nom;
            $image=$tuple->image;
            $prix=$tuple->prix;
            $id=$tuple->id;
            $estDansPanier=$tuple->estDansPanier;
            print "<h2>$nom</h2>";
            print  "<IMG SRC='$image' width='200' height='200'></IMG>";
            print "<h3>$prix €</h3>";
            if ($estDansPanier == 0) {
                echo "<button type='submit' name='action' value='add'>Ajouter au panier</button>";
            } else {
                echo "<button type='submit' name='action' value='remove'>Retirer du panier</button>";
            }
            echo "</form>";
    }
    
echo'
    </div>
    </main>   
    </body>
    </html>';
}
}
else{
    echo 'Erreur : Mot de Passe ou login non renseigné';
    echo '<br>';
    echo '<a href ="./connexion.php">Connexion</a>';
}
?>