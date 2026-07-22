<?php
// pages/encadrant/dashboard.php
require_once '../../includes/auth_session.php';
require_once '../../config/db.php';

check_auth('Encadrant');

$id_encadrant = $_SESSION['user_id'];

// Récupérer la liste des stagiaires assignés
// On joint avec Pointage pour avoir le statut du jour
$sql = "SELECT s.id_user, u.nom, u.prenom, s.filiere, p.heure_arrivee, p.heure_depart, p.statut_journalier 
        FROM Stagiaire s 
        JOIN Users u ON s.id_user = u.id 
        LEFT JOIN Pointage p ON s.id_user = p.id_stagiaire AND p.date_pointage = CURRENT_DATE 
        WHERE s.id_encadrant = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id_encadrant]);
$stagiaires = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Encadrant</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="encadrant.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h3>Mon Espace</h3>
            <p><strong><?php echo $_SESSION['prenom'] . ' ' . $_SESSION['nom']; ?></strong></p>
            <p class="text-sm text-muted">Encadrant</p>
            <hr class="sidebar-hr">
            <nav>
                <a href="dashboard.php" class="btn btn-primary btn-block mb-2">Mes Stagiaires</a>
                <a href="validate_absences.php" class="btn btn-outline btn-block mb-3">Validations</a>
                <a href="../../logout.php" class="btn btn-danger btn-block">Déconnexion</a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="card">
                <!-- Titre retiré -->
                
                <?php if(count($stagiaires) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Filière</th>
                            <th>Arrivée</th>
                            <th>Départ</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($stagiaires as $s): ?>
                        <tr>
                            <td><?php echo $s['prenom'] . ' ' . $s['nom']; ?></td>
                            <td><?php echo $s['filiere']; ?></td>
                            <td><?php echo $s['heure_arrivee'] ? substr($s['heure_arrivee'], 0, 5) : '-'; ?></td>
                            <td><?php echo $s['heure_depart'] ? substr($s['heure_depart'], 0, 5) : '-'; ?></td>
                            <td>
                                <?php 
                                    $statusClass = 'badge-attente';
                                    $statusText = $s['statut_journalier'] ?? 'Non pointé';
                                    
                                    if ($statusText == 'Présent') $statusClass = 'badge-present';
                                    if ($statusText == 'Absent') $statusClass = 'badge-absent';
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
                    <p>Aucun stagiaire assigné.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
