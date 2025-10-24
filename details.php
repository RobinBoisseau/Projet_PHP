<?php
session_start();
    
if (isset($_SESSION['login']) && isset($_SESSION['pwd'])) {
echo '<div><button type="button" onclick="window.location.href=\'logout.php\';">Déconnexion</button></div>';
echo '<div><h1>GameForUs</h1></div>';
echo '<div><button type="button" onclick="window.location.href=\'ajouter_jeu.php\';">Ajouter un jeu</button></div>';
echo '<div><button type="button" onclick="window.location.href=\'accueil.php\';">Retour à l\'accueil</button></div>';
echo '
    </header>
    <body>
    <main>';
    echo '<body onLoad="alert(\'Veuillez vous déconnecter pour voir la description d\'un jeu\')">';
    echo '<meta http-equiv="refresh" content="0;URL=accueil.php">';
    echo '
    </main>
    </body>
    </html>';
} else {
    echo '<!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="index.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Détails Jeu</title>
    </head>
    <header>
        <div id="conteneur">';
    echo '<div><button type="button" onclick="window.location.href=\'connexion.php\';">Connexion</button></div>';
    echo '<div><h1>GameForUs</h1></div>';
    echo '<div><button type="button" onclick="window.location.href=\'panier.php\';">Panier</button></div>';
    echo '<div><button type="button" onclick="window.location.href=\'accueil.php\';">Retour à l\'accueil</button></div>';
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
        $connexion->exec("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");
        $idJeu = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
        if (isset($_POST['action']) && isset($_POST['idJeu'])) {
            $action = $_POST['action'];
            $idJeuAction = $_POST['idJeu'];
            if ($action == 'add') {
                $connexion->query("UPDATE R3_01_php_JEUX SET estDansPanier = 1 WHERE id = $idJeuAction");
            } elseif ($action == 'remove') {
                $connexion->query("UPDATE R3_01_php_JEUX SET estDansPanier = 0 WHERE id = $idJeuAction");
            }
    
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
            $description = $tuple->description;
            $plateforme = $tuple->plateforme;
            $genre = $tuple->genre;
            $tauxRagequit = $tuple->tauxRagequit;
            $qteStock = $tuple->qteStock;
            $type=$tuple->type;
            $prix = $tuple->prix;
            $id = $tuple->id;
            $estDansPanier = $tuple->estDansPanier;
            echo "<h2>$nom</h2>";
            echo "<IMG SRC='$image' width='200' height='200'></IMG>";
            echo "<h4>$description</h4>";
            echo "<h3>Genre : $genre</h3>";
            echo "<h3>Taux de ragequit : $tauxRagequit %</h3>";
    
            echo "<h3>$prix €</h3>";
            echo "<h3>Quantité en stock : $qteStock</h3>";
            echo "<h3>Type : $type</h3>";
            echo "<h3>Plateforme : $plateforme</h3>";
            
            echo '<form method="POST" action="">';
            echo '<input type="hidden" name="idJeu" value="'.$id.'">';
            if ($estDansPanier == 0 && $qteStock > 0) {
                echo "<button type='submit' name='action' value='add'>Ajouter au panier</button>";
            } else if ($estDansPanier == 0 && $qteStock <= 0){
                echo "<h3>Désolé, nous n'avons plus de stock !</h3>";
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
}
?>
