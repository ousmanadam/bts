<?php
$pageTitle = 'Mes Stagiaires';

function getEncBadgeClass($statut) {
    if ($statut === 'Présent')   return 'badge-present';
    if ($statut === 'Absent')    return 'badge-absent';
    if ($statut === 'En retard') return 'badge-retard';
    return 'badge-attente';
}
?>

<?php if (!empty($message)): ?>
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>

<div class="section-header">
    <div>
    </div>
    <?php if ($pendingCount > 0): ?>
        <a href="<?php echo BASE_URL; ?>index.php?page=encadrant&action=validateAbsences" class="btn btn-primary">
            <i class="fas fa-clipboard-check"></i>
            <?php echo $pendingCount; ?> absence(s) à valider
        </a>
    <?php endif; ?>
</div>

<!-- Cartes Statistiques temps réel -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-user-graduate"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?php echo $totalStagiaires; ?></div>
            <div class="stat-label">Total Stagiaires</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-circle-check"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?php echo $presents; ?></div>
            <div class="stat-label">Présents</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-circle-xmark"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?php echo $absents; ?></div>
            <div class="stat-label">Absents</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow"><i class="fas fa-file-circle-check"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?php echo $permissions; ?></div>
            <div class="stat-label">Permissions</div>
        </div>
    </div>
</div>

<!-- Liste des stagiaires -->
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-users" style="color:var(--primary);margin-right:.5rem;"></i>Mes stagiaires</span>
    </div>

    <?php if (count($stagiaires) > 0): ?>
        <div class="table-wrapper">
            <table class="table-responsive">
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
                    <?php foreach ($stagiaires as $s):
                        $statut = isset($s['statut_journalier']) ? $s['statut_journalier'] : 'Non pointé';
                        $badgeClass = getEncBadgeClass($statut);
                    ?>
                    <tr>
                        <td data-label="Nom">
                            <div style="font-weight:600;"><?php echo htmlspecialchars($s['prenom'] . ' ' . $s['nom']); ?></div>
                        </td>
                        <td data-label="Filière"><?php echo htmlspecialchars(isset($s['filiere']) ? $s['filiere'] : '-'); ?></td>
                        <td data-label="Arrivée"><?php echo (isset($s['heure_arrivee']) && $s['heure_arrivee']) ? substr($s['heure_arrivee'], 0, 5) : '-'; ?></td>
                        <td data-label="Départ"><?php echo (isset($s['heure_depart']) && $s['heure_depart']) ? substr($s['heure_depart'], 0, 5) : '-'; ?></td>
                        <td data-label="Statut"><span class="badge <?php echo $badgeClass; ?>"><?php echo $statut; ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div style="text-align:center;padding:2rem;color:var(--text-muted);">
            <i class="fas fa-user-slash" style="font-size:2rem;margin-bottom:.75rem;display:block;"></i>
            Aucun stagiaire assigné
        </div>
    <?php endif; ?>
</div>
