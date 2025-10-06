<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Inscription</title>
        <link href="../css/style.css" rel="stylesheet" type="text/css" media="screen">
        <?php include_once 'function.inc.php';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $msg = GetInscription();
        }
        ?>
    </head>
    <body>
        <div class="user-info">
            <a href="../php/accueil.php"><h1>Accueil</h1></a>
            <form action = "" method = "post">
                <div>
                    <label for = "text">nom</label>
                    <input type = "text" name = "nom" value = ''>
                </div>

                    <div>
                    <label for = "text">prenom</label>
                    <input type = "text" name = "prenom" value = ''>
                </div>

                <div>
                    <label for = "email">mail</label>
                    <input type="email" name="email" value = ''>
                </div>

                <div>
                    <label for = "password">mot de passe</label>
                    <input type = "password" name = "password" value = '' required>
                </div>

                <div>
                    <label for = "telephone">tel</label>
                    <input type = "tel" name = "tel" value = ''>
                </div>

                <div>
                    <input type = "submit">
                </div>
            </form>
            <p>Vous avez déjà un compte ?</p><strong><a href="../php/login.php">Se connecter</a></strong>
        </div>
        <?php 
        if (isset($msg)) 
            echo "<p>$msg</p>"; 
        ?>
    </body>
</html>