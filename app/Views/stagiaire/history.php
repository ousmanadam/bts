<?php
$pageTitle = 'Mon Historique';

function getHistBadgeClass($statut) {
    if ($statut === 'Présent')   return 'badge-present';
    if ($statut === 'Absent')    return 'badge-absent';
    if ($statut === 'En retard') return 'badge-retard';
    return 'badge-attente';
}
?>

<div class="section-header">
    <div>
    </div>
</div>

<div class="card">
    <?php if (count($historique) > 0): ?>
        <div class="table-wrapper">
            <table class="table-responsive">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Arrivée</th>
                        <th>Départ</th>
                        <th>Durée</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($historique as $p):
                        $statut = $p['statut_journalier'];
                        $badgeClass = getHistBadgeClass($statut);

                        $duree = '-';
                        if ($p['heure_arrivee'] && $p['heure_depart']) {
                            $diff = strtotime($p['heure_depart']) - strtotime($p['heure_arrivee']);
                            $h = floor($diff / 3600);
                            $m = floor(($diff % 3600) / 60);
                            $duree = $h . "h" . sprintf('%02d', $m);
                        }

                        // Style spécifique pour les lignes d'absence
                        $rowStyle = ($statut === 'Absent') ? 'background-color: #fef2f2;' : '';
                    ?>
                    <tr style="<?php echo $rowStyle; ?>">
                        <td data-label="Date"><strong><?php echo date('d/m/Y', strtotime($p['date_pointage'])); ?></strong></td>
                        <td data-label="Arrivée"><?php echo $p['heure_arrivee'] ? substr($p['heure_arrivee'], 0, 5) : '-'; ?></td>
                        <td data-label="Départ"><?php echo $p['heure_depart'] ? substr($p['heure_depart'], 0, 5) : '-'; ?></td>
                        <td data-label="Durée"><?php echo $duree; ?></td>
                        <td data-label="Statut"><span class="badge <?php echo $badgeClass; ?>"><?php echo $statut; ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div style="text-align:center;padding:2rem;color:var(--text-muted);">
            <i class="fas fa-calendar-days" style="font-size:2rem;margin-bottom:.75rem;display:block;"></i>
            Aucun pointage enregistré
        </div>
    <?php endif; ?>
</div>
