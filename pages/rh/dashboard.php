<?php
// pages/rh/dashboard.php
require_once '../../includes/auth_session.php';
require_once '../../config/db.php';

check_auth('RH');

// RH voit tout le monde
$sql = "SELECT s.id_user, u.nom, u.prenom, u.email, s.filiere, s.date_debut, s.date_fin, p.heure_arrivee, p.heure_depart, p.statut_journalier, e_user.nom as encadrant_nom 
        FROM Stagiaire s 
        JOIN Users u ON s.id_user = u.id 
        LEFT JOIN Users e_user ON s.id_encadrant = e_user.id
        LEFT JOIN Pointage p ON s.id_user = p.id_stagiaire AND p.date_pointage = CURRENT_DATE";

$stmt = $pdo->query($sql);
$stagiaires = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace RH</title>
    <link rel="stylesheet" href="../../assets/css/style.css?v=2">
    <link rel="stylesheet" href="rh.css">
</head>
<body class="force-full-width">
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h3>Portail RH</h3>
            <p><strong><?php echo $_SESSION['prenom'] . ' ' . $_SESSION['nom']; ?></strong></p>
            <hr class="sidebar-hr">
            <nav>
                <a href="dashboard.php" class="btn btn-primary btn-block mb-2">Vue d'ensemble</a>
                <a href="manage_stagiaires.php" class="btn btn-outline btn-block mb-2">Gestion Stagiaires</a>
                <a href="reports.php" class="btn btn-outline btn-block mb-3">Rapports</a>
                <a href="../../logout.php" class="btn btn-danger btn-block">Déconnexion</a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="card">
                <h2>Présence Globale (<?php echo date('d/m/Y'); ?>)</h2>

                <?php
                // Calcul des totaux (reste inchangé pour la logique de présence du jour)
                $total = count($stagiaires);
                $present = 0;
                $absent = 0;
                foreach($stagiaires as $s) {
                    if (($s['statut_journalier'] ?? '') == 'Présent') $present++;
                    if (($s['statut_journalier'] ?? '') == 'Absent') $absent++;
                }
                ?>
                
                <!-- Section Totaux -->
                <div class="stats-grid mt-3 mb-5" style="border-bottom: 2px solid var(--border); padding-bottom: 2rem;">
                    <div class="stat-card" style="justify-content: center; flex-direction: column; background: #f9fafb;">
                        <span class="stat-value text-dark"><?php echo $total; ?></span>
                        <span class="stat-label">Total Stagiaires</span>
                    </div>
                    <div class="stat-card" style="justify-content: center; flex-direction: column; background: var(--success-light);">
                        <span class="stat-value" style="color: var(--success);"><?php echo $present; ?></span>
                        <span class="stat-label" style="color: var(--success);">Présents</span>
                    </div>
                    <div class="stat-card" style="justify-content: center; flex-direction: column; background: var(--danger-light);">
                        <span class="stat-value" style="color: var(--danger);"><?php echo $absent; ?></span>
                        <span class="stat-label" style="color: var(--danger);">Absents</span>
                    </div>
                </div>
                
                <!-- Liste des Stagiaires -->
                <h3 class="mb-3 text-dark">Liste des Stagiaires</h3>
                <?php if(count($stagiaires) > 0): ?>
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Email</th>
                                <th>Filière</th>
                                <th>Date Début</th>
                                <th>Date Fin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($stagiaires as $s): ?>
                            <tr>
                                <td class="font-semibold">
                                    <?php echo htmlspecialchars($s['nom']); ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($s['prenom']); ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($s['email']); ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($s['filiere']); ?>
                                </td>
                                <td>
                                    <?php echo date('d/m/Y', strtotime($s['date_debut'])); ?>
                                </td>
                                <td>
                                    <?php echo date('d/m/Y', strtotime($s['date_fin'])); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                    <p class="text-center text-muted badge-attente mt-3 p-4">Aucun stagiaire enregistré.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
