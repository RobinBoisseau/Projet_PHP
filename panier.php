<?php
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
        
        // Vérifie si l'utilisateur est connecté
        if (isset($_SESSION['login']) && isset($_SESSION['pwd'])) {
            echo '<div><button type="button" onclick="window.location.href=\'logout.php\';">Déconnexion</button></div>';
        } else {
            echo '<div><button type="button" onclick="window.location.href=\'connexion.php\';">Connexion</button></div>';
        }
    
        echo '
            <div><h1>GameForUs</h1></div>
            <div><button type="button" onclick="window.location.href=\'panier.php\';">Panier</button></div>
        </div>
    </header>
    <body>
        <main>
        <body>
        <h2> Mon panier </h2>';

        
echo'  
    </body>



    </html>';

