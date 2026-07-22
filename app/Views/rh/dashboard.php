




<!-- Cartes Statistiques temps réel -->
<div class="stats-grid" style="margin-bottom: 2rem;">
    <div class="stat-card">
        <div class="stat-icon" style="background:#e0f2f1; color:#009688;"><i class="fas fa-user-graduate"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?php echo $totalStagiaires; ?></div>
            <div class="stat-label">Total Stagiaires</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-circle-check"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?php echo $presentsToday; ?></div>
            <div class="stat-label">Stagiaires Présents</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow"><i class="fas fa-chalkboard-teacher"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?php echo $totalEncadrant; ?></div>
            <div class="stat-label">Total Encadrants</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#e0f2fe; color:#0284c7;"><i class="fas fa-user-tie"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?php echo $totalRH; ?></div>
            <div class="stat-label">Responsables RH</div>
        </div>
    </div>
</div>

<!-- Liens rapides -->
<!-- <div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-bolt" style="margin-right:.5rem;color:var(--primary);"></i>Actions rapides</span>
    </div>
    <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
        <a href="<?php echo BASE_URL; ?>index.php?page=rh&action=manageStagiaires" class="btn btn-primary">
            <i class="fas fa-users-cog"></i> Gérer les stagiaires
        </a>
        <a href="<?php echo BASE_URL; ?>index.php?page=rh&action=reports" class="btn btn-outline">
            <i class="fas fa-file-alt"></i> Voir les rapports
        </a>
    </div>
</div> -->

<!-- Liste rapide -->
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-users" style="color:var(--primary);margin-right:.5rem;"></i>Aperçu des utilisateurs</span>
    </div>

    <?php if (count($users) > 0): ?>
        <div class="table-wrapper">
            <table class="table-responsive">
                <thead>
                    <tr>
                        <th>Nom Complet</th>
                        <th>Email</th>
                        <th>Rôle</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td data-label="Nom"><strong><?php echo htmlspecialchars($u['prenom'] . ' ' . $u['nom']); ?></strong></td>
                        <td data-label="Email"><span class="text-muted"><?php echo htmlspecialchars($u['email']); ?></span></td>
                        <td data-label="Rôle">
                            <?php if ($u['role'] === 'RH'): ?>
                                <span class="badge badge-present" style="padding: 0.4rem 0.8rem;">
                                    <i class="fas fa-user-tie" style="margin-right: 5px;"></i> Responsable RH
                                </span>
                            <?php elseif ($u['role'] === 'Encadrant'): ?>
                                <span class="badge badge-attente" style="padding: 0.4rem 0.8rem;">
                                    <i class="fas fa-chalkboard-teacher" style="margin-right: 5px;"></i> Encadrant
                                </span>
                            <?php else: ?>
                                <span class="badge badge-actif" style="padding: 0.4rem 0.8rem;">
                                    <i class="fas fa-user-graduate" style="margin-right: 5px;"></i> Stagiaire
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div style="text-align:center;padding:2rem;color:var(--text-muted);">
            <i class="fas fa-users-slash" style="font-size:2rem;margin-bottom:.75rem;display:block;"></i>
            Aucun utilisateur trouvé
        </div>
    <?php endif; ?>
</div>