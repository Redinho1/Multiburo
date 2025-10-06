<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Inscription</title>
        <link href="../css/style.css" rel="stylesheet" type="text/css" media="screen">
        <?php include_once 'function.inc.php';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $msg = GetLogin();
        }
        ?>
    </head>
    <body>
        <div class="user-info">
            <a href="../php/accueil.php"><h1>Accueil</h1></a>
            <form action = "" method = "post">
                <div>
                    <label for = "mail">mail</label>
                    <input type="email" name="mail" required>
                </div>

                <div>
                    <label for = "password">mot de passe</label>
                    <input type = "password" name = "password" value = '' required>
                </div>
                <div>
                    <input type = "submit">
                </div>
            </form>
            <p>Vous n'avez pas un compte ?</p><strong><a href="../php/register.php">S'inscrire</a></strong>
        </div>
        <?php 
        if (isset($msg)) 
            echo "<p>$msg</p>"; 
        ?>
    </body>
</html>