<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(isset($pageTitle) ? $pageTitle : 'GestionStage'); ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/components.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>app/Views/auth/auth.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/vendor/fontawesome/css/all.min.css">
</head>
<body>

<div class="auth-page">
    <div class="auth-card fadeIn">
        <div class="auth-logo">
            <div class="logo-icon">&#127891;</div>
            <h1>GestionStage</h1>
            <p>Système de Gestion des Stagiaires</p>
        </div>

        <?php echo $content; ?>
    </div>
</div>

</body>
</html>
