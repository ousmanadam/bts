<?php
// includes/auth_session.php
session_start();

function check_auth($required_role = null) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /anti/login.php");
        exit();
    }

    if ($required_role && $_SESSION['role'] !== $required_role) {
        // Redirection si mauvais rôle (ou page 403)
        // Pour l'instant on redirige vers le login pour simplifier
        header("Location: /anti/login.php");
        exit();
    }
}
?>
