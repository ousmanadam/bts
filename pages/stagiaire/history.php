<?php
// pages/stagiaire/history.php
require_once '../../includes/auth_session.php';
require_once '../../config/db.php';

check_auth('Stagiaire');

$id_user = $_SESSION['user_id'];

// Récupérer la filière pour la sidebar
$stmt_user = $pdo->prepare("SELECT filiere FROM Stagiaire WHERE id_user = ?");
$stmt_user->execute([$id_user]);
$filiere = $stmt_user->fetchColumn();

// Récupérer l'historique complet des pointages
$stmt = $pdo->prepare("SELECT * FROM Pointage WHERE id_stagiaire = ? ORDER BY date_pointage DESC");
$stmt->execute([$id_user]);
$history = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique de Présence</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="stagiaire.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h3>Mon Espace</h3>
            <p><strong><?php echo $_SESSION['prenom'] . ' ' . $_SESSION['nom']; ?></strong></p>
            <p class="text-sm text-muted"><?php echo $filiere; ?></p>
            <hr class="sidebar-hr">
            <nav>
                <a href="dashboard.php" class="btn btn-outline btn-block mb-2">Tableau de Bord</a>
                <a href="absences.php" class="btn btn-outline btn-block mb-2">Mes Absences</a>
                <a href="history.php" class="btn btn-primary btn-block mb-3">Historique</a>
                <a href="../../logout.php" class="btn btn-danger btn-block">Déconnexion</a>
            </nav>
        </div>

        <div class="main-content">
            <h2 class="mb-4"></h2>

            <?php if(count($history) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Arrivée</th>
                            <th>Départ</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($history as $h): ?>
                        <tr>
                            <td data-label="Date"><?php echo date('d/m/Y', strtotime($h['date_pointage'])); ?></td>
                            <td data-label="Arrivée"><?php echo $h['heure_arrivee'] ? substr($h['heure_arrivee'], 0, 5) : '-'; ?></td>
                            <td data-label="Départ"><?php echo $h['heure_depart'] ? substr($h['heure_depart'], 0, 5) : '-'; ?></td>
                            <td data-label="Statut">
                                <?php 
                                    $statusClass = 'badge-attente';
                                    $statusText = $h['statut_journalier'];
                                    
                                    if ($statusText == 'Présent') $statusClass = 'badge-present';
                                    if ($statusText == 'Absent') $statusClass = 'badge-absent';
                                    if ($statusText == 'En retard') $statusClass = 'badge-retard';
                                ?>
                                <span class="badge <?php echo $statusClass; ?>">
                                    <?php echo $statusText; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Aucun historique disponible.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
