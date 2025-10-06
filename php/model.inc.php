<?php
session_start();
include_once 'db.inc.php';

function getBureau($Bureau)
{
    $rep = Array(); // Initialisation du tableau de réponse

    try
    {
        $aujourdhui = date('Y-m-d');
        // Connexion à la base de données
        $cnx = new PDO('mysql:dbname='.BDD.';host='.HOST.';port='.PORT, LOGIN, PASSW);
        $cnx->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Requête SQL avec une jointure externe gauche (LEFT JOIN) pour récupérer tous les bureaux
        $sql = "SELECT type_bur, B.id_bur, places, IFNULL(R.reserver, 0) as reserver, R.date_debut, R.date_fin
        FROM bureau B
        LEFT JOIN reservation R ON B.id_bur = R.id_bur
        AND R.date_fin >= :aujourdhui";

        // Préparation et exécution de la requête
        $stmt = $cnx->prepare($sql);
        $stmt->bindParam(':aujourdhui', $aujourdhui);
        $stmt->execute();

        // Vérification si la requête a retourné des résultats
        if($result = $stmt->fetchAll())
        {
            $rep['ok'] = true; // Indique que la requête a réussi
            $rep['data'] = $result; // Stocke les résultats dans la clé 'data'
        }
        else 
        {
            // Aucun résultat trouvé, donc 'ok' sera false et on met un message d'erreur
            $rep['ok'] = false;
            $rep['error'] = 'Aucun bureau trouvé.';
        }
    }
    catch (PDOException $e)
    {
        // Si une exception est levée, on définit 'ok' à false et on met le message d'erreur
        $rep['ok'] = false;
        $rep['error'] = '<p><span class="error">Database error :</span><br>'.$e->getMessage().'</p>';
    }
    return $rep; // Retourne le tableau de réponse
}

function setBureau($Bureau)
{
    try 
    {
        $cnx = new PDO('mysql:dbname='.BDD.';host='.HOST.';port='.PORT, LOGIN, PASSW);
        $cnx->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        if(isset($Bureau['lib_reserv']) && isset($Bureau['date_reserv']))
        {
            $sql = "UPDATE Bureau SET reserv = 1, date_reserv = :date_reserv WHERE lib_reserv = :liv_reserv";
            $stmt= $pdo->prepare($sql);
            $stmt->bindParam(':code', $Bureau['code_cli'], PDO::PARAM_STR);
            $stmt->bindParam(':date_reserv', $Bureau['date_reserv'], PDO::PARAM_STR);
            $stmt->execute($data);
        }
    }
    catch (PDOException $e) 
    {
        return "Error: " . $e->getMessage();
    }
}

function inscription($nom, $prenom, $email, $password, $tel)
{
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $cnx = new PDO('mysql:dbname='.BDD.';host='.HOST.';port='.PORT, LOGIN, PASSW);
    $stmt = $cnx->prepare("INSERT INTO personne(nom, prenom, email, password_hash, tel)
                           VALUES(:nom,:prenom,:email,:password_hash,:telephone);");
    $stmt->bindParam(":nom", $nom, PDO::PARAM_STR, 50);
    $stmt->bindParam(":prenom", $prenom, PDO::PARAM_STR, 50);
    $stmt->bindParam(":email", $email, PDO::PARAM_STR, 100);
    $stmt->bindParam(":password_hash", $password_hash, PDO::PARAM_STR, 255);
    $stmt->bindParam(":telephone", $tel, PDO::PARAM_STR, 14);
    $stmt->execute();

    if ($stmt->rowCount() > 0) 
    {
        echo "Inscription réussie. Vous pouvez maintenant vous connecter.";
        header("Refresh: 3; accueil.php");
        exit();
    } 
    else 
    {
        echo "Erreur lors de l'inscription. Veuillez réessayer.";
    }
}


function login($email, $password)
{

    $cnx = new PDO('mysql:dbname='.BDD.';host='.HOST.';port='.PORT, LOGIN, PASSW);
    $stmt = $cnx->prepare("SELECT * FROM personne WHERE email = :email");
    $stmt->bindParam(':email', $email, PDO::PARAM_STR, 50);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
 

    if($user && password_verify($password, $user['password_hash']))
    {
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['prenom'] = $user['prenom'];
        $_SESSION['user_id'] = $user['id_pers'];
        $_SESSION['role'] = $user['role'];

        if ($_SESSION['role'] === 'admin') {
        header("Location: admin.php");
        exit();
        } 
        else 
        {
            header("Location: accueil.php");
            exit();
        }
        
    }
    else
        echo "Email ou mot de passe incorrect.";
}

function getReservationsUtilisateur($id_pers) {
    try {
        $cnx = new PDO('mysql:dbname=' . BDD . ';host=' . HOST . ';port=' . PORT, LOGIN, PASSW);
        $cnx->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "SELECT R.id_pers, B.id_bur, B.type_bur, R.date_debut, R.date_fin
                FROM reservation R
                INNER JOIN bureau B ON R.id_bur = B.id_bur
                INNER JOIN personne P ON R.id_pers = P.id_pers
                WHERE R.id_pers = :id_pers
                ORDER BY R.date_debut DESC";

        $stmt = $cnx->prepare($sql);
        $stmt->bindParam(':id_pers', $id_pers, PDO::PARAM_INT);
        $stmt->execute();

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($rows) {
            return ['ok' => true, 'data' => $rows];
        } 
        else {
            return ['ok' => false, 'error' => 'Aucune réservation trouvée.'];
        }
    } 
    catch (PDOException $e) {
        return ['ok' => false, 'error' => $e->getMessage()];
    }
}


function ValiderReservation($id_pers, $bureau, $date_debut, $date_fin) {
    try {
        $cnx = new PDO('mysql:dbname='.BDD.';host='.HOST.';port='.PORT, LOGIN, PASSW);
        $cnx->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $id_bur = $bureau['id_bur'];
        $reserver = 1; 

        // Vérifie si déjà réservé pour ces dates
        $sql = "SELECT 1 FROM reservation WHERE id_bur = :id_bur AND date_debut = :date_debut AND date_fin = :date_fin AND reserver = :reserver";
        $stmt = $cnx->prepare($sql);
        $stmt->bindValue(':id_bur', $id_bur);
        $stmt->bindValue(':date_debut', $date_debut);
        $stmt->bindValue(':date_fin', $date_fin);
        $stmt->bindValue(':reserver', $reserver, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->fetch()) {
            return ["success" => false, "message" => "Le bureau $id_bur est déjà réservé du $date_debut au $date_fin."];
        }

        $sql = "INSERT INTO reservation (id_pers, id_bur, date_debut, date_fin, reserver)
                VALUES (:id_pers, :id_bur, :date_debut, :date_fin, :reserver)";
        $stmt = $cnx->prepare($sql);
        $stmt->bindValue(':id_pers', $id_pers, PDO::PARAM_INT);
        $stmt->bindValue(':id_bur', $id_bur);
        $stmt->bindValue(':date_debut', $date_debut);
        $stmt->bindValue(':date_fin', $date_fin);
        $stmt->bindValue(':reserver', $reserver, PDO::PARAM_INT);
        $stmt->execute();

        return ["success" => true, "message" => "Réservation confirmée pour le bureau $id_bur du $date_debut au $date_fin.  \nPatientez 5 secondes avant de revenir vers l'accueil", "redirect" => "accueil.php"];
    } 
    catch (PDOException $e) {
        return ["success" => false, "message" => "Erreur serveur : " . $e->getMessage()];
    }
}
?>