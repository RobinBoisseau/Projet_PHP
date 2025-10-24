<?php
session_start(); // Assurez-vous que la session est démarrée pour utiliser $_SESSION

$bd = "jcampistr001_bd";
$host = "lakartxela.iutbayonne.univ-pau.fr";
$user =  "jcampistr001_bd";
$pass =  "jcampistr001_bd";

$totalPrice = 0; // Initialisation du prix total

try {
    $connexion = new PDO('mysql:host='.$host.';dbname='.$bd.';charset=utf8mb4', $user, $pass);
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 

    // --- TRAITEMENT DU FORMULAIRE DE PAIEMENT ---
    $payment_error = '';
    if (isset($_POST['submit_payment'])) {
        $card_number = str_replace(' ', '', $_POST['card_number']); // Supprime les espaces
        $expiry_date = $_POST['expiry_date'];
        $cvv = $_POST['cvv'];
        $card_holder = $_POST['card_holder'];

        // Contrainte : Les 2 derniers chiffres de la CB doivent correspondre aux 2 premiers
        if (strlen($card_number) >= 4) { // Assurez-vous qu'il y a au moins 4 chiffres
            $first_two = substr($card_number, 0, 2);
            $last_two = substr($card_number, -2);

            if ($first_two !== $last_two) {
                $payment_error = "Erreur de paiement : Les 2 derniers chiffres de la carte ne correspondent pas aux 2 premiers.";
            }
        } else {
             $payment_error = "Erreur de paiement : Numéro de carte insuffisant pour la vérification.";
        }

        if (empty($payment_error)) {
            // Ici, vous traiteriez le paiement réel (par exemple, avec une API de paiement).
            // Pour cet exemple, nous allons simplement simuler le succès.

            // 1. Récupérer les jeux du panier pour marquer comme "achetés" ou vider le panier
            $stmt_get_cart = $connexion->query("SELECT id FROM R3_01_php_JEUX WHERE estDansPanier = 1");
            while ($game = $stmt_get_cart->fetch(PDO::FETCH_OBJ)) {
                // Décrémenter la quantité d'un jeu.
                $stmt_update_game2 = $connexion->prepare("UPDATE R3_01_php_JEUX SET qteStock = (qteStock-1) WHERE id = :id");
                $stmt_update_game2->bindParam(':id', $game->id, PDO::PARAM_INT);
                $stmt_update_game2->execute();
                // Marquer le jeu comme n'étant plus dans le panier (ou mettre à jour un statut "acheté")
                $stmt_update_game = $connexion->prepare("UPDATE R3_01_php_JEUX SET estDansPanier = 0 WHERE id = :id");
                $stmt_update_game->bindParam(':id', $game->id, PDO::PARAM_INT);
                $stmt_update_game->execute();
            }

            // Rediriger vers une page de confirmation
            header("Location: confirmation_paiement.php");
            exit();
        }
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
    <title>Page de paiement</title>
    <style>
        /* Styles pour le corps de la page et le conteneur principal */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f4f4; /* Fond léger */
            color: #333;
        }

        #conteneur { /* De votre code, pour le header */
            background-color: #28a745; /* Vert pour le header */
            color: white;
            padding: 10px 20px;
            text-align: center;
        }

        #conteneur h1 {
            margin: 0;
            font-size: 2em;
        }

        main {
            max-width: 800px;
            margin: 30px auto;
            padding: 25px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #28a745;
            margin-bottom: 25px;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }

        h3 {
            color: #333;
            margin-top: 30px;
            margin-bottom: 15px;
        }

        /* Styles pour les articles du panier */
        .cart-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            padding: 10px;
            border: 1px solid #eee;
            border-radius: 5px;
            background-color: #fff;
        }
        .cart-item img {
            margin-right: 15px;
            border-radius: 4px;
            width: 80px; /* Taille plus petite pour la page de paiement */
            height: 80px;
            object-fit: cover; 
        }
        .cart-item-details {
            flex-grow: 1;
        }
        .cart-item-details h3 {
            margin: 0 0 5px 0;
            font-size: 1.1em;
            color: #333;
        }
        .cart-item-details p {
            margin: 0;
            font-size: 0.95em;
            color: #555;
        }

        /* Style pour le prix total */
        .total-price {
            font-size: 1.8em;
            font-weight: bold;
            text-align: right;
            margin-top: 25px;
            padding-top: 15px;
            border-top: 2px solid #28a745; /* Bordure verte pour le total */
            color: #28a745;
        }

        /* Styles pour le formulaire de paiement */
        .payment-form {
            margin-top: 30px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #fcfcfc;
        }
        .payment-form label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        .payment-form input[type="text"],
        .payment-form input[type="month"] {
            width: calc(100% - 24px); /* Ajusté pour le padding */
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1em;
        }
        .payment-form button {
            background-color: #28a745; /* Vert plus vif */
            color: white;
            padding: 14px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1.1em;
            width: 100%;
            transition: background-color 0.3s ease;
        }
        .payment-form button:hover {
            background-color: #218838; /* Vert plus foncé au survol */
        }
        .error-message {
            color: #dc3545; /* Rouge bootstrap */
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f8d7da; /* Fond rouge clair */
            border: 1px solid #f5c6cb;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
        }
        .empty-cart-message {
            text-align: center;
            font-size: 1.1em;
            margin-top: 30px;
            color: #555;
        }
        .empty-cart-message a {
            color: #28a745;
            text-decoration: none;
            font-weight: bold;
        }
        .empty-cart-message a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<header>
    <div id="conteneur">
        <div><h1>GameForUs</h1></div>
    </div>
