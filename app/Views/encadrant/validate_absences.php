<?php
$pageTitle = 'Validation des Absences';

function getValBadgeClass($statut) {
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
</div>

<div class="card">
    <?php if (count($absences) > 0): ?>
        <div class="table-wrapper">
            <table class="table-responsive">
                <thead>
                    <tr>
                        <th>Stagiaire</th>
                        <th>Filière</th>
                        <th style="min-width: 120px;">Période</th>
                        <th>Motif</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($absences as $abs):
                        $statut = $abs['statut_validation'];
                        $badgeClass = getValBadgeClass($statut);
                    ?>
                    <tr>
                        <td data-label="Stagiaire">
                            <strong><?php echo htmlspecialchars($abs['prenom'] . ' ' . $abs['nom']); ?></strong>
                        </td>
                        <td data-label="Filière"><?php echo htmlspecialchars(isset($abs['filiere']) ? $abs['filiere'] : '-'); ?></td>
                        <td data-label="Période">
                            <div style="font-weight:600;">Du <?php echo date('d/m/Y', strtotime($abs['date_debut'])); ?></div>
                            <div class="text-muted" style="font-size:0.85rem;">Au <?php echo date('d/m/Y', strtotime($abs['date_fin'])); ?></div>
                        </td>
                        <td data-label="Motif" style="max-width:200px;">
                            <?php echo htmlspecialchars(substr($abs['motif'], 0, 60)) . (strlen($abs['motif']) > 60 ? '...' : ''); ?>
                        </td>
                        <td data-label="Statut"><span class="badge <?php echo $badgeClass; ?>"><?php echo $statut; ?></span></td>
                        <td data-label="Action">
                            <?php if ($statut === 'En attente'): ?>
                                <div style="display:flex;gap:.4rem;flex-wrap:wrap;">
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="id_absence" value="<?php echo $abs['id_absence']; ?>">
                                        <input type="hidden" name="statut" value="Validée">
                                        <button type="submit" class="btn btn-success btn-sm">
                                            <i class="fas fa-check"></i> Valider
                                        </button>
                                    </form>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="id_absence" value="<?php echo $abs['id_absence']; ?>">
                                        <input type="hidden" name="statut" value="Refusée">
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-times"></i> Refuser
                                        </button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <span class="text-muted" style="font-size:.8rem;">Traitée</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div style="text-align:center;padding:2rem;color:var(--text-muted);">
            <i class="fas fa-clipboard-check" style="font-size:2rem;margin-bottom:.75rem;display:block;"></i>
            Aucune demande d'absence
        </div>
    <?php endif; ?>
</div>
