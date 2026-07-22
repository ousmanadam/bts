<?php
require_once 'config/db.php';
try {
    echo "--- USERS ---\n";
    $stmt = $pdo->query("SELECT id, nom, prenom, role FROM Users");
    while ($row = $stmt->fetch()) {
        echo "ID: {$row['id']} | {$row['prenom']} {$row['nom']} ({$row['role']})\n";
    }

    echo "\n--- POINTAGES (OUSMAN ADAM) ---\n";
    $stmt = $pdo->query("SELECT * FROM Pointage WHERE id_stagiaire = (SELECT id FROM Users WHERE nom = 'ADAM' AND prenom = 'OUSMAN')");
    while ($row = $stmt->fetch()) {
        echo "Date: {$row['date_pointage']} | Arrivee: {$row['heure_arrivee']} | Statut: {$row['statut_journalier']}\n";
    }

    echo "\n--- ABSENCES (OUSMAN ADAM) ---\n";
    $stmt = $pdo->query("SELECT * FROM Absence WHERE id_stagiaire = (SELECT id FROM Users WHERE nom = 'ADAM' AND prenom = 'OUSMAN')");
    while ($row = $stmt->fetch()) {
        echo "Debut: {$row['date_debut']} | Fin: {$row['date_fin']} | Statut: {$row['statut_validation']}\n";
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
?>
