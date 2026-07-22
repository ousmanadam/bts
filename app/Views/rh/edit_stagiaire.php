<?php $pageTitle = 'Modifier un Stagiaire'; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="section-header">
    <div>
    </div>
    <a href="<?php echo BASE_URL; ?>index.php?page=rh&action=manageStagiaires" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
</div>

<div class="card">
    <form method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label>Nom *</label>
                <input type="text" name="nom" class="form-control" required
                       value="<?php echo htmlspecialchars(isset($stagiaire['nom']) ? $stagiaire['nom'] : ''); ?>">
            </div>
            <div class="form-group">
                <label>Prénom *</label>
                <input type="text" name="prenom" class="form-control" required
                       value="<?php echo htmlspecialchars(isset($stagiaire['prenom']) ? $stagiaire['prenom'] : ''); ?>">
            </div>
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" class="form-control" required
                       value="<?php echo htmlspecialchars(isset($stagiaire['email']) ? $stagiaire['email'] : ''); ?>">
            </div>
            <div class="form-group">
                <label>Filière</label>
                <input type="text" name="filiere" class="form-control"
                       value="<?php echo htmlspecialchars(isset($stagiaire['filiere']) ? $stagiaire['filiere'] : ''); ?>">
            </div>
            <div class="form-group">
                <label>Encadrant</label>
                <select name="id_encadrant" class="form-control">
                    <?php foreach ($encadrants as $e): ?>
                        <option value="<?php echo $e['id_user']; ?>"
                            <?php echo (isset($stagiaire['id_encadrant']) && $stagiaire['id_encadrant'] == $e['id_user']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($e['nom'] . ' ' . $e['prenom']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Statut</label>
                <select name="status_general" class="form-control">
                    <?php
                    $statuts = ['Actif', 'Terminé', 'Interrompu'];
                    $currentStatus = isset($stagiaire['status_general']) ? $stagiaire['status_general'] : 'Actif';
                    foreach ($statuts as $s):
                    ?>
                        <option <?php echo ($currentStatus === $s) ? 'selected' : ''; ?>><?php echo $s; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Date début</label>
                <input type="date" name="date_debut" class="form-control"
                       value="<?php echo htmlspecialchars(isset($stagiaire['date_debut']) ? $stagiaire['date_debut'] : ''); ?>">
            </div>
            <div class="form-group">
                <label>Date fin</label>
                <input type="date" name="date_fin" class="form-control"
                       value="<?php echo htmlspecialchars(isset($stagiaire['date_fin']) ? $stagiaire['date_fin'] : ''); ?>">
            </div>
        </div>
        <div style="display:flex;gap:.75rem;margin-top:1rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Enregistrer
            </button>
            <a href="<?php echo BASE_URL; ?>index.php?page=rh&action=manageStagiaires" class="btn btn-outline">
                Annuler
            </a>
        </div>
    </form>
</div>
