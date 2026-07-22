<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(isset($pageTitle) ? $pageTitle : 'GestionStage'); ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/layout.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/components.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/vendor/fontawesome/css/all.min.css">
    <?php
    // Chargement automatique du CSS spécifique à la section
    $currentPage = isset($_GET['page']) ? $_GET['page'] : '';
    $sectionCssMap = [
        'rh'        => 'pages/rh/rh.css',
        'stagiaire' => 'app/Views/stagiaire/stagiaire.css',
        'encadrant' => 'app/Views/encadrant/encadrant.css',
    ];
    if (isset($sectionCssMap[$currentPage])) {
        echo '<link rel="stylesheet" href="' . BASE_URL . $sectionCssMap[$currentPage] . '">';
    }
    ?>
</head>
<body>

<div class="app-wrapper">

    <!-- Overlay mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <!-- Branding supprimé selon demande -->

        <div class="sidebar-user-container">
            <div class="user-top-actions">
                <div class="avatar shadow-sm">
                    <?php
                    $initials = strtoupper(
                        substr(isset($_SESSION['prenom']) ? $_SESSION['prenom'] : 'U', 0, 1) .
                        substr(isset($_SESSION['nom']) ? $_SESSION['nom'] : '', 0, 1)
                    );
                    echo $initials;
                    ?>
                </div>
                <!-- Déconnexion déplacée dans la Topbar -->
            </div>
            
            <div class="sidebar-user-details">
                <div class="user-name"><?php echo htmlspecialchars((isset($_SESSION['prenom']) ? $_SESSION['prenom'] : '') . ' ' . (isset($_SESSION['nom']) ? $_SESSION['nom'] : '')); ?></div>
                <div class="user-role-pill">
                    <?php
                    $role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
                    $roleEmojis = ['RH' => '👔', 'Encadrant' => '👨‍🏫', 'Stagiaire' => '🎓'];
                    $emoji = isset($roleEmojis[$role]) ? $roleEmojis[$role] : '';
                    echo $emoji . ' ' . $role;
                    ?>
                </div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <?php
            $role          = isset($_SESSION['role']) ? $_SESSION['role'] : '';
            $currentPage   = isset($_GET['page']) ? $_GET['page'] : '';
            $currentAction = isset($_GET['action']) ? $_GET['action'] : '';

            function renderNavItem($label, $icon, $page, $action, $badge = null) {
                $curPage   = isset($_GET['page'])   ? $_GET['page']   : '';
                $curAction = isset($_GET['action']) ? $_GET['action'] : '';
                $isActive  = ($curPage === $page && $curAction === $action) ? 'active' : '';
                $url       = BASE_URL . 'index.php?page=' . $page . '&action=' . $action;
                $badgeHtml = $badge ? "<span class='badge-count'>" . $badge . "</span>" : '';
                return "<a href='" . $url . "' class='nav-item " . $isActive . "'>
                    <span class='nav-icon'><i class='" . $icon . "'></i></span>
                    " . $label . "
                    " . $badgeHtml . "
                </a>";
            }

            if ($role === 'Stagiaire') {
                echo renderNavItem('Tableau de bord',   'fas fa-home',              'stagiaire', 'dashboard');
                echo renderNavItem('Mes absences',      'fas fa-calendar-xmark',    'stagiaire', 'absences');
                echo renderNavItem('Historique',        'fas fa-clock-rotate-left', 'stagiaire', 'history');
            } elseif ($role === 'Encadrant') {
                echo renderNavItem('Mes stagiaires',    'fas fa-users',             'encadrant', 'dashboard');
                echo renderNavItem('Valider absences',  'fas fa-clipboard-check',   'encadrant', 'validateAbsences');
            } elseif ($role === 'RH') {
                echo renderNavItem('Vue globale',      'fas fa-chart-line',        'rh', 'dashboard');
                echo renderNavItem('Stagiaires',        'fas fa-user-graduate',     'rh', 'manageStagiaires');
                echo renderNavItem('Personnel',         'fas fa-id-badge',          'rh', 'manageStaff');
                echo renderNavItem('Rapports',          'fas fa-file-alt',          'rh', 'reports');
                echo renderNavItem('Paramètres',        'fas fa-cog',                'rh', 'settings');
            }
            ?>
        </nav>

        <!-- Footer déconnexion déplacé en haut -->
    </aside>

    <!-- MAIN -->
    <div class="main">
        <header class="topbar">
            <button class="hamburger" id="hamburgerBtn" aria-label="Menu">
                <i class="fas fa-bars"></i>
            </button>
            <span class="topbar-title"><?php echo htmlspecialchars(isset($pageTitle) ? $pageTitle : 'Dashboard'); ?></span>
            
            <div class="topbar-right">
                <?php
                // Traitement des notifications
                $unreadNotifs = [];
                if (isset($_SESSION['user_id'])) {
                    require_once ROOT_PATH . '/app/Models/NotificationModel.php';
                    $notifModel = new NotificationModel();
                    $unreadNotifs = $notifModel->getUnread($_SESSION['user_id'], $_SESSION['role']);

                    // Génération directe de la notification de retard avant pointage
                    if ($_SESSION['role'] === 'Stagiaire') {
                        require_once ROOT_PATH . '/app/Models/PointageModel.php';
                        $pm = new PointageModel();
                        $pointageToday = $pm->getToday($_SESSION['user_id']);
                        
                        $heureActuelle = date('H:i:s');
                        $heureEntree = defined('HEURE_ENTREE_STAGIAIRE') ? HEURE_ENTREE_STAGIAIRE : '08:00:00';
                        $heureLimite = date('H:i:s', strtotime($heureEntree . ' +15 minutes'));
                        
                        if (!$pointageToday && $heureActuelle > $heureLimite) {
                            array_unshift($unreadNotifs, [
                                'type' => 'Retard',
                                'message' => 'Vous êtes en retard ! Veuillez pointer immédiatement.',
                                'date_creation' => date('Y-m-d H:i:s')
                            ]);
                        }
                    }
                }
                $notifCount = count($unreadNotifs);
                ?>
                <!-- Cloche de notification (Masquée pour le RH) -->
                <?php if ($_SESSION['role'] !== 'RH'): ?>
                <div class="notif-wrapper" style="position: relative;">
                    <button id="notifBtn" class="notif-btn">
                        <i class="fas fa-bell"></i>
                        <?php if ($notifCount > 0): ?>
                            <span class="notif-badge"><?php echo $notifCount; ?></span>
                        <?php endif; ?>
                    </button>
                    
                    <div id="notifDropdown" class="notif-dropdown">
                        <div class="notif-header">
                            <h4>Notifications</h4>
                            <?php if ($notifCount > 0): ?>
                                <span class="notif-count-text"><?php echo $notifCount; ?> nouvelle(s)</span>
                            <?php endif; ?>
                        </div>
                        <div class="notif-body">
                            <?php if ($notifCount > 0): ?>
                                <?php foreach ($unreadNotifs as $n): ?>
                                    <div class="notification-item <?php echo ($n['type'] === 'Retard') ? 'retard' : ''; ?>">
                                        <div class="notification-icon">
                                            <i class="fas <?php echo ($n['type'] === 'Retard') ? 'fa-clock' : 'fa-bell'; ?>"></i>
                                        </div>
                                        <div class="notification-content">
                                            <div class="notification-message"><?php echo htmlspecialchars($n['message']); ?></div>
                                            <div class="notification-time">Maintenant</div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div style="padding: 1.5rem 1rem; text-align: center; color: var(--text-muted); font-size: 0.85rem;">
                                    <i class="fas fa-check-circle" style="font-size: 2rem; color: #10b981; margin-bottom: 0.5rem; opacity: 0.5;"></i><br>
                                    Aucune notification
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php if ($notifCount > 0): ?>
                        <div class="notif-footer">
                            <a href="<?php echo BASE_URL; ?>index.php?page=auth&action=clearNotifications">Tout marquer comme lu</a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <a href="<?php echo BASE_URL; ?>index.php?page=auth&action=logout" class="topbar-logout" title="Déconnexion">
                    <i class="fas fa-power-off"></i>
                    <span>Déconnexion</span>
                </a>
            </div>
        </header>

        <div id="global-loader">
            <div class="text-center">
                <div class="spinner"></div>
                <p style="margin-top: 1rem; color: var(--primary); font-weight: 600;">Traitement en cours...</p>
            </div>
        </div>

        <main class="page-content fadeIn">


            <?php if (isset($_SESSION['flash'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-circle-check"></i>
                    <?php echo htmlspecialchars($_SESSION['flash']); ?>
                </div>
                <?php unset($_SESSION['flash']); ?>
            <?php endif; ?>

            <?php echo $content; ?>
        </main>

        <!-- FOOTER UNIFIÉ -->
        <footer class="app-footer">
            <div class="footer-content">
                <div class="footer-left">
                    <strong>GestionStage</strong> &copy; <?php echo date('Y'); ?>
                </div>
                <div class="footer-center">
                    <span class="footer-contact"><i class="fas fa-envelope"></i> ousman@gmail.com</span>
                    <span class="footer-contact"><i class="fas fa-phone"></i> +237 621 780 838</span>
                </div>
                <!-- <div class="footer-right">
                    <a href="https://www.site-entreprise.com" target="_blank" class="footer-link">
                        <i class="fas fa-globe"></i> www.site-entreprise.com
                    </a>
                </div> -->
            </div>
        </footer>
    </div>

</div>

<script src="<?php echo BASE_URL; ?>assets/js/app.js"></script>


</body>
</html>
