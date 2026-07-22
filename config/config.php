<?php
// config/config.php

define('DB_HOST', 'localhost');
define('DB_NAME', 'anti');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('BASE_URL', '/anti/');
define('APP_NAME', 'GestionStage');

// Définir le fuseau horaire (GMT+1 pour l'Algérie/France)
date_default_timezone_set('Africa/Algiers'); 

// Heures de travail par défaut
define('HEURE_ENTREE_STAGIAIRE', '08:00:00');
define('HEURE_SORTIE_STAGIAIRE', '17:00:00');
