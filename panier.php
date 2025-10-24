<?php
session_start();

$bd = "jcampistr001_bd";
$host = "lakartxela.iutbayonne.univ-pau.fr";
$user =  "jcampistr001_bd";
$pass =  "jcampistr001_bd";

try {
    $connexion = new PDO('mysql:host='.$host.';dbname='.$bd, $user, $pass);
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
    
    if (isset($_POST['action']) && isset($_POST['idJeu'])) {
        $action = $_POST['action'];
        $idJeuAction = intval($_POST['idJeu']);
        
        if ($action == 'add') {
            $stmt = $connexion->prepare("UPDATE R3_01_php_JEUX SET estDansPanier = 1 WHERE id = :idJeu");
            $stmt->bindParam(':idJeu', $idJeuAction, PDO::PARAM_INT);
            $stmt->execute();
        } elseif ($action == 'remove') {
            $stmt = $connexion->prepare("UPDATE R3_01_php_JEUX SET estDansPanier = 0 WHERE id = :idJeu");
            $stmt->bindParam(':idJeu', $idJeuAction, PDO::PARAM_INT);
            $stmt->execute();
        }
        header("Location: panier.php"); 
        exit();
    }

} catch (PDOException $e) {
    die("Erreur de connexion ou de requête lors du traitement de l'action : " . $e->getMessage());
}

echo '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="index.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panier</title>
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
        echo '<div><button type="button" onclick="window.location.href=\'paiement.php\';">Paiement</button></div>';
        echo '<div><button type="button" onclick="window.location.href=\'accueil.php\';">Continuer mes achats</button></div>';
    }

    echo '        
    </div>
</header>
<body>
    <main>
    <h2> Mon panier </h2>';

try {
    $resultats = $connexion->query("SELECT * FROM R3_01_php_JEUX WHERE estDansPanier = 1");
    $resultats->setFetchMode(PDO::FETCH_OBJ);

    if ($resultats->rowCount() > 0) {
        while ($tuple = $resultats->fetch()) {
            $id = $tuple->id;
            $nom = $tuple->nom;
            $image = $tuple->image;
            
            echo "<div class='item-panier'>";
            echo "<h2>$nom</h2>";
            echo "<IMG SRC='$image' alt='$nom' width='200' height='200'></IMG>";
            echo "<form method='post' action='panier.php'>";
            echo "<input type='hidden' name='idJeu' value='$id'>";
            echo "<input type='hidden' name='action' value='remove'>";
            echo "<button type='submit'>Retirer du panier</button>";
            echo "</form>";
            echo "</div>";
        }
    } else {
        echo "<p>Votre panier est vide.</p>";
    }
} catch (PDOException $e) {
    echo "<p>Erreur lors de la récupération des articles du panier : " . $e->getMessage() . "</p>";
}

echo'  
    </main>
    </body>
    </html>';
?>