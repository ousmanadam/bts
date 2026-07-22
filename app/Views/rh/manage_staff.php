<?php $pageTitle = 'Gestion du Personnel (Encadrants / RH)'; ?>

<!-- Bouton d'ajout rapide -->
<div class="section-header" style="justify-content:flex-end;">
    <button class="btn btn-primary" onclick="document.getElementById('addStaffModal').style.display='flex'">
        <i class="fas fa-user-plus"></i> Ajouter un Membre
    </button>
</div>

<!-- Barre de recherche & Stats alignées -->
<form method="GET" action="<?php echo BASE_URL; ?>index.php" class="search-stats-row">
    <input type="hidden" name="page" value="rh">
    <input type="hidden" name="action" value="manageStaff">
    <div class="search-group">
        <i class="fas fa-search search-icon"></i>
        <input type="text" id="liveSearch" name="search" class="form-control" placeholder="Rechercher par nom, email..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>" data-label="membre(s)">
        <button type="submit" class="btn btn-primary">Filtrer</button>
    </div>
    
    <div class="stats-mini">
        <div class="stat-badge-premium">
            <i class="fas fa-id-badge"></i>
            <span id="totalCountBadge"><?php echo count($staff); ?> membre(s)</span>
        </div>
    </div>
</form>

<?php if (!empty($message)): ?>
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>
<?php if (isset($_SESSION['flash'])): ?>
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']); ?></div>
<?php endif; ?>

<!-- Tableau -->
<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Employé</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($staff)): ?>
                    <tr><td colspan="4" class="text-center text-muted">Aucun membre du personnel trouvé.</td></tr>
                <?php else: ?>
                    <?php foreach ($staff as $u): ?>
                        <tr>
                            <td>
                                <span style="font-weight:600;"><?php echo htmlspecialchars($u['prenom'] . ' ' . $u['nom']); ?></span>
                            </td>
                            <td><?php echo htmlspecialchars($u['email']); ?></td>
                            <td>
                                <span class="badge <?php echo $u['role'] === 'RH' ? 'badge-present' : 'badge-attente'; ?>">
                                    <?php echo $u['role'] === 'RH' ? '<i class="fas fa-tie"></i> Responsable RH' : '<i class="fas fa-chalkboard-teacher"></i> Encadrant'; ?>
                                </span>
                            </td>
                            <td>
                                <div style="display:flex;gap:.75rem;">
                                    <a href="<?php echo BASE_URL; ?>index.php?page=rh&action=editStaff&id=<?php echo $u['id_user']; ?>" class="btn-action btn-action-edit" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Confirmez-vous la suppression de ce compte ? (Si c\'est le vôtre, vous serez déconnecté)');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id_user" value="<?php echo $u['id_user']; ?>">
                                        <button type="submit" class="btn-action btn-action-danger" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Ajout Personnel -->
<div id="addStaffModal" class="modal-overlay">
    <div class="modal card">
        <div class="modal-header pb-0 border-0" style="display:flex; justify-content:space-between; align-items:center;">
            <h3 style="margin:0; font-size:1.25rem;"><i class="fas fa-user-plus" style="color:var(--primary);margin-right:.5rem;"></i>Nouveau Membre</h3>
            <button type="button" class="btn-icon" onclick="document.getElementById('addStaffModal').style.display='none'" style="background:none;border:none;font-size:1.25rem;color:var(--text-muted);cursor:pointer;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <form method="POST">
                <input type="hidden" name="action" value="add">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label>Prénom <span class="text-danger">*</span></label>
                        <input type="text" name="prenom" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Nom <span class="text-danger">*</span></label>
                        <input type="text" name="nom" class="form-control" required>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Mot de passe <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Rôle <span class="text-danger">*</span></label>
                    <select name="role" class="form-control" required>
                        <option value="">Sélectionner un rôle</option>
                        <option value="Encadrant">Encadrant (Responsable Technique)</option>
                        <option value="RH">Responsable RH (Administrateur)</option>
                    </select>
                </div>

                <div style="display:flex;justify-content:flex-end;gap:.5rem;margin-top:1.5rem;">
                    <button type="button" class="btn btn-outline" onclick="document.getElementById('addStaffModal').style.display='none'">Annuler</button>
                    <button type="submit" class="btn btn-primary">Créer le compte</button>
                </div>
            </form>
        </div>
    </div>
</div>
