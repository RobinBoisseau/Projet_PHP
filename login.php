<?php
// On définit un login et un mot de passe de base 
// $login_valide = "moi";
// $pwd_valide = "moi";

$bd = "jcampistr001_bd";
$host = "lakartxela.iutbayonne.univ-pau.fr";
$user =  "jcampistr001_bd";
$pass =  "jcampistr001_bd";


if (isset($_POST['login']) && isset($_POST['pwd'])) {
    try {
        $saisieLogin = $_POST['login'];
        $saisiepwd = $_POST['pwd'];

        $connexion = new PDO('mysql:host='.$host.';dbname='.$bd, $user, $pass);
        $connexion->exec("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

        $stmt = $connexion->prepare("SELECT * FROM R3_01_php_UTILISATEUR WHERE login = :login");
        $stmt->bindParam(':login', $saisieLogin, PDO::PARAM_STR);
        $stmt->execute();

        $stmt->setFetchMode(PDO::FETCH_OBJ);

        if ($stmt->rowCount() > 0) {
            $tuple = $stmt->fetch();
            $mdpBd = $tuple->mdp;
            $loginBd = $tuple->login;

            if ($mdpBd == $saisiepwd && $loginBd == $saisieLogin) {
                session_start();
                $_SESSION['login'] = $_POST['login'];
                $_SESSION['pwd'] = $_POST['pwd'];
                header('location:accueil.php');
            } else {
                echo '<body onLoad="alert(\'Membre non reconnu...\')">';
                echo '<meta http-equiv="refresh" content="0;URL=connexion.php">';
            }
        } else {
            echo '<body onLoad="alert(\'Utilisateur non trouvé...\')">';
            echo '<meta http-equiv="refresh" content="0;URL=connexion.php">';
        }

    } catch (PDOException $e) {
        die("Erreur de connexion : " . $e->getMessage());
    }
} else {
    echo 'Les variables du formulaire ne sont pas déclarées.';
}

?>