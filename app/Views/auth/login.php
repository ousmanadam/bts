<?php
// app/Views/auth/login.php
?>

<form action="" method="POST">
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <i class="fas fa-circle-exclamation"></i>
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <div class="form-group">
        <label for="role"><i class="fas fa-user-shield" style="margin-right:.4rem;color:var(--primary)"></i>Votre Rôle</label>
        <select name="role" id="role" class="form-control" required>
            <option value="" disabled selected> Sélectionnez votre rôle </option>
            <option value="Stagiaire">🎓 Stagiaire</option>
            <option value="Encadrant">👨‍🏫 Encadrant</option>
            <option value="RH">👔 Responsable RH</option>
        </select>
    </div>

    <div class="form-group">
        <label for="email"><i class="fas fa-envelope" style="margin-right:.4rem;color:var(--primary)"></i>Email</label>
        <input type="email" name="email" id="email" class="form-control"
               required placeholder="votre@email.com" autocomplete="email">
    </div>


    <div class="form-group">
        <label for="password"><i class="fas fa-lock" style="margin-right:.4rem;color:var(--primary)"></i>Mot de passe</label>
        <input type="password" name="password" id="password" class="form-control"
               required placeholder="Votre mot de passe" autocomplete="current-password">
    </div>

    <button type="submit" class="btn btn-primary btn-lg btn-block" style="margin-top:1.5rem;">
        <i class="fas fa-right-to-bracket"></i>
        Se connecter
    </button>
</form>
