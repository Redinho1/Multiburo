<?php
include_once 'model.inc.php';


function GetListeReservation($srch)
{
    $rep = getBureau($srch);

    $tmp = "<table>
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Libellé</th>
                        <th>Places</th>
                        <th>Choisir</th>
                    </tr>
                </thead>
                <tbody>";

    if (isset($rep['ok']) && $rep['ok'] === true)
    {
        foreach ($rep['data'] as $ligne)
        {
            if (empty($ligne['reserver']))
            {
                $json = json_encode($ligne);
                $value = htmlspecialchars(base64_encode($json), ENT_QUOTES, 'UTF-8');

                $tmp .= "<tr>";
                $tmp .= "<td>" . htmlspecialchars($ligne['type_bur']) . "</td>";
                $tmp .= "<td>" . htmlspecialchars($ligne['id_bur']) . "</td>";
                $tmp .= "<td>" . htmlspecialchars($ligne['places']) . "</td>";
                $tmp .= "<td><input type='radio' name='selected_bureau' value='{$value}'></td>";
                $tmp .= "</tr>";
            }
        }

        $tmp .= "</tbody></table>";
    }
    else
    {
        $tmp = isset($rep['error']) ? $rep['error'] : 'Erreur inconnue';
    }

    return $tmp;
}


function GetListeReserver($srch)
{
    $rep = getBureau($srch);
    if (isset($rep['ok']) && $rep['ok'] === true)
    {
        $msg = '';

        foreach ($rep['data'] as $ligne)
        {
            if (
                isset($ligne['reserver'], $ligne['places'], $ligne['type_bur'], $ligne['id_bur'],
                      $ligne['date_debut'], $ligne['date_fin'])
            ) {
                if (!$ligne['reserver']) {
                    $msg .= "Il y a {$ligne['places']} place(s) dans le bureau {$ligne['type_bur']} ";
                    $msg .= "(ID: {$ligne['id_bur']}) du {$ligne['date_debut']} au {$ligne['date_fin']}<br>";
                } else {
                    $msg .= "Le bureau {$ligne['id_bur']} est déjà réservé du {$ligne['date_debut']} au {$ligne['date_fin']}.<br>";
                }
            } else {
                $msg .= "Données manquantes pour un bureau.<br>";
            }
        }

        return $msg;
    }
    else
    {
        return isset($rep['error']) ? $rep['error'] : 'Erreur inconnue lors de la récupération des bureaux.';
    }
}

function GetLogin()
{
    $email = '';
    $password = '';


    if(isset($_POST['mail']))
    {

        $email = $_POST['mail'];

    }

    if(isset($_POST['password']))
    {

        $password = $_POST['password'];
    }

    login($email, $password);
}
   

function GetInscription()
{
    $nom = '';
    $prenom = '';
    $email = '';
    $password = '';
    $tel = '';

    if(isset($_POST['nom']))
    {
        $nom = $_POST['nom'];
    }

    if(isset($_POST['prenom']))
    {
        $prenom = $_POST['prenom'];
    }

    if(isset($_POST['email']))
    {
        $email = $_POST['email'];
    }

    if(isset($_POST['password']))
    {
        $password = $_POST['password'];
    }

    if(isset($_POST['tel']))
    {
        $tel = $_POST['tel'];
    }

    inscription($nom, $prenom, $email, $password, $tel);
}

function GetMesReservations($id_pers) {
    $rep = getReservationsUtilisateur($id_pers);

    if (!$rep['ok']) {
        return "<p>Vous n'avez pas de réservation.</p>";
    }

    $html = "<h4>" . htmlspecialchars($_SESSION['prenom']) . " " . htmlspecialchars($_SESSION['nom']) . "</h4>
            <h2>Mes Réservations</h2>
             <table>
                <thead>
                    <tr>
                        <th>ID Bureau     </th>
                        <th>Type     </th>
                        <th>Date Début     </th>
                        <th>Date Fin     </th>
                    </tr>
                </thead>
                <tbody>";

    foreach ($rep['data'] as $res) {
        $html .= "<tr>
                    <td>" . htmlspecialchars($res['id_bur']) . "   </td>
                    <td>" . htmlspecialchars($res['type_bur']) . "   </td>
                    <td>" . htmlspecialchars($res['date_debut']) . "   </td>
                    <td>" . htmlspecialchars($res['date_fin']) . "   </td>
                 </tr>";
    }

    $html .= "</tbody></table>";
    return $html;
}


function logout() {
    session_start();
    // Détruit toute variables d'une session
    session_unset();
    // Détruit toute les données de la session courrante
    session_destroy();
    header("Location: accueil.php");
    exit();
}
?>

