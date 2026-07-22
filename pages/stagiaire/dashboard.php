<?php
// pages/stagiaire/dashboard.php
require_once '../../includes/auth_session.php';
require_once '../../config/db.php';

check_auth('Stagiaire');

$id_user = $_SESSION['user_id'];
$date_today = date('Y-m-d');

// Récupérer le pointage du jour
$stmt = $pdo->prepare("SELECT * FROM Pointage WHERE id_stagiaire = ? AND date_pointage = ?");
$stmt->execute([$id_user, $date_today]);
$pointage = $stmt->fetch();

$message = "";

// Traitement du pointage
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $type = $_POST['type']; // 'arrivee' ou 'depart'

    if ($type == 'arrivee') {
        if (!$pointage) {
            $heure = date('H:i:s');
            $insert = $pdo->prepare("INSERT INTO Pointage (date_pointage, heure_arrivee, statut_journalier, id_stagiaire) VALUES (?, ?, 'En attente', ?)");
            if ($insert->execute([$date_today, $heure, $id_user])) {
                $message = "Pointage d'arrivée enregistré à $heure.";
                // Rafraichir les données
                $stmt->execute([$id_user, $date_today]);
                $pointage = $stmt->fetch();
            } else {
                $message = "Erreur lors du pointage.";
            }
        } else {
            $message = "Vous avez déjà pointé votre arrivée.";
        }
    } elseif ($type == 'depart') {
        if ($pointage && !$pointage['heure_depart']) {
            $heure = date('H:i:s');
            $update = $pdo->prepare("UPDATE Pointage SET heure_depart = ?, statut_journalier = 'Présent' WHERE id_pointage = ?");
            if ($update->execute([$heure, $pointage['id_pointage']])) {
                $message = "Pointage de départ enregistré à $heure.";
                // Rafraichir
                $stmt->execute([$id_user, $date_today]);
                $pointage = $stmt->fetch();
            }
        } else {
            $message = "Impossible de pointer le départ (soit déjà fait, soit arrivée manquante).";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Stagiaire</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="stagiaire.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="sidebar">
            <h3>Mon Espace</h3>
            <p><strong><?php echo $_SESSION['prenom'] . ' ' . $_SESSION['nom']; ?></strong></p>
            <p class="text-sm text-muted">Stagiaire</p>
            <hr class="sidebar-hr">
            <nav>
                <a href="dashboard.php" class="btn btn-primary btn-block mb-2">Tableau de Bord</a>
                <a href="absences.php" class="btn btn-outline btn-block mb-2">Mes Absences</a>
                <a href="history.php" class="btn btn-outline btn-block mb-3">Historique</a>
                <a href="../../logout.php" class="btn btn-danger btn-block">Déconnexion</a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="card">
                <h2></h2>
                
                <?php if($message): ?>
                    <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>

                <div class="responsive-flex mt-5">
                    <!-- Carte Arrivée -->
                    <div class="card bg-light text-center p-4" style="flex: 1;">
                        <h3>Arrivée</h3>
                        <?php if ($pointage && $pointage['heure_arrivee']): ?>
                            <p class="stat-value text-primary"><?php echo substr($pointage['heure_arrivee'], 0, 5); ?></p>
                        <?php else: ?>
                            <form method="POST">
                                <input type="hidden" name="type" value="arrivee">
                                <button type="submit" class="btn btn-success">Pointer l'arrivée</button>
                            </form>
                        <?php endif; ?>
                    </div>

                    <!-- Carte Départ -->
                    <div class="card bg-light text-center p-4" style="flex: 1;">
                        <h3>Départ</h3>
                        <?php if ($pointage && $pointage['heure_depart']): ?>
                            <p class="stat-value text-danger"><?php echo substr($pointage['heure_depart'], 0, 5); ?></p>
                        <?php elseif ($pointage && $pointage['heure_arrivee']): ?>
                            <form method="POST">
                                <input type="hidden" name="type" value="depart">
                                <button type="submit" class="btn btn-danger">Pointer le départ</button>
                            </form>
                        <?php else: ?>
                            <p class="text-muted mt-3">Pointez l'arrivée d'abord</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Historique recent (Mockup ou réel si on veut) -->
            <div class="card">
                <h3>Statut Actuel</h3>
                <p>Votre statut aujourd'hui est : 
                    <strong>
                    <?php 
                        if ($pointage) {
                            echo $pointage['statut_journalier']; 
                        } else {
                            echo "Non pointé";
                        }
                    ?>
                    </strong>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
