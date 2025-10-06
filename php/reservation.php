<?php
    include_once 'function.inc.php'; 

    $date_debut = $_POST['date_debut'] ?? date('Y-m-d');
    $date_fin = $_POST['date_fin'] ?? date('Y-m-d');
    $reservation_date = $_POST['date_reservation'] ?? date('Y-m-d');

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selected_bureau'])) {

        $encoded = $_POST['selected_bureau'];
        $id_pers = $_SESSION['user_id'] ?? null; 

        $bureau = null;
        if (!empty($encoded)) {
            $decoded = base64_decode($encoded, true);
            if ($decoded !== false) {
                $bureau = json_decode($decoded, true);
            }
        }

        if ($bureau && is_array($bureau) && $id_pers) {
            $result = ValiderReservation($id_pers, $bureau, $date_debut, $date_fin);
            echo json_encode($result);
        } else {
            echo json_encode(["success" => false, "message" => "Données du bureau invalides ou manquantes."]);
        }
        exit;
    }
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Réservation</title>
        <link href="../css/style.css" rel="stylesheet" type="text/css" media="screen">
        <script src="../js/reservation.js" defer></script>
    </head>
    <body>
        <header>
            <h1><a href="accueil.php">Réservation</a></h1>
        </header>

        <div class="conteneur01">
            <form id="reservationForm">
                <div>
                    <div>
                        <label for="date_debut">Date de debut :</label>
                        <input type="date" id="date_debut" name="date_debut"
                        value="<?= htmlspecialchars($date_debut) ?>"
                        min="<?= date('Y-m-d'); ?>" required /> <br>

                        <label for="date_fin">Date de fin:</label>
                        <input type="date" id="date_fin" name="date_fin"
                        value="<?= htmlspecialchars($date_fin) ?>"
                        min="<?= date('Y-m-d'); ?>" required /> <br>
                    </div>
                </div>

                <div>
                    <?php echo GetListeReservation($reservation_date); ?>
                </div>
                <?php if (isset($_SESSION['user_id'])) { 
                echo "<div>
                    <button type='submit'>Envoyer</button>
                </div>";
                echo GetMesReservations($_SESSION['user_id']); 
                } 
                else {
                    echo '<p>Vous voulez réserver ?</p><strong><a href="login.php"><p>Connectez-vous</p></a></strong>';
                }
                ?>
            </form>

        </div>

        <div id="resultatMessage" role="status" aria-live="polite"></div>
    </body>
</html>