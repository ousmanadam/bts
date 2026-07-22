<?php $pageTitle = 'Rapports'; ?>

<div class="section-header">
    <div>
    </div>
</div>


<!-- Barre de recherche & Stats alignées -->
<!-- Barre de recherche & Stats alignées -->
<form method="GET" action="<?php echo BASE_URL; ?>index.php" class="search-stats-row no-print">
    <input type="hidden" name="page" value="rh">
    <input type="hidden" name="action" value="reports">
    <div class="search-group">
        <i class="fas fa-search search-icon"></i>
        <input type="text" id="liveSearchReports" name="search" class="form-control" placeholder="Rechercher par nom, email, filière..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
        <button type="submit" class="btn btn-primary">Filtrer</button>
    </div>
    
    <div class="stats-mini">
        <div class="stat-badge-premium">
            <i class="fas fa-user-graduate"></i>
            <span><?php echo count($stagiaires); ?> stagiaire(s)</span>
        </div>
    </div>
</form>

<!-- Sélection du stagiaire -->
<div class="card mb-3 no-print">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-search" style="color:var(--primary);margin-right:.5rem;"></i>Sélectionner un stagiaire</span>
    </div>
    <form method="GET" action="<?php echo BASE_URL; ?>index.php">
        <input type="hidden" name="page" value="rh">
        <input type="hidden" name="action" value="reports">
        <div style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="flex:1;min-width:200px;margin-bottom:0;">
                <label><i class="fas fa-user-graduate"></i> Stagiaire</label>
                <select name="id_stagiaire" class="form-control" required>
                    <option value="">-- Choisir un stagiaire --</option>
                    <?php foreach ($stagiaires as $s): ?>
                        <option value="<?php echo $s['id_user']; ?>"
                            <?php echo (isset($selectedId) && $selectedId == $s['id_user']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($s['prenom'] . ' ' . $s['nom'] . ' - ' . (isset($s['filiere']) ? $s['filiere'] : '')); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="height:42px;">
                <i class="fas fa-file-alt"></i> Produire rapport
            </button>
        </div>
    </form>
</div>

<?php if (isset($rapport)): ?>
<!-- ===== RAPPORT INDIVIDUEL (imprimable) ===== -->
<div id="rapport-print" class="card">

    <!-- En-tête rapport -->
    <div style="text-align:center;padding:1.5rem 1rem;border-bottom:2px solid var(--primary);">
        <h2 style="color:var(--primary);margin-bottom:.25rem;">BILAN DE PRÉSENCE</h2>
        <p class="text-muted">Extrait généré le <?php echo date('d/m/Y'); ?></p>
    </div>

    <!-- Infos stagiaire -->
    <div style="padding:1.5rem; border-bottom:1px solid var(--border);">
        <div class="form-grid">
            <div>
                <strong>Stagiaire :</strong>
                <span><?php echo htmlspecialchars($rapport['prenom'] . ' ' . $rapport['nom']); ?></span>
            </div>
            <div>
                <strong>Filière :</strong>
                <span><?php echo htmlspecialchars(isset($rapport['filiere']) ? $rapport['filiere'] : '-'); ?></span>
            </div>
            <div>
                <strong>Période :</strong>
                <span>
                    <?php
                    $debut = isset($rapport['date_debut']) && $rapport['date_debut'] ? date('d/m/Y', strtotime($rapport['date_debut'])) : '-';
                    $fin   = isset($rapport['date_fin']) && $rapport['date_fin']   ? date('d/m/Y', strtotime($rapport['date_fin']))   : '-';
                    echo $debut . ' au ' . $fin;
                    ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Stats Modern Squares -->
    <div style="padding:1.5rem;">
        <div class="stat-squares">
            <!-- Présents -->
            <div class="stat-square sq-presence">
                <span class="sq-label">Jours Présents</span>
                <span class="sq-value"><?php echo $rapport['jours_present']; ?></span>
            </div>

            <!-- Absents -->
            <div class="stat-square sq-absence">
                <span class="sq-label">Jours Absents</span>
                <span class="sq-value"><?php echo $rapport['jours_absent']; ?></span>
            </div>
            
            <!-- Taux Présence -->
            <div class="stat-square sq-presence">
                <span class="sq-label">Taux Présence</span>
                <span class="sq-value"><?php echo $rapport['taux_presence']; ?>%</span>
            </div>

            <!-- Taux Absence -->
            <div class="stat-square sq-absence">
                <span class="sq-label">Taux Absence</span>
                <span class="sq-value"><?php echo $rapport['taux_absence']; ?>%</span>
            </div>
        </div>


    </div>

</div>

<!-- Bouton Imprimer -->
<div style="text-align:center;margin-top:1.5rem;" class="no-print">
    <button onclick="window.print();" class="btn btn-primary btn-lg">
        <i class="fas fa-print"></i> Imprimer le Bilan
    </button>
</div>

<?php endif; ?>
