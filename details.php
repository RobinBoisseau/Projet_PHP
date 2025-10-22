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
        <div id="conteneur">
            <div> <button type="button" onclick="window.location.href=\'login.php\';">Connexion</button> </div>
            <div><h1>GameForUs</h1></div>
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
        $connexion = new PDO('mysql:host='.$host.';dbname='.$bd, $user, $pass);
        $idJeu = isset($_GET['id']) ? intval($_GET['id']) : 0;

        // Traitement de l'ajout ou de la suppression dans le panier
        if (isset($_POST['action']) && isset($_POST['idJeu'])) {
            $action = $_POST['action'];
            $idJeuAction = $_POST['idJeu'];
            if ($action == 'add') {
                $connexion->query("UPDATE R3_01_php_JEUX SET estDansPanier = 1 WHERE id = $idJeuAction");
            } elseif ($action == 'remove') {
                $connexion->query("UPDATE R3_01_php_JEUX SET estDansPanier = 0 WHERE id = $idJeuAction");
            }
            // Rafraîchir la page pour afficher l'état mis à jour
            echo("<meta http-equiv='refresh' content='1'>");
            exit();
        }

        $resultats = $connexion->query("SELECT * FROM R3_01_php_JEUX WHERE id = $idJeu");
        $resultats->setFetchMode(PDO::FETCH_OBJ);
    } catch (PDOException $e) {
        die("Erreur de connexion : " . $e->getMessage());
    }

    if ($resultats) {
        while ($tuple = $resultats->fetch()) {
            $nom = $tuple->nom;
            $image = $tuple->image;
            $prix = $tuple->prix;
            $id = $tuple->id;
            $estDansPanier = $tuple->estDansPanier;
            echo "<h2>$nom</h2>";
            echo "<IMG SRC='$image' width='200' height='200'></IMG>";
            echo "<h3>$prix €</h3>";
            
            // Formulaire d'ajout ou de suppression du panier
            echo '<form method="POST" action="">';
            echo '<input type="hidden" name="idJeu" value="'.$id.'">';
            if ($estDansPanier == 0) {
                echo "<button type='submit' name='action' value='add'>Ajouter au panier</button>";
            } else {
                echo "<button type='submit' name='action' value='remove'>Retirer du panier</button>";
            }
            echo '</form>';
        }
    }
    
    echo '
    </div>
    </main>   
    </body>
    </html>';
} else {
    echo 'Erreur : Mot de Passe ou login non renseigné';
    echo '<br>';
    echo '<a href ="./connexion.php">Connexion</a>';
}
?>
