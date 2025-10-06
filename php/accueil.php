<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../css/main.css">
        <title>Page_accueil</title>
        <link href="../css/style.css" rel="stylesheet" type="text/css" media="screen">
        <?php include_once 'function.inc.php';
        
        if(isset($_GET['action']) && $_GET['action'] === 'logout')
        {
            logout();
        }
        ?>
    </head>
    <body>
        <header>
            <h1>Bienvenu sur le projet multiburo !</h1>
        </header>
        <?php
        if (isset($_SESSION['user_id'])) {
            echo '<div class="user-info">';
            echo htmlspecialchars($_SESSION['prenom']) . ' ' . htmlspecialchars($_SESSION['nom']);
            echo '
                <strong><a href="./reservation.php">Réservation</a></strong>
                <strong><a href="accueil.php?action=logout">Déconnexion</a></strong>
            </div>';
        } else {
            echo '<strong><a href="./reservation.php">Réservation</a></strong>
                <strong><a href="./login.php">Connexion</a></strong>
                <strong><a href="./register.php">Inscription</a></strong>';
        }       
        ?>
    </body>
</html>