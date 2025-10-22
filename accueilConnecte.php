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
            <div> <button type="button" onclick="window.location.href="logout.php";">Deconnexion</button> </div>
            <div><h1>GameForUs</h1></div>
            <div><button type="button" onclick="window.location.href="panier.php";">Panier</button></div>

        </div>
            
            
    
    </header>

    <body>
        <h2>Bibliothèque de jeux</h2>

    </body>






    </html>';
}
else{
    echo 'Erreur : Mot de Passe ou login non renseigné';
    echo '<br>';
    echo '<a href ="./connexion.php">Connexion</a>';
}

?>