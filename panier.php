<?php
session_start(); // Assurez-vous que la session est démarrée pour utiliser $_SESSION

$bd = "jcampistr001_bd";
$host = "lakartxela.iutbayonne.univ-pau.fr";
$user =  "jcampistr001_bd";
$pass =  "jcampistr001_bd";

try {
    $connexion = new PDO('mysql:host='.$host.';dbname='.$bd, $user, $pass);
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
    
    // --- GESTION DES ACTIONS D'AJOUT/SUPPRESSION EN DÉBUT DE FICHIER ---
    if (isset($_POST['action']) && isset($_POST['idJeu'])) {
        $action = $_POST['action'];
        $idJeuAction = intval($_POST['idJeu']); // S'assurer que c'est un entier
        
        if ($action == 'add') {
            $stmt = $connexion->prepare("UPDATE R3_01_php_JEUX SET estDansPanier = 1 WHERE id = :idJeu");
            $stmt->bindParam(':idJeu', $idJeuAction, PDO::PARAM_INT);
            $stmt->execute();
        } elseif ($action == 'remove') {
            $stmt = $connexion->prepare("UPDATE R3_01_php_JEUX SET estDansPanier = 0 WHERE id = :idJeu");
            $stmt->bindParam(':idJeu', $idJeuAction, PDO::PARAM_INT);
            $stmt->execute();
        }
        
        // Redirection après l'action pour éviter la soumission multiple du formulaire
        // CETTE LIGNE DOIT ÊTRE APPELÉE AVANT TOUT ÉCHO OU HTML
        header("Location: panier.php"); 
        exit(); // Toujours appeler exit() après une redirection
    }

} catch (PDOException $e) {
    die("Erreur de connexion ou de requête lors du traitement de l'action : " . $e->getMessage());
}

// --- LE RESTE DU CODE POUR L'AFFICHAGE COMMENCE ICI ---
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
    
    // Vérifie si l\'utilisateur est connecté
    if (isset($_SESSION['login']) && isset($_SESSION['pwd'])) {
        echo '<div><button type="button" onclick="window.location.href=\'logout.php\';">Déconnexion</button></div>';
    } else {
        echo '<div><button type="button" onclick="window.location.href=\'connexion.php\';">Connexion</button></div>';
    }

    echo '
        <div><h1>GameForUs</h1></div>
        <div><button type="button" onclick="window.location.href=\'paiement.php\';">Paiement</button></div>
        <div><button type="button" onclick="window.location.href=\'accueil.php\';">Continuer mes achats</button></div>
    </div>
</header>
<body>
    <main>
    <h2> Mon panier </h2>';

try {
    // --- SÉLECTIONNER TOUS LES JEUX DANS LE PANIER POUR L'AFFICHAGE ---
    $resultats = $connexion->query("SELECT * FROM R3_01_php_JEUX WHERE estDansPanier = 1");
    $resultats->setFetchMode(PDO::FETCH_OBJ);

    // On vérifie pour chaque jeu s\'il est dans le panier
    if ($resultats->rowCount() > 0) { // Vérifier s\'il y a des résultats
        while ($tuple = $resultats->fetch()) {
            $id = $tuple->id; // Ajout de l\'ID pour le bouton de suppression
            $nom = $tuple->nom;
            $image = $tuple->image;
            
            echo "<div class='item-panier'>"; // Conteneur pour chaque jeu
            echo "<h2>$nom</h2>";
            echo "<IMG SRC='$image' alt='$nom' width='200' height='200'></IMG>";
            // Bouton pour retirer le jeu du panier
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
    // Cette erreur concerne la sélection des jeux pour l'affichage
    echo "<p>Erreur lors de la récupération des articles du panier : " . $e->getMessage() . "</p>";
}

echo'  
    </main>
    </body>
    </html>';
?>