<?php $pageTitle = 'Gestion des Stagiaires'; ?>

<?php if (!empty($message)): ?>
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="section-header">
    <div>
    </div>
    <button id="toggleAddForm" class="btn btn-success">
        <i class="fas fa-plus"></i> Nouveau Stagiaire
    </button>
</div>

<!-- Formulaire ajout (Caché par défaut) -->
<div id="addStagiaireForm" class="card mb-3" style="display: none;">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-user-plus" style="color:var(--primary);margin-right:.5rem;"></i>Nouveau stagiaire</span>
    </div>
    <form method="POST" style="padding: 1.5rem;">
        <input type="hidden" name="action" value="add">
        <div class="form-grid">
            <div class="form-group">
                <label>Nom *</label>
                <input type="text" name="nom" class="form-control" required placeholder="Nom de famille">
            </div>
            <div class="form-group">
                <label>Prénom *</label>
                <input type="text" name="prenom" class="form-control" required placeholder="Prénom">
            </div>
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" class="form-control" required placeholder="email@exemple.com">
            </div>
            <div class="form-group">
                <label>Mot de passe *</label>
                <input type="password" name="password" class="form-control" required placeholder="Mot de passe">
            </div>
            <div class="form-group">
                <label>Filière</label>
                <input type="text" name="filiere" class="form-control" placeholder="Ex: Informatique, Gestion...">
            </div>
            <div class="form-group">
                <label>Encadrant *</label>
                <select name="id_encadrant" class="form-control" required>
                    <option value="">Choisir un encadrant...</option>
                    <?php foreach ($encadrants as $e): ?>
                        <option value="<?php echo $e['id_user']; ?>">
                            <?php echo htmlspecialchars($e['nom'] . ' ' . $e['prenom']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Date début</label>
                <input type="date" name="date_debut" class="form-control">
            </div>
            <div class="form-group">
                <label>Date fin</label>
                <input type="date" name="date_fin" class="form-control">
            </div>
        </div>
        <div style="margin-top: 1.5rem; display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Créer le stagiaire
            </button>
            <button type="button" id="cancelAddForm" class="btn btn-outline">Annuler</button>
        </div>
    </form>
</div>

<script>
document.getElementById('toggleAddForm').addEventListener('click', function() {
    const form = document.getElementById('addStagiaireForm');
    form.style.display = (form.style.display === 'none') ? 'block' : 'none';
    if(form.style.display === 'block') {
        form.scrollIntoView({ behavior: 'smooth' });
    }
});

document.getElementById('cancelAddForm').addEventListener('click', function() {
    document.getElementById('addStagiaireForm').style.display = 'none';
});
</script>


<!-- Barre de recherche & Stats alignées -->
<form method="GET" action="" class="search-stats-row">
    <input type="hidden" name="page" value="rh">
    <input type="hidden" name="action" value="manageStagiaires">
    <div class="search-group">
        <i class="fas fa-search search-icon"></i>
        <input type="text" id="liveSearch" name="search" class="form-control" placeholder="Rechercher par nom, email, filière..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>" data-label="stagiaire(s)">
        <button type="submit" class="btn btn-primary">Filtrer</button>
    </div>
    
    <div class="stats-mini">
        <div class="stat-badge-premium">
            <i class="fas fa-users"></i>
            <span id="totalCountBadge"><?php echo count($stagiaires); ?> stagiaire(s)</span>
        </div>
    </div>
</form>

<!-- Liste -->
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-list" style="color:var(--primary);margin-right:.5rem;"></i>Annuaire des stagiaires</span>
    </div>

    <?php if (count($stagiaires) > 0): ?>
        <div class="table-wrapper">
            <table class="table-responsive">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Filière</th>
                        <th>Début</th>
                        <th>Fin</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stagiaires as $s): ?>
                    <tr>
                        <td data-label="Nom"><strong><?php echo htmlspecialchars($s['prenom'] . ' ' . $s['nom']); ?></strong></td>
                        <td data-label="Email"><span class="text-muted"><?php echo htmlspecialchars($s['email']); ?></span></td>
                        <td data-label="Filière"><?php echo htmlspecialchars(isset($s['filiere']) ? $s['filiere'] : '-'); ?></td>
                        <td data-label="Début"><?php echo $s['date_debut'] ? date('d/m/Y', strtotime($s['date_debut'])) : '-'; ?></td>
                        <td data-label="Fin"><?php echo $s['date_fin'] ? date('d/m/Y', strtotime($s['date_fin'])) : '-'; ?></td>
                        <td data-label="Actions" style="text-align:right;">
                            <div style="display:flex;gap:.4rem;justify-content:flex-end;flex-wrap:wrap;">
                                <a href="<?php echo BASE_URL; ?>index.php?page=rh&action=editStagiaire&id=<?php echo $s['id_user']; ?>"
                                   class="btn-action btn-action-edit" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form method="POST" style="display:inline;"
                                      onsubmit="return confirm('Supprimer ce stagiaire ?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id_stagiaire" value="<?php echo $s['id_user']; ?>">
                                    <button type="submit" class="btn-action btn-action-danger" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div style="text-align:center;padding:2rem;color:var(--text-muted);">
            <i class="fas fa-user-slash" style="font-size:2rem;margin-bottom:.75rem;display:block;"></i>
            Aucun stagiaire enregistré
        </div>
    <?php endif; ?>
</div>
