<?php
// pages/rh/reports.php
require_once '../../includes/auth_session.php';
require_once '../../config/db.php';

check_auth('RH');

$selected_stagiaire = isset($_GET['id_stagiaire']) ? $_GET['id_stagiaire'] : null;
$stats = null;
$stagiaire_info = null;

if ($selected_stagiaire) {
    // Info Stagiaire
    $stmt = $pdo->prepare("SELECT s.*, u.nom, u.prenom FROM Stagiaire s JOIN Users u ON s.id_user = u.id WHERE s.id_user = ?");
    $stmt->execute([$selected_stagiaire]);
    $stagiaire_info = $stmt->fetch();

    // Stats
    if ($stagiaire_info) {
        $stmt_stats = $pdo->prepare("
            SELECT 
                COUNT(*) as total_jours,
                SUM(CASE WHEN statut_journalier = 'Présent' THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN statut_journalier = 'Absent' THEN 1 ELSE 0 END) as absent,
                SUM(CASE WHEN statut_journalier = 'En retard' THEN 1 ELSE 0 END) as retard
            FROM Pointage 
            WHERE id_stagiaire = ?
        ");
        $stmt_stats->execute([$selected_stagiaire]);
        $stats = $stmt_stats->fetch();

        $total = $stats['total_jours'] > 0 ? $stats['total_jours'] : 1; // Eviter div par 0
        $taux = round(($stats['present'] / $total) * 100, 2);
    }
}

// Liste pour dropdown
$stagiaires_list = $pdo->query("SELECT s.id_user, u.nom, u.prenom FROM Stagiaire s JOIN Users u ON s.id_user = u.id")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapports et Statistiques</title>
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
                <a href="dashboard.php" class="btn btn-outline btn-block mb-2">Vue d'ensemble</a>
                <a href="manage_stagiaires.php" class="btn btn-outline btn-block mb-2">Gestion Stagiaires</a>
                <a href="reports.php" class="btn btn-primary btn-block mb-3">Rapports</a>
                <a href="../../logout.php" class="btn btn-danger btn-block">Déconnexion</a>
            </nav>
        </div>

        <div class="main-content">
            <h2 class="no-print"></h2>

            <div class="card no-print mb-5">
                <form method="GET" class="d-flex gap-2 align-end">
                    <div class="w-full">
                        <label>Sélectionner un Stagiaire</label>
                        <select name="id_stagiaire" class="form-control" onchange="this.form.submit()">
                            <option value="">-- Choisir --</option>
                            <?php foreach($stagiaires_list as $s): ?>
                                <option value="<?php echo $s['id_user']; ?>" <?php if($selected_stagiaire == $s['id_user']) echo 'selected'; ?>>
                                    <?php echo $s['nom'] . ' ' . $s['prenom']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </form>
            </div>

            <?php if($stats && $stagiaire_info): ?>
                <div class="card" id="report-content">
                    <div class="text-center mb-5">
                        <h3>Rapport de Présence</h3>
                        <p class="text-lg font-semibold"><?php echo $stagiaire_info['nom'] . ' ' . $stagiaire_info['prenom']; ?></p>
                        <p class="text-muted"><?php echo $stagiaire_info['filiere']; ?></p>
                        <p>Date du rapport : <?php echo date('d/m/Y'); ?></p>
                    </div>

                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-value"><?php echo $stats['total_jours']; ?></div>
                            <div class="stat-label">Jours Traités</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value text-success"><?php echo $stats['present']; ?></div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value text-danger"><?php echo $stats['absent']; ?></div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value text-primary"><?php echo $taux; ?>%</div>
                        </div>
                    </div>

                    <div class="mt-5 text-center no-print">
                        <button onclick="window.print()" class="btn btn-primary">Imprimer le rapport</button>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
