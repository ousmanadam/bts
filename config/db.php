<?php
// config/db.php

$host = 'localhost';
$db_name = 'anti'; // Nom de la base supposé basé sur le dossier, à confirmer si nécessaire
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    // Activer les erreurs PDO
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("ERREUR: Impossible de se connecter. " . $e->getMessage());
}
?>
