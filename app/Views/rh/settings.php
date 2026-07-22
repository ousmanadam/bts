<div class="card fadeIn">
    <div class="section-header">
        <div>
            <h2><i class="fas fa-cog" style="margin-right: 0.5rem; color: var(--primary);"></i> Paramètres</h2>
        </div>
    </div>

    <?php if (isset($message) && $message): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>index.php?page=rh&action=saveSettings" method="POST" class="mt-4" data-ajax="true">
        <div class="form-grid">
            <div class="form-group">
                <label for="heure_entree">Heure d'Entrée Officielle</label>
                <input type="time" name="heure_entree" id="heure_entree" class="form-control" value="<?= substr($heure_entree, 0, 5) ?>" required>
            </div>

            <div class="form-group">
                <label for="heure_sortie">Heure de Sortie Officielle</label>
                <input type="time" name="heure_sortie" id="heure_sortie" class="form-control" value="<?= substr($heure_sortie, 0, 5) ?>" required>
            </div>
        </div>

        <div class="mt-4 pt-4 border-top">
            <div class="days-selector">
                <?php 
                $days = [
                    1 => 'Lundi', 2 => 'Mardi', 3 => 'Mercredi', 
                    4 => 'Jeudi', 5 => 'Vendredi', 6 => 'Samedi', 7 => 'Dimanche'
                ];
                $weekend_array = explode(',', $weekend_days);
                foreach ($days as $num => $label): 
                    $checked = in_array($num, $weekend_array) ? 'checked' : '';
                ?>
                    <label class="day-checkbox">
                        <input type="checkbox" name="weekend_days[]" value="<?= $num ?>" <?= $checked ?>>
                        <span class="day-label"><?= $label ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Enregistrer les modifications
            </button>
        </div>
    </form>
</div>

<style>
.border-top {
    border-top: 1px solid var(--border);
}
.days-selector {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap: 1rem;
}
.day-checkbox {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    background: #f8fafc;
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    cursor: pointer;
    transition: all 0.2s ease;
}
.day-checkbox:hover {
    background: #f1f5f9;
}
.day-checkbox input[type="checkbox"] {
    width: 18px;
    height: 18px;
    accent-color: var(--primary);
}
.day-label {
    font-size: 0.95rem;
    color: var(--text-dark);
}
.day-checkbox:has(input:checked) {
    background: #eff6ff;
    border-color: var(--primary);
}
</style>
