<?php
$pageTitle = 'Mon tableau de bord';

function getBadgeClass($statut) {
    if ($statut === 'Présent')   return 'badge-present';
    if ($statut === 'Absent')    return 'badge-absent';
    if ($statut === 'En retard') return 'badge-retard';
    return 'badge-attente';
}
?>

<?php if (!empty($message)): ?>
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="section-header">
    <div>
    </div>
    <?php
    $statut = isset($pointage['statut_journalier']) ? $pointage['statut_journalier'] : null;
    $badgeClass = getBadgeClass($statut);
    ?>
    <span class="badge <?php echo $badgeClass; ?>" style="font-size:.85rem;padding:.4rem 1rem;">
        <?php echo $statut ? $statut : 'Non pointé'; ?>
    </span>
</div>

<!-- Actions de pointage compactes -->
<div class="pointage-row mb-4">
    <!-- Arrivée -->
    <div class="pointage-pill <?php echo ($pointage && $pointage['heure_arrivee']) ? 'is-done' : ''; ?>">
        <?php if ($pointage && $pointage['heure_arrivee']): ?>
            <div class="pill-content">
                <i class="fas fa-sign-in-alt"></i>
                <span>Arrivée à <?php echo substr($pointage['heure_arrivee'], 0, 5); ?></span>
            </div>
        <?php else: ?>
            <form method="POST">
                <input type="hidden" name="type" value="arrivee">
                <button type="submit" class="btn-pill-action success">
                    <i class="fas fa-hand-pointer"></i> Pointer l'arrivée
                </button>
            </form>
        <?php endif; ?>
    </div>

    <!-- Départ -->
    <div class="pointage-pill <?php echo ($pointage && isset($pointage['heure_depart']) && $pointage['heure_depart']) ? 'is-done-danger' : ''; ?>">
        <?php 
        $now = date('H:i:s');
        $earliestAllowed = date('H:i:s', strtotime($officialExit . ' -15 minutes'));
        ?>
        <?php if ($pointage && isset($pointage['heure_depart']) && $pointage['heure_depart']): ?>
            <div class="pill-content">
                <i class="fas fa-sign-out-alt"></i>
                <span>Départ à <?php echo substr($pointage['heure_depart'], 0, 5); ?></span>
            </div>
        <?php elseif ($pointage && $pointage['heure_arrivee']): ?>
            <?php if ($now >= $earliestAllowed): ?>
                <form method="POST">
                    <input type="hidden" name="type" value="depart">
                    <button type="submit" class="btn-pill-action danger">
                        <i class="fas fa-hand-pointer"></i> Pointer le départ
                    </button>
                </form>
            <?php else: ?>
                <div class="pill-content disabled" title="Pointage possible 15 min avant l'heure officielle">
                    <i class="fas fa-lock"></i>
                    <span>Sortie dès <?php echo substr($earliestAllowed, 0, 5); ?></span>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="pill-content disabled">
                <i class="fas fa-info-circle"></i>
                <span>Pointez l'arrivée d'abord</span>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Accès rapides -->
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-bolt" style="margin-right:.5rem;color:var(--primary)"></i>Accès rapides</span>
    </div>
    <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
    <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
        <a href="<?php echo BASE_URL; ?>index.php?page=stagiaire&action=absences" class="btn btn-outline" style="flex: 1; min-width: 200px;">
            <i class="fas fa-calendar-xmark"></i> Demande d'absence
        </a>
        <a href="<?php echo BASE_URL; ?>index.php?page=stagiaire&action=history" class="btn btn-outline" style="flex: 1; min-width: 200px;">
            <i class="fas fa-clock-rotate-left"></i> Mon historique
        </a>
    </div>
</div>

<!-- Formulaire demande d'absence caché -->
<div id="absenceFormContainer" class="card mt-4 fadeIn" style="display: none; border-top: 4px solid var(--primary);">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-paper-plane" style="color:var(--primary);margin-right:.5rem;"></i>Nouvelle demande d'absence</span>
    </div>
    <form method="POST" style="margin-top: 1rem;">
        <input type="hidden" name="type" value="absence">
        <div class="form-grid">
            <div class="form-group">
                <label>Date de début</label>
                <input type="date" name="date_debut" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="form-group">
                <label>Date de fin</label>
                <input type="date" name="date_fin" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="form-group full">
                <label>Motif de l'absence</label>
                <textarea name="motif" class="form-control" rows="3" required placeholder="Expliquez brièvement la raison..."></textarea>
            </div>
        </div>
        <div style="margin-top: 1.5rem; display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">Envoyer la demande</button>
            <button type="button" id="btnCancelAbsence" class="btn btn-outline">Annuler</button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnToggle = document.getElementById('btnToggleAbsence');
    const container = document.getElementById('absenceFormContainer');

    if (btnToggle && container) {
        btnToggle.addEventListener('click', function() {
            container.style.display = (container.style.display === 'none') ? 'block' : 'none';
            if (container.style.display === 'block') {
                container.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    }

    // Cancellation handled by clicking toggle again or page reload
});
</script>