</header>
<body>
    <main>
    <h2>Finaliser votre commande</h2>';

try {
    // --- SÉLECTIONNER TOUS LES JEUX DANS LE PANIER POUR L'AFFICHAGE ---
    $resultats = $connexion->query("SELECT id, nom, image, prix FROM R3_01_php_JEUX WHERE estDansPanier = 1");
    $resultats->setFetchMode(PDO::FETCH_OBJ);

    if ($resultats->rowCount() > 0) {
        echo '<h3>Articles inclus dans cette commande :</h3>';
        while ($tuple = $resultats->fetch()) {
            $nom = $tuple->nom;
            $image = $tuple->image;
            $prix = floatval($tuple->prix); // Convertir le prix en nombre flottant
            $totalPrice += $prix; // Ajouter au prix total

            echo "<div class='cart-item'>";
            echo "<IMG SRC='$image' alt='$nom' width='100' height='100'></IMG>";
            echo "<div class='cart-item-details'>";
            echo "<h3>" . htmlspecialchars($nom) . "</h3>";
            echo "<p>" . number_format($prix, 2, ',', ' ') . " €</p>";
            echo "</div>";
            echo "</div>";
        }
        echo "<div class='total-price'>Total à payer : " . number_format($totalPrice, 2, ',', ' ') . " €</div>";

    } else {
        echo "<p class='empty-cart-message'>Votre panier est vide. <a href='accueil.php'>Retourner à la boutique</a>.</p>";
    }
} catch (PDOException $e) {
    echo "<p class='error-message'>Erreur lors de la récupération des articles du panier : " . $e->getMessage() . "</p>";
}

// --- FORMULAIRE DE PAIEMENT ---
if ($totalPrice > 0 && $resultats->rowCount() > 0) { // N'affiche le formulaire que si le panier n'est pas vide
    echo '
    <div class="payment-form">
        <h3>Détails du paiement</h3>';
    if (!empty($payment_error)) {
        echo '<p class="error-message">' . htmlspecialchars($payment_error) . '</p>';
    }
    echo '
        <form method="post" action="paiement.php">
            <label for="card_holder">Nom du titulaire de la carte :</label>
            <input type="text" id="card_holder" name="card_holder" value="' . (isset($_POST['card_holder']) ? htmlspecialchars($_POST['card_holder']) : '') . '" required>

            <label for="card_number">Numéro de carte :</label>
            <input type="text" id="card_number" name="card_number" pattern="[0-9]{16}" maxlength="16" placeholder="Ex: 1234567890123456" value="' . (isset($_POST['card_number']) ? htmlspecialchars($_POST['card_number']) : '') . '" required>

            <label for="expiry_date">Date d\'expiration (MM/AA) :</label>
            <input type="month" id="expiry_date" name="expiry_date" value="' . (isset($_POST['expiry_date']) ? htmlspecialchars($_POST['expiry_date']) : '') . '" required>

            <label for="cvv">CVV :</label>
            <input type="text" id="cvv" name="cvv" pattern="[0-9]{3,4}" maxlength="4" value="' . (isset($_POST['cvv']) ? htmlspecialchars($_POST['cvv']) : '') . '" required>

            <button type="submit" name="submit_payment">Confirmer le paiement</button>
        </form>
    </div>';
}
echo'  
    </main>
</body>
</html>';
?>