<?php
session_start();

if (isset($_SESSION['login']) && isset($_SESSION['pwd'])) {
    echo '
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="index.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un jeu</title>
</head>
<header>
    <div id="conteneur">
        <div><button type="button" onclick="window.location.href=\'logout.php\';">Déconnexion</button></div>
        <div><h1>GameForUs</h1></div>
        <div><button type="button" onclick="window.location.href=\'ajouter_jeu.php\';">Ajouter un jeu</button></div>
        <div><button type="button" onclick="window.location.href=\'accueil.php\';">Retour à l\'accueil</button></div>
    </div>
</header>

<body>
    <form action="ajout.php" method="post" enctype="multipart/form-data">
        <h1>Formulaire d\'ajout d\'un jeu :</h1><br><br>
        Id : <input type="number" name="idJeu" min="1" max="2048" size="20" required><br><br>
        Nom : <input type="text" name="nomJeu" size="20" maxlength="255" required><br><br>
        Prix : <input type="number" name="prixJeu" min="1" max="999999999" size="20" required><br><br>
        Image : <input type="file" name="imageJeu" accept="image/png, image/gif, image/jpeg"><br><br>
        Description : <textarea name="descriptionJeu" rows="4" cols="50" maxlength="750" required></textarea><br><br>
        Plateforme : <input type="text" name="plateformeJeu" size="20" maxlength="255" required><br><br>
        Genre : <input type="text" name="genreJeu" size="20" maxlength="255" required><br><br>
        Taux de ragequit : <input type="number" name="tauxRagequitJeu" min="0" max="100" size="20" required><br><br>
        Quantité en stock : <input type="number" name="qteStockJeu" min="1" max="999999999" size="20" required><br><br>
        Type : <input type="text" name="TypeJeu" size="20" maxlength="20" required><br><br>
        <input type="submit" value="Ajouter un jeu">
    </form>
</body>
</html>
';
} else {
    echo '<body onLoad="alert(\'Veuillez vous connecter pour effectuer cette opération\')">';
    echo '<meta http-equiv="refresh" content="0;URL=connexion.php">';
}
?>
