<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="index.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de connexions</title>

</head>
<header>
    <div id="conteneur">
        <div><h1>GameForUs</h1></div>
        <div><button type="button" onclick="window.location.href='accueil.php';">Accueil</button></div>
    </div>
   
</header>

<body>
    <form action="login.php" method="post">
        Votre login : <input type="text" name="login">
        <br>
        <br>
        Votre mot de passe : <input type="password" name="pwd">
        <br>
        <br>
        <input type="submit" value="Connexion">
    </form>
</body>




</html>