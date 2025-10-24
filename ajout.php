<?php
session_start();

if (isset($_SESSION['login']) && isset($_SESSION['pwd'])) {

    $bd = "jcampistr001_bd";
    $host = "lakartxela.iutbayonne.univ-pau.fr";
    $user = "jcampistr001_bd";
    $pass = "jcampistr001_bd";

    $idJeu = $_POST['idJeu'];
    $nomJeu = $_POST['nomJeu'];
    $prixJeu = $_POST['prixJeu'];
    $imageJeu = $_FILES['imageJeu']['name'];
    $descriptionJeu = $_POST['descriptionJeu'];
    $plateformeJeu = $_POST['plateformeJeu'];
    $genreJeu = $_POST['genreJeu'];
    $tauxRagequitJeu = $_POST['tauxRagequitJeu'];
    $qteStockJeu = $_POST['qteStockJeu'];
    $TypeJeu = $_POST['TypeJeu'];

    if ($_FILES['imageJeu']['error'] == 0) {
        $targetDir = 'ressources/imagesjeux/';

        $fileExtension = pathinfo($imageJeu, PATHINFO_EXTENSION);
        $newImageName = $targetDir . uniqid('jeu_', true) . '.' . $fileExtension;
        move_uploaded_file($_FILES["imageJeu"]["tmp_name"], $newImageName);
        $imageJeu = $newImageName;
    }

    try {

        $connexion = new PDO('mysql:host=' . $host . ';dbname=' . $bd, $user, $pass);
        $connexion->exec("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

        $sql = "INSERT INTO R3_01_php_JEUX (id, nom, prix, image, description, plateforme, genre, tauxRagequit, qteStock, type) 
                VALUES (:idJeu, :nomJeu, :prixJeu, :imageJeu, :descriptionJeu, :plateformeJeu, :genreJeu, :tauxRagequitJeu, :qteStockJeu, :TypeJeu)";

        $stmt = $connexion->prepare($sql);
        $stmt->bindParam(':idJeu', $idJeu);
        $stmt->bindParam(':nomJeu', $nomJeu);
        $stmt->bindParam(':prixJeu', $prixJeu);
        $stmt->bindParam(':imageJeu', $imageJeu);
        $stmt->bindParam(':descriptionJeu', $descriptionJeu);
        $stmt->bindParam(':plateformeJeu', $plateformeJeu);
        $stmt->bindParam(':genreJeu', $genreJeu);
        $stmt->bindParam(':tauxRagequitJeu', $tauxRagequitJeu);
        $stmt->bindParam(':qteStockJeu', $qteStockJeu);
        $stmt->bindParam(':TypeJeu', $TypeJeu);
        $stmt->execute();

        header("Location: accueil.php");
        exit();
    } catch (PDOException $e) {
        die("Erreur de connexion : " . $e->getMessage());
    }
} else {
    echo '<body onLoad="alert(\'Veuillez vous connecter pour effectuer cette opération\')">';
    echo '<meta http-equiv="refresh" content="0;URL=connexion.php">';
}
?>
