<?php $pageTitle = "Modifier le membre : " . htmlspecialchars($staffData['prenom'] . ' ' . $staffData['nom']); ?>

<div class="section-header"></div>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
        <span class="card-title">
            <i class="fas fa-user-edit" style="color:var(--primary);margin-right:.5rem;"></i>
            Informations du Profil
        </span>
        <a href="<?php echo BASE_URL; ?>index.php?page=rh&action=manageStaff" class="btn btn-outline" style="padding:0.4rem 0.8rem;">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger" style="margin: 1rem;"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="card-body">
        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Prénom <span class="text-danger">*</span></label>
                    <input type="text" name="prenom" class="form-control" value="<?php echo htmlspecialchars($staffData['prenom']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Nom <span class="text-danger">*</span></label>
                    <input type="text" name="nom" class="form-control" value="<?php echo htmlspecialchars($staffData['nom']); ?>" required>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($staffData['email']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Nouveau Mot de passe</label>
                    <input type="password" name="password" class="form-control" placeholder="Laissez vide pour ne pas modifier">
                </div>
            </div>

            <div class="form-group">
                <label>Rôle</label>
                <div class="form-control" style="background:#f9fafb;cursor:not-allowed;">
                    <?php echo htmlspecialchars($staffData['role'] === 'RH' ? 'Responsable RH (Administrateur)' : 'Encadrant (Responsable Technique)'); ?>
                </div>
                <small class="text-muted">Le rôle d'un membre existant ne peut pas être modifié. Supprimez et recréez le compte si nécessaire.</small>
            </div>

            <div style="margin-top: 2rem; display: flex; justify-content: flex-end; gap: 1rem;">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-save"></i> Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</div>
