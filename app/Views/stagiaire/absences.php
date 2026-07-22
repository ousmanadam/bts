<?php
$pageTitle = 'Mes Absences';

function getAbsBadgeClass($statut) {
    if ($statut === 'Validée')  return 'badge-validee';
    if ($statut === 'Refusée')  return 'badge-refusee';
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
    <button id="toggleAbsenceForm" class="btn btn-primary">
        <i class="fas fa-plus-circle"></i> Nouvelle demande
    </button>
</div>

<!-- Formulaire demande (Caché par défaut) -->
<div id="absenceFormCard" class="card mb-4 fadeIn" style="display: none; border-top: 4px solid var(--primary);">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-pen-fancy" style="color:var(--primary);margin-right:.5rem;"></i>Remplir le formulaire</span>
    </div>
    <form method="POST" style="margin-top: 1rem;">
        <div class="form-grid">
            <div class="form-group">
                <label for="date_debut"><i class="fas fa-calendar-alt"></i> Date de début</label>
                <input type="date" name="date_debut" id="date_debut" class="form-control"
                       required min="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="form-group">
                <label for="date_fin"><i class="fas fa-calendar-check"></i> Date de fin</label>
                <input type="date" name="date_fin" id="date_fin" class="form-control"
                       required min="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="form-group" style="grid-column: span 2;">
                <label for="motif"><i class="fas fa-pen-to-square"></i> Motif</label>
                <textarea name="motif" id="motif" class="form-control" rows="3"
                          required placeholder="Décrivez la raison de votre absence..."></textarea>
            </div>
        </div>
        <button type="submit" class="btn btn-primary" id="submitAbsenceBtn">
            <i class="fas fa-paper-plane"></i> <span id="btnText">Soumettre la demande</span>
        </button>
    </form>
</div>

<!-- Historique -->
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-list" style="color:var(--primary);margin-right:.5rem;"></i>Historique des demandes</span>
        <span class="badge badge-attente"><?php echo count($absences); ?> demande(s)</span>
    </div>

    <?php if (count($absences) > 0): ?>
        <div class="table-wrapper">
            <table class="table-responsive">
                <thead>
                    <tr>
                        <th>Période</th>
                        <th>Motif</th>
                        <th>Encadrant</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($absences as $abs):
                        $statut = $abs['statut_validation'];
                        $badgeClass = getAbsBadgeClass($statut);
                    ?>
                    <tr>
                        <td data-label="Période">
                            <div style="font-weight:600;">Du <?php echo date('d/m/Y', strtotime($abs['date_debut'])); ?></div>
                            <div class="text-muted" style="font-size:0.85rem;">Au <?php echo date('d/m/Y', strtotime($abs['date_fin'])); ?></div>
                        </td>
                        <td data-label="Motif"><?php echo htmlspecialchars($abs['motif']); ?></td>
                        <td data-label="Encadrant">
                            <?php echo htmlspecialchars((isset($abs['encadrant_prenom']) ? $abs['encadrant_prenom'] : '') . ' ' . (isset($abs['encadrant_nom']) ? $abs['encadrant_nom'] : '')); ?>
                        </td>
                        <td data-label="Statut"><span class="badge <?php echo $badgeClass; ?>"><?php echo $statut; ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div style="text-align:center;padding:2rem;color:var(--text-muted);">
            <i class="fas fa-inbox" style="font-size:2rem;margin-bottom:.75rem;display:block;"></i>
            Aucune demande d'absence enregistrée
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnToggle = document.getElementById('toggleAbsenceForm');
    const formCard = document.getElementById('absenceFormCard');

    if (btnToggle && formCard) {
        btnToggle.addEventListener('click', function() {
            const isHidden = (formCard.style.display === 'none');
            formCard.style.display = isHidden ? 'block' : 'none';
            
            if (isHidden) {
                formCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
            
            btnToggle.innerHTML = isHidden ? 
                '<i class="fas fa-times"></i> Annuler la demande' : 
                '<i class="fas fa-plus-circle"></i> Nouvelle demande';
            
            btnToggle.classList.toggle('btn-primary', !isHidden);
            btnToggle.classList.toggle('btn-outline', isHidden);
        });
    }

    // Protection contre les clics multiples
    const absenceForm = formCard.querySelector('form');
    if (absenceForm) {
        absenceForm.addEventListener('submit', function() {
            const btn = document.getElementById('submitAbsenceBtn');
            const txt = document.getElementById('btnText');
            if (btn) {
                btn.disabled = true;
                btn.style.opacity = '0.7';
                btn.style.cursor = 'not-allowed';
                if (txt) txt.textContent = 'Envoi en cours...';
                // Ajouter un spinner icon
                btn.querySelector('i').className = 'fas fa-spinner fa-spin';
            }
        });
    }
});
</script>
