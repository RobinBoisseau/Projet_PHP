<?php
session_start(); // Démarre la session
if (isset($_SESSION['login']) && isset($_SESSION['pwd'])) {

    $bd = "jcampistr001_bd";
    $host = "lakartxela.iutbayonne.univ-pau.fr";
    $user =  "jcampistr001_bd";
    $pass =  "jcampistr001_bd";
    
    try {
        $connexion = new PDO('mysql:host='.$host.';dbname='.$bd, $user, $pass);
        $connexion->exec("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");
        $idJeu = isset($_GET['id']) ? intval($_GET['id']) : 0;

        if ($idJeu > 0) {
            $requete = $connexion->prepare("DELETE FROM R3_01_php_JEUX WHERE id = :idJeu");
            $requete->execute([':idJeu' => $idJeu]);

            if ($requete->rowCount() > 0) {
                echo '<body onLoad="alert(\'Le jeu a été supprimé avec succès.\')">';
                echo '<meta http-equiv="refresh" content="0;URL=accueil.php">';
            } else {
                echo '<body onLoad="alert(\'Erreur : jeu non trouvé ou non supprimé.\')">';
                echo '<meta http-equiv="refresh" content="0;URL=accueil.php">';
            }
        } else {
            echo '<body onLoad="alert(\'ID du jeu invalide.\')">';
            echo '<meta http-equiv="refresh" content="0;URL=accueil.php">';
        }

    } catch (PDOException $e) {
        die("Erreur de connexion : " . $e->getMessage());
    }

} else {
    echo '<body onLoad="alert(\'Veuillez vous connecter pour effectuer cette opération\')">';
    echo '<meta http-equiv="refresh" content="0;URL=connexion.php">';
}
?>